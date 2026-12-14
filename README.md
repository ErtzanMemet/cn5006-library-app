# Δημοτική Βιβλιοθήκη — CN5006 (Μέρος Α΄)

Διαδικτυακή εφαρμογή διαχείρισης δημοτικής βιβλιοθήκης, που αναπτύχθηκε στο πλαίσιο του μαθήματος
**Web & Mobile Applications Development (CN5006)** του University of East London (Μητροπολιτικό Κολλέγιο).

- **Φοιτητής:** Ερτζάν Μεμέτ
- **Αριθμός Μητρώου:** 3238642
- **Ακαδημαϊκό Έτος:** 2026 - 2027

## Τεχνολογίες που χρησιμοποιήθηκαν

| Τμήμα | Τεχνολογία |
|---|---|
| Back-End | PHP 8 με κλάσεις (`Database`, `User`), PDO, Sessions, RBAC |
| Βάση Δεδομένων | MariaDB / MySQL (utf8mb4, InnoDB, foreign keys, view `book_availability`) |
| Front-End | HTML5, CSS3 (mobile-first responsive, χωρίς framework), JavaScript |
| Χάρτης | Leaflet.js 1.9.4 (από CDN με SRI) με δεδομένα OpenStreetMap |
| Περιβάλλον | XAMPP (Apache + MariaDB + phpMyAdmin), VS Code, Git / GitHub |

## Δομή Φακέλων

```
CW_Library_App/
├── prototype/               # Ο κώδικας της εφαρμογής
│   ├── index.php            # Δημόσια σελίδα με χάρτη, ωράριο και επικοινωνία
│   ├── register.php         # Εγγραφή με ρόλο και κωδικό εγγραφής
│   ├── login.php            # Σύνδεση
│   ├── logout.php           # Αποσύνδεση
│   ├── dashboard.php        # Κοινό dashboard με μενού ανά ρόλο
│   ├── member/              # Σελίδες Μέλους (προστατευμένες με RBAC)
│   ├── librarian/           # Σελίδες Βιβλιοθηκονόμου (προστατευμένες με RBAC)
│   ├── includes/            # config, κλάσεις Database/User, auth, κοινά header/footer
│   ├── assets/css/          # style.css (mobile-first)
│   ├── assets/js/           # main.js, validation.js, map.js
│   ├── pictures/            # Εικόνες της δημόσιας σελίδας
│   └── database/            # library_db.sql (export της βάσης)
├── notes/                   # Σημειώσεις για τον εξεταστή
├── report/                  # Αναφορά (.docx), διαγράμματα και στιγμιότυπα οθόνης
├── .gitignore
└── README.md                # Αυτό το αρχείο
```

## Οδηγίες Εγκατάστασης & Εκτέλεσης (XAMPP)

1. Αντιγράψτε τον φάκελο `prototype` μέσα στο `htdocs` του XAMPP με το όνομα **`library`**
   (δηλαδή `C:\xampp\htdocs\library`).
2. Εκκινήστε τις υπηρεσίες **Apache** και **MySQL** από το XAMPP Control Panel.
3. Ανοίξτε το phpMyAdmin (`http://localhost/phpmyadmin`), επιλέξτε **Import** και εισάγετε το αρχείο
   `prototype/database/library_db.sql`. Δημιουργεί τη βάση `library_db`, τους 5 πίνακες
   (`roles`, `users`, `books`, `reservations`, `loans`), το view `book_availability` και τα δοκιμαστικά δεδομένα.
4. Οι ρυθμίσεις σύνδεσης βρίσκονται στο `prototype/includes/config.php`
   (`DB_HOST = 'localhost'`, `DB_PORT = 3306`, `DB_NAME = 'library_db'`, `DB_USER = 'root'`, `DB_PASS = ''`).
5. Ανοίξτε στον browser τη διεύθυνση: **http://localhost/library/**

## Κωδικοί Εγγραφής & Δοκιμαστικοί Λογαριασμοί

Ειδικοί κωδικοί εγγραφής νέων χρηστών (ο κωδικός πρέπει να ταιριάζει με τον ρόλο που επιλέγεται):

| Ρόλος | Κωδικός εγγραφής |
|---|---|
| Μέλος Βιβλιοθήκης | `MEMB2026` |
| Βιβλιοθηκονόμος | `LIBR2026` |

Έτοιμοι λογαριασμοί στη βάση (`prototype/database/library_db.sql`):

| Ρόλος | Username | Email | Κωδικός |
|---|---|---|---|
| Μέλος | test_member | member@library.test | MEMB2026 |
| Βιβλιοθηκονόμος | test_librarian | librarian@library.test | LIBR2026 |

## Μηχανισμοί Ασφάλειας

- Κρυπτογράφηση κωδικών πρόσβασης με `password_hash()` / `password_verify()` (bcrypt).
- Χρήση **PDO Prepared Statements** για προστασία από SQL Injection.
- Προστασία φορμών POST με **CSRF tokens** και κωδικοποίηση εξόδου (`htmlspecialchars`) έναντι XSS.
- Έλεγχος του κωδικού εγγραφής **στον server**, με σύγκριση `hash_equals()` με τον κωδικό του ρόλου στη βάση.
- Επικύρωση φορμών και στον browser (JavaScript) και στον server (PHP).
- Ασφαλή PHP Sessions (`httponly`, `SameSite=Lax`, `session_regenerate_id()` μετά τη σύνδεση).
- Έλεγχος πρόσβασης βάσει ρόλων (RBAC): χωρίς σύνδεση γίνεται ανακατεύθυνση στη σελίδα σύνδεσης,
  ενώ σε σελίδα άλλου ρόλου εμφανίζεται σελίδα **HTTP 403 (Forbidden Action)**.
- Τα σφάλματα της PHP καταγράφονται στο log και δεν εμφανίζονται στον επισκέπτη.
