# Humanitarian Aid Management System

Course project, Software/Web Engineering (CSCI 2313 / WDMM 3314), Islamic University of Gaza.
Student: Roaa Mohamed Qeshta (220230725). Instructor: Dr. Abdelkareem Alashqar.

Written from scratch in PHP, HTML, CSS and MySQL, without any framework.

## Structure
- `ui/` – pages (boundary)
- `controller/` – application logic (control)
- `model/` – data classes and database connection (entity)
- `database.sql` – database schema and test accounts

## How to run (XAMPP)
1. Copy the folder to `htdocs/aid_system`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database.sql`.
4. Open `http://localhost/aid_system/`.

## Test accounts (for local demonstration only)
| Username | Password | Role |
|---|---|---|
| admin | admin123 | Administrator |
| worker | worker123 | Aid Worker |
| user | user123 | Beneficiary |

## Implemented use cases
Log in, Submit Aid Request, Follow Aid Request Status, Register and Update Beneficiary,
Manage Available Aid, Review Aid Requests, View Reports, Manage Users.
