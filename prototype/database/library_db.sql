-- =====================================================================
-- CN5006 Municipal Library - βάση δεδομένων για ΟΛΗ την εφαρμογή
-- (χρήστες, ρόλοι, κατάλογος βιβλίων, κρατήσεις, δανεισμοί)
--
-- Εισαγωγή: phpMyAdmin > Import > αυτό το αρχείο   (ή)
--         C:\xampp\mysql\bin\mysql.exe -u root < library_db.sql
--
-- Charset utf8mb4 / utf8mb4_unicode_ci ώστε το ελληνικό κείμενο να αποθηκεύεται σωστά.
-- Engine InnoDB ώστε να εφαρμόζονται τα foreign keys.
--
-- Περιεχόμενα:
--   1. Βάση δεδομένων
--   2. Πίνακες: roles, users, books, reservations, loans
--      (με αυτή τη σειρά, ώστε κάθε foreign key να δείχνει σε πίνακα που υπάρχει ήδη)
--   3. View: book_availability
--   4. Αρχικά δεδομένα (seed data)
--
-- Σχέσεις (ER):
--   roles        1 ── N  users          (κάθε χρήστης έχει έναν ρόλο)
--   users        1 ── N  reservations   (ένα μέλος κάνει πολλές κρατήσεις)
--   books        1 ── N  reservations   (ένα αντίτυπο κρατιέται πολλές φορές με τον καιρό)
--   users        1 ── N  loans          (ένα μέλος έχει πολλούς δανεισμούς)
--   books        1 ── N  loans          (ένα αντίτυπο δανείζεται πολλές φορές με τον καιρό)
--   reservations 1 ── 0..1 loans        (μία κράτηση γίνεται το πολύ ένας δανεισμός)
--   users        1 ── N  loans          (ο βιβλιοθηκονόμος που καταχώρισε τον δανεισμό)
-- =====================================================================


-- =====================================================================
-- 1. Βάση δεδομένων
-- =====================================================================
DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE library_db;


-- =====================================================================
-- 2. Πίνακες
-- =====================================================================

-- ---------------------------------------------------------------------
-- roles: οι δύο ρόλοι χρηστών. Ο κωδικός εγγραφής που δίνει η διοίκηση
-- της βιβλιοθήκης αποθηκεύεται μαζί με κάθε ρόλο, ώστε ο server να ελέγχει
-- "ανήκει αυτός ο κωδικός στον ρόλο που διάλεξε ο χρήστης;" με ένα query.
-- ---------------------------------------------------------------------
CREATE TABLE roles (
    role_id            TINYINT UNSIGNED   NOT NULL,                  -- 1 = Member, 2 = Librarian
    role_name          VARCHAR(30)        NOT NULL,                  -- όνομα ρόλου
    registration_code  VARCHAR(20)        NOT NULL,                  -- κωδικός εγγραφής του ρόλου

    -- Κλειδιά
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_roles_name (role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- users: όλοι οι λογαριασμοί. Το password_hash κρατά το αποτέλεσμα της
-- password_hash() της PHP (ποτέ τον κωδικό σε απλό κείμενο). Κάθε χρήστης έχει έναν ρόλο.
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id            INT UNSIGNED       NOT NULL AUTO_INCREMENT,   -- αναγνωριστικό χρήστη
    username           VARCHAR(30)        NOT NULL,                  -- μοναδικό όνομα χρήστη
    email              VARCHAR(100)       NOT NULL,                  -- μοναδικό email (για το login)
    password_hash      VARCHAR(255)       NOT NULL,                  -- hash του κωδικού, όχι ο κωδικός
    role_id            TINYINT UNSIGNED   NOT NULL,                  -- FK -> roles
    created_at         DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP, -- ημερομηνία εγγραφής

    -- Κλειδιά
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role_id),

    -- Foreign keys
    CONSTRAINT fk_users_role FOREIGN KEY (role_id)
        REFERENCES roles (role_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- books: ΜΙΑ ΕΓΓΡΑΦΗ = ΕΝΑ ΦΥΣΙΚΟ ΑΝΤΙΤΥΠΟ. Δύο αντίτυπα του ίδιου τίτλου είναι
-- δύο εγγραφές με το ίδιο ISBN, οπότε το isbn έχει index αλλά δεν είναι unique.
-- ---------------------------------------------------------------------
CREATE TABLE books (
    book_id            INT UNSIGNED       NOT NULL AUTO_INCREMENT,   -- αναγνωριστικό αντιτύπου
    isbn               VARCHAR(20)        NOT NULL,                  -- ISBN του τίτλου (ίδιο σε κάθε αντίτυπο)
    title              VARCHAR(200)       NOT NULL,                  -- τίτλος
    author             VARCHAR(150)       NOT NULL,                  -- συγγραφέας
    publisher          VARCHAR(150)       NULL,                      -- εκδότης
    publication_year   SMALLINT UNSIGNED  NULL,                      -- έτος έκδοσης
    category           VARCHAR(60)        NULL,                      -- κατηγορία, π.χ. Λογοτεχνία
    shelf_location     VARCHAR(20)        NULL,                      -- θέση στο ράφι, π.χ. A-01
    created_at         DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP, -- πότε προστέθηκε
    updated_at         DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP
                                          ON UPDATE CURRENT_TIMESTAMP,        -- τελευταία αλλαγή

    -- Κλειδιά
    PRIMARY KEY (book_id),
    KEY idx_books_isbn (isbn),
    KEY idx_books_title (title),
    KEY idx_books_author (author)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- reservations: ένα μέλος κρατά ένα αντίτυπο.
--   active    = περιμένει να το παραλάβει το μέλος
--   cancelled = ακυρώθηκε από το μέλος
--   fulfilled = ο βιβλιοθηκονόμος το έκανε δανεισμό
--   expired   = δεν παραλήφθηκε εγκαίρως
-- Ένα αντίτυπο με κράτηση 'active' δεν μπορεί να κρατηθεί ξανά.
-- ---------------------------------------------------------------------
CREATE TABLE reservations (
    reservation_id     INT UNSIGNED       NOT NULL AUTO_INCREMENT,   -- αναγνωριστικό κράτησης
    user_id            INT UNSIGNED       NOT NULL,                  -- FK -> users (το μέλος)
    book_id            INT UNSIGNED       NOT NULL,                  -- FK -> books (το αντίτυπο)
    reserved_at        DATETIME           NOT NULL DEFAULT CURRENT_TIMESTAMP, -- πότε έγινε η κράτηση
    expires_at         DATETIME           NOT NULL,                  -- ως πότε μπορεί να παραληφθεί
    status             ENUM('active','cancelled','fulfilled','expired')
                                          NOT NULL DEFAULT 'active', -- κατάσταση κράτησης

    -- Κλειδιά
    PRIMARY KEY (reservation_id),
    KEY idx_res_user (user_id),
    KEY idx_res_book_status (book_id, status),

    -- Foreign keys
    CONSTRAINT fk_res_user FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_res_book FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- loans: ένα αντίτυπο που δανείστηκε σε μέλος.
--   return_date IS NULL      -> ενεργός δανεισμός (το βιβλίο είναι έξω)
--   return_date IS NOT NULL  -> επιστράφηκε (μέρος του ιστορικού δανεισμών)
-- Το reservation_id συνδέει τον δανεισμό με την κράτηση από την οποία προήλθε
-- (NULL για δανεισμό χωρίς κράτηση). UNIQUE: μία κράτηση -> το πολύ ένας δανεισμός.
-- Το librarian_id καταγράφει ποιος βιβλιοθηκονόμος έκανε τον δανεισμό.
-- ---------------------------------------------------------------------
CREATE TABLE loans (
    loan_id            INT UNSIGNED       NOT NULL AUTO_INCREMENT,   -- αναγνωριστικό δανεισμού
    user_id            INT UNSIGNED       NOT NULL,                  -- FK -> users (το μέλος)
    book_id            INT UNSIGNED       NOT NULL,                  -- FK -> books (το αντίτυπο)
    reservation_id     INT UNSIGNED       NULL,                      -- FK -> reservations (NULL χωρίς κράτηση)
    librarian_id       INT UNSIGNED       NULL,                      -- FK -> users (ο βιβλιοθηκονόμος)
    loan_date          DATE               NOT NULL,                  -- ημερομηνία δανεισμού
    due_date           DATE               NOT NULL,                  -- ημερομηνία επιστροφής (προθεσμία)
    return_date        DATE               NULL,                      -- πότε επιστράφηκε (NULL = ακόμα έξω)

    -- Κλειδιά
    PRIMARY KEY (loan_id),
    UNIQUE KEY uq_loans_reservation (reservation_id),
    KEY idx_loans_user (user_id),
    KEY idx_loans_book_return (book_id, return_date),
    KEY idx_loans_librarian (librarian_id),

    -- Foreign keys
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id)
        REFERENCES books (book_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_reservation FOREIGN KEY (reservation_id)
        REFERENCES reservations (reservation_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_loans_librarian FOREIGN KEY (librarian_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,

    -- Έλεγχοι
    CONSTRAINT chk_loans_dates CHECK (due_date >= loan_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 3. View
-- =====================================================================

-- ---------------------------------------------------------------------
-- book_availability: μία εγγραφή ανά αντίτυπο, με is_available = 1 όταν το
-- αντίτυπο ΔΕΝ έχει ενεργή κράτηση ΚΑΙ ΔΕΝ έχει ενεργό (μη επιστραμμένο) δανεισμό.
-- Ο κατάλογος βιβλίων μπορεί να διαβάζει αυτό το view απευθείας.
-- ---------------------------------------------------------------------
CREATE VIEW book_availability AS
SELECT b.book_id,
       b.isbn,
       b.title,
       b.author,
       b.category,
       b.shelf_location,
       CASE
           WHEN EXISTS (SELECT 1 FROM reservations r
                        WHERE r.book_id = b.book_id AND r.status = 'active')
             OR EXISTS (SELECT 1 FROM loans l
                        WHERE l.book_id = b.book_id AND l.return_date IS NULL)
           THEN 0 ELSE 1
       END AS is_available
FROM books b;


-- =====================================================================
-- 4. Αρχικά δεδομένα (seed data)
-- =====================================================================

-- ---------------------------------------------------------------------
-- Ρόλοι. Τα role ids χρησιμοποιούνται ως σταθερές στον κώδικα PHP (includes/config.php).
-- ---------------------------------------------------------------------
INSERT INTO roles
    (role_id, role_name,   registration_code)
VALUES
    (1,       'Member',    'MEMB2026'),
    (2,       'Librarian', 'LIBR2026');

-- ---------------------------------------------------------------------
-- Λογαριασμοί δοκιμής: ένα Μέλος και ένας Βιβλιοθηκονόμος.
-- Στη βάση αποθηκεύεται ΜΟΝΟ το hash του κωδικού (password_hash της PHP), ποτέ ο
-- ίδιος ο κωδικός. Οι κωδικοί για τη δοκιμή υπάρχουν στο notes/GUIDE.md.
-- ---------------------------------------------------------------------
INSERT INTO users
    (user_id, username,         email,                    password_hash,                                                  role_id)
VALUES
    (1,       'test_member',    'member@library.test',    '$2y$10$IvJO1fUHyVhONBUtXrgRze/OeXFfs6S.TR0rYCyPf3BrlCIngQ21q', 1),
    (2,       'test_librarian', 'librarian@library.test', '$2y$10$hIC2mzh19lf/Hl3yIJcg5.YzMg1oGziD0nYTwzUpySZDKRpbvVuwu', 2);

-- ---------------------------------------------------------------------
-- Δείγμα καταλόγου (30 αντίτυπα). Ίδιο ISBN = αντίτυπα του ίδιου τίτλου:
--   βιβλία 1-2 (Ο Μικρός Πρίγκιπας), 3 και 11 (Ζορμπάς), 5 και 12 (1984).
-- ---------------------------------------------------------------------
INSERT INTO books
    (book_id, isbn,            title,                                       author,                           publisher,                 publication_year, category,      shelf_location)
VALUES
    (1,       '9789600316421', 'Ο Μικρός Πρίγκιπας',                        'Antoine de Saint-Exupéry',       'Πατάκης',                 2015,             'Λογοτεχνία',  'A-01'),
    (2,       '9789600316421', 'Ο Μικρός Πρίγκιπας',                        'Antoine de Saint-Exupéry',       'Πατάκης',                 2015,             'Λογοτεχνία',  'A-01'),
    (3,       '9789601636818', 'Ζορμπάς',                                   'Νίκος Καζαντζάκης',              'Καζαντζάκη',              2019,             'Λογοτεχνία',  'A-02'),
    (4,       '9780141439518', 'Pride and Prejudice',                       'Jane Austen',                    'Penguin Classics',        2003,             'Λογοτεχνία',  'B-01'),
    (5,       '9780451524935', '1984',                                      'George Orwell',                  'Signet Classics',         1961,             'Λογοτεχνία',  'B-02'),
    (6,       '9780262033848', 'Introduction to Algorithms',                'Thomas H. Cormen',               'MIT Press',               2009,             'Πληροφορική', 'C-01'),
    (7,       '9781491918661', 'Learning PHP, MySQL & JavaScript',          'Robin Nixon',                    'O''Reilly',               2018,             'Πληροφορική', 'C-02'),
    (8,       '9780596517748', 'JavaScript: The Good Parts',                'Douglas Crockford',              'O''Reilly',               2008,             'Πληροφορική', 'C-03'),
    (9,       '9780553380163', 'A Brief History of Time',                   'Stephen Hawking',                'Bantam',                  1998,             'Επιστήμη',    'D-01'),
    (10,      '9789600325836', 'Το καπλάνι της βιτρίνας',                   'Άλκη Ζέη',                       'Μεταίχμιο',               2014,             'Παιδικά',     'E-01'),
    (11,      '9789601636818', 'Ζορμπάς',                                   'Νίκος Καζαντζάκης',              'Καζαντζάκη',              2019,             'Λογοτεχνία',  'A-02'),
    (12,      '9780451524935', '1984',                                      'George Orwell',                  'Signet Classics',         1961,             'Λογοτεχνία',  'B-02'),
    (13,      '9789600301120', 'Η Φόνισσα',                                 'Αλέξανδρος Παπαδιαμάντης',       'Εστία',                   2012,             'Λογοτεχνία',  'A-03'),
    (14,      '9789601636955', 'Ο Καπετάν Μιχάλης',                         'Νίκος Καζαντζάκης',              'Καζαντζάκη',              2018,             'Λογοτεχνία',  'A-02'),
    (15,      '9789600302455', 'Αιολική Γη',                                'Ηλίας Βενέζης',                  'Εστία',                   2014,             'Λογοτεχνία',  'A-04'),
    (16,      '9789600403176', 'Ματωμένα Χώματα',                           'Διδώ Σωτηρίου',                  'Κέδρος',                  2015,             'Λογοτεχνία',  'A-05'),
    (17,      '9789605760281', 'Το Τρίτο Στεφάνι',                          'Κώστας Ταχτσής',                 'Γαβριηλίδης',             2013,             'Λογοτεχνία',  'A-06'),
    (18,      '9789601642130', 'Τα Ψηλά Βουνά',                             'Ζαχαρίας Παπαντωνίου',           'Πατάκης',                 2016,             'Παιδικά',     'E-02'),
    (19,      '9789601644875', 'Ο Μικρός Νικόλας',                          'René Goscinny',                  'Πατάκης',                 2017,             'Παιδικά',     'E-03'),
    (20,      '9780099549482', 'To Kill a Mockingbird',                     'Harper Lee',                     'Arrow Books',             2010,             'Λογοτεχνία',  'B-03'),
    (21,      '9780261102217', 'The Hobbit',                                'J.R.R. Tolkien',                 'HarperCollins',           1995,             'Λογοτεχνία',  'B-04'),
    (22,      '9781408855652', 'Harry Potter and the Philosopher''s Stone', 'J.K. Rowling',                   'Bloomsbury',              2014,             'Παιδικά',     'E-04'),
    (23,      '9780132350884', 'Clean Code',                                'Robert C. Martin',               'Prentice Hall',           2008,             'Πληροφορική', 'C-04'),
    (24,      '9781593279509', 'Eloquent JavaScript',                       'Marijn Haverbeke',               'No Starch Press',         2018,             'Πληροφορική', 'C-05'),
    (25,      '9780078022159', 'Database System Concepts',                  'Abraham Silberschatz',           'McGraw-Hill',             2019,             'Πληροφορική', 'C-06'),
    (26,      '9780596159900', 'Head First HTML and CSS',                   'Elisabeth Robson, Eric Freeman', 'O''Reilly',               2012,             'Πληροφορική', 'C-07'),
    (27,      '9780345539434', 'Cosmos',                                    'Carl Sagan',                     'Ballantine Books',        2013,             'Επιστήμη',    'D-02'),
    (28,      '9780198788607', 'The Selfish Gene',                          'Richard Dawkins',                'Oxford University Press', 2016,             'Επιστήμη',    'D-03'),
    (29,      '9780099590088', 'Sapiens',                                   'Yuval Noah Harari',              'Vintage',                 2015,             'Ιστορία',     'F-01'),
    (30,      '9780393317558', 'Guns, Germs, and Steel',                    'Jared Diamond',                  'W. W. Norton',            1999,             'Ιστορία',     'F-02');

-- ---------------------------------------------------------------------
-- Δείγμα κίνησης ώστε να φαίνεται ο κανόνας διαθεσιμότητας:
--   το βιβλίο 3 έχει ενεργή κράτηση       -> μη διαθέσιμο
--   το βιβλίο 5 είναι δανεισμένο           -> μη διαθέσιμο
--   το βιβλίο 4 δανείστηκε και επιστράφηκε -> διαθέσιμο (ιστορικό δανεισμών)
-- Οι ενεργές εγγραφές έχουν ημερομηνίες σε σχέση με τη μέρα της εισαγωγής (NOW/CURDATE),
-- ώστε η κράτηση να μην έχει λήξει και ο δανεισμός να μην είναι εκπρόθεσμος όποτε κι αν γίνει η εισαγωγή.
-- ---------------------------------------------------------------------
INSERT INTO reservations
    (reservation_id, user_id, book_id, reserved_at,             expires_at,             status)
VALUES
    (1,              1,       3,       NOW() - INTERVAL 1 DAY,  NOW() + INTERVAL 6 DAY, 'active'),
    (2,              1,       5,       NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 3 DAY, 'fulfilled');

INSERT INTO loans
    (loan_id, user_id, book_id, reservation_id, librarian_id, loan_date,                  due_date,                   return_date)
VALUES
    (1,       1,       5,       2,              2,            CURDATE() - INTERVAL 7 DAY, CURDATE() + INTERVAL 7 DAY, NULL),
    (2,       1,       4,       NULL,           2,            '2026-10-01',               '2026-10-15',               '2026-10-12');
