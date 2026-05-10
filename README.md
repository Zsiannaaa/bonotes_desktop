# BoNotes

**BoNotes: A Web-Based Notes Management System**

A simple classroom project demonstrating PHP CRUD operations and MySQL foreign key relationship rules (CASCADE, SET NULL, RESTRICT) using the Flight PHP micro-framework.

---

## Tech Stack

- **PHP 8+** with Flight PHP framework
- **MySQL / MariaDB** with InnoDB engine
- **PDO** prepared statements
- **HTML, CSS, JavaScript** — neumorphic UI design
- **XAMPP** local development environment

---

## Setup Instructions

### 1. Project Location

Place the project folder in your XAMPP `htdocs` directory:

```
C:/xampp/htdocs/bonotes-desktop
```

### 2. Start XAMPP

Make sure **Apache** and **MySQL** are running in the XAMPP Control Panel.

### 3. Import the Database

1. Open [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
2. Click **Import**
3. Select the file `database/bonotes.sql`
4. Click **Go**

The SQL file will automatically:
- Create the `bonotes_desktop` database
- Create all required tables with foreign keys
- Insert sample seed data

### 4. Install PHP Dependencies

Open a terminal in the project root and run:

```bash
composer install
```

### 5. Configure Environment

Copy `.env.example` to `.env` and adjust values if needed:

```bash
copy .env.example .env
```

Default localhost-safe URL:

```env
APP_BASE_URL=/bonotes-desktop/public
```

Then open:

`http://localhost/bonotes-desktop/public`

### 6. Configure Virtual Host (Optional)

To use `http://bonotes.test`, add a virtual host in Apache and point it to:

```
C:/xampp/htdocs/bonotes.com/public
```

Then add to your Windows `hosts` file (`C:\Windows\System32\drivers\etc\hosts`):

```
127.0.0.1 bonotes.test
127.0.0.1 www.bonotes.test
```

Alternatively, update `APP_BASE_URL` and access via your vhost URL.

### 7. Open the App

Visit your configured URL (e.g., `http://bonotes.test`) and click **Get Started**.

---

## Desktop-First Migration

- Checklist: `docs/MIGRATION_CHECKLIST.md`
- Tauri scaffold plan: `desktop/tauri/README.md`

---

## Database Relationship Rules

This project demonstrates three foreign key behaviors:

| Rule | Behavior | Used In |
|---|---|---|
| **CASCADE** | Child records are auto-deleted when parent is deleted | `notes → note_label_links`, `notes → activity_logs` |
| **SET NULL** | Child records remain, foreign key becomes NULL | `categories → notes` |
| **RESTRICT** | Deletion is blocked if child records exist | `labels → note_label_links` |

### Try It Yourself

1. **SET NULL** — Delete a category with notes. The notes survive as "Uncategorized".
2. **CASCADE** — Delete a note. Its label links and activity logs are auto-removed.
3. **RESTRICT** — Try deleting a label that is attached to notes. The database blocks it.

Visit `/relationship-demo` for a detailed explanation page.

---

## Project Structure

```
bonotes.com/
├── app/
│   ├── controllers/      # Request handlers
│   ├── models/           # Database query classes
│   └── helpers/          # Utility functions
├── config/               # Database & app configuration
├── public/               # Web root (entry point)
│   ├── index.php         # Flight routes & bootstrap
│   ├── .htaccess         # URL rewriting
│   └── assets/           # CSS, JS, images
├── views/                # PHP templates
│   ├── layouts/          # Header, sidebar, footer
│   ├── welcome/          # Landing page
│   ├── dashboard/        # Dashboard with summary cards
│   ├── notes/            # Notes CRUD views
│   ├── categories/       # Category CRUD views
│   ├── labels/           # Label management views
│   └── demo/             # Relationship demo page
├── database/
│   └── bonotes.sql       # Schema + seed data
├── composer.json
└── README.md
```

---

## Model Methods

Each model follows classroom-style naming:

- `getAll()` — Fetch all records
- `getId($id)` — Fetch one record by ID
- `insert($data)` — Create a new record
- `updateId($id, $data)` — Update a record by ID
- `deleteId($id)` — Delete a record by ID

---

## Security Notes

- All SQL queries use **PDO prepared statements** to prevent SQL injection
- Output is escaped with `htmlspecialchars()` to prevent XSS
- CSRF tokens protect POST forms
- Direct access to `app/`, `config/`, `database/`, `views/` is blocked via `.htaccess`
- No user registration or login system (by design — keeps it simple for classroom use)
