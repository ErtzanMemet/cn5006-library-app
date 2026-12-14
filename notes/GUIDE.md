## Εγκατάσταση
1. Αντιγράψτε τον φάκελο `prototype` στο `C:\xampp\htdocs\library` (η εφαρμογή ανοίγει στη διεύθυνση `http://localhost/library/`).
2. Εκκινήστε τα **Apache** και **MySQL** από το XAMPP Control Panel.
3. Στο phpMyAdmin (`http://localhost/phpmyadmin`), επιλέξτε **Import** και εισάγετε το `prototype/database/library_db.sql`. Δημιουργεί τη βάση `library_db` με τους πίνακες, το view `book_availability` και τα δοκιμαστικά δεδομένα.
4. Ανοίξτε τη διεύθυνση `http://localhost/library/`.

Οι ρυθμίσεις της βάσης βρίσκονται στο `prototype/includes/config.php` (προεπιλογές του XAMPP: χρήστης `root`, κενός κωδικός, port 3306).

## Δοκιμαστικοί λογαριασμοί
| Ρόλος | Email | Κωδικός πρόσβασης |
|---|---|---|
| Μέλος | member@library.test | MEMB2026 |
| Βιβλιοθηκονόμος | librarian@library.test | LIBR2026 |

## Κωδικοί εγγραφής
| Ρόλος | Κωδικός |
|---|---|
| Μέλος | MEMB2026 |
| Βιβλιοθηκονόμος | LIBR2026 |

