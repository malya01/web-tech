# FindIt – College Campus Lost & Found Portal

**FindIt** is a full-stack, responsive web application designed for college campuses. It bridges the gap between misplaced belongings and their rightful owners by providing an accessible, community-driven platform for reporting lost items, registering found belongings, verifying ownership through confidential claim requests, and tracking recoveries.

Developed as an **MCA Major Project** focusing on clean software design, security, and responsive UI without external third-party framework dependencies.

---

## 🛠️ Technology Stack (Strict Adherence)

- **Frontend**: HTML5, Modern CSS3 (CSS Variables, Flexbox, CSS Grid), Vanilla JavaScript (ES6)
- **Backend**: PHP (Object-oriented & functional utilities, session handling, secure upload validation)
- **Data Storage**: JSON flat files (`users.json`, `items.json`, `claims.json`) handled via PHP with file locking (`flock`)
- **Icons & Assets**: Scalable Vector Graphics (Inline SVG)

> **No Frameworks Used**: Pure HTML, CSS, JavaScript, and PHP. No React, Vue, Angular, Node.js, Python, Bootstrap, Tailwind, or Laravel. No MySQL or SQL databases required.

---

## 📂 Project Directory Structure

```text
FindIt/
├── index.php               # Home page: Hero, search bar, CTAs, recent listings, category chips
├── browse.php              # Browse items: Search, filters (type/category/status), item cards
├── report.php              # Unified submission form for Lost & Found items with file upload
├── item-details.php        # Item detail view, claim modal, reporter/admin claim management
├── dashboard.php           # Student dashboard: personal stats, my reports, my submitted claims
├── admin.php               # Admin panel: campus stats, item moderation, claim approval, users
├── login.php               # Authentication: student & admin login with session handling
├── register.php            # Student registration with validation
├── logout.php              # Secure session termination and redirect
├── assets/
│   ├── css/
│   │   └── style.css       # Clean, modern custom stylesheet (Navy/Blue/Slate theme, responsive)
│   └── js/
│       └── script.js       # Client validation, image preview, modal handling, filter helpers
├── includes/
│   ├── header.php          # Global navigation, mobile drawer, active states, flash alerts
│   ├── footer.php          # Clean footer with MCA project credits and links
│   ├── auth.php            # Session security, auth helpers, role checks, CSRF protection
│   └── functions.php       # Safe JSON reading/writing with flock, sanitization, helpers
├── data/
│   ├── .htaccess           # Security: deny direct browser HTTP access to raw JSON files
│   ├── users.json          # User records (id, name, email, roll_no, department, password_hash, role)
│   ├── items.json          # Item records (id, title, type, category, desc, location, date, image, status)
│   └── claims.json         # Claim records (id, item_id, claimant_id, proof_desc, status, timestamps)
├── uploads/                # Safe directory for uploaded item photos and SVG placeholders
└── README.md               # Complete project documentation & viva guide
```

---

## 🚀 How to Run the Project Locally

### Option 1: Using PHP's Built-in Web Server (Recommended & Simplest)
Ensure PHP (version 7.4 or 8.x) is installed on your computer. Open your terminal, navigate to the project directory, and run:

```bash
cd /path/to/web_tech_project
php -S localhost:8000
```

Open your browser and navigate to:
```text
http://localhost:8000
```

### Option 2: Using XAMPP / WAMP / MAMP
1. Copy or clone the `web_tech_project` folder into your web root:
   - **XAMPP (Windows)**: `C:/xampp/htdocs/findit`
   - **XAMPP / MAMP (macOS)**: `/Applications/XAMPP/htdocs/findit` or `/Applications/MAMP/htdocs/findit`
2. Start the **Apache** server from the control panel.
3. Open your browser and navigate to:
   ```text
   http://localhost/findit
   ```

---

## 🔑 Pre-Configured Demo Accounts (For Viva Evaluation)

The portal comes pre-seeded with realistic campus data and demo accounts:

| Role | Email Address | Password | Privileges |
| :--- | :--- | :--- | :--- |
| **Student** | `student@campus.edu` | `student123` | Report items, view dashboard, delete own reports, submit claims |
| **Administrator** | `admin@findit.college` | `admin123` | Full moderation, delete any report, view all claims, mark items returned |

*(On the login page, you can also click the quick-fill buttons to populate credentials instantly during demonstrations).*

---

## 🛡️ Security Features Implemented

1. **Password Hashing**: Uses PHP's `password_hash($password, PASSWORD_DEFAULT)` and `password_verify()` (Bcrypt). Plaintext passwords are never stored.
2. **CSRF Protection**: All POST forms include a unique `csrf_token` validated via `hash_equals()`.
3. **XSS Prevention**: All dynamic user-generated content is sanitized via `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')`.
4. **Data Isolation & Concurrency**: JSON operations employ file locking (`LOCK_SH` for reading and `LOCK_EX` for writing) to prevent race conditions or corrupted writes.
5. **Direct Access Protection**: An Apache `.htaccess` rule inside the `/data` directory denies direct browser requests to `.json` files.
6. **File Upload Security**: Restricts uploaded files to `jpg`, `jpeg`, `png`, and `webp` with MIME-type verification using `getimagesize()` and size limit enforcement (max 5MB). Unique random filenames are generated to prevent path traversal.
7. **Session Fixation Defense**: Sessions are regenerated upon successful login using `session_regenerate_id(true)`.

---

## 🎓 Viva Questions & Answers (For MCA Major Project Defense)

**Q1: Why did you choose JSON storage instead of MySQL for this project?**  
*Answer*: For a lightweight, self-contained college utility, JSON file storage eliminates external database server dependencies, configuration overhead, and connection latency. It makes the portal 100% portable—it can run on any PHP-enabled environment without importing SQL dumps or configuring user grants.

**Q2: How do you handle concurrency with multiple users writing to JSON files?**  
*Answer*: We implemented PHP's `flock()` mechanism in `includes/functions.php`. Before reading, a shared lock (`LOCK_SH`) is acquired; before writing, an exclusive lock (`LOCK_EX`) is acquired, and released immediately after truncation and buffer flushing.

**Q3: How does the claim process ensure that someone does not falsely claim a found item?**  
*Answer*: The public listing only displays general information and location. When filing a claim, the claimant must provide specific identifying characteristics (e.g., markings, lock screen details, exact contents). Only the person who reported the item and the campus administrator can review these proofs before approving the claim.

**Q4: How are passwords protected?**  
*Answer*: We use PHP's modern `password_hash()` algorithm which utilizes salted Bcrypt with a work factor. Even if the JSON storage is inspected, the hash cannot be reversed.

**Q5: How does the application prevent Cross-Site Scripting (XSS)?**  
*Answer*: All user-submitted variables rendered into HTML are processed through the `sanitize()` helper function, which applies `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.

---

## 👥 Authors
- **Student 1 & Student 2** (MCA Final Year Project)
