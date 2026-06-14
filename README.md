# AcadIQ – Student Academic Progress Tracker
### PHP + MySQL Full-Stack System

---

## 🚀 Quick Setup

### Requirements
- PHP 8.1+
- MySQL 8.0+ (or MariaDB 10.6+)
- Apache or Nginx with PHP-FPM
- (Optional) XAMPP / Laragon / MAMP for local dev

---

## 📂 Project Structure

```
academiq/
├── index.php               ← Login page
├── logout.php
├── database.sql            ← Run this FIRST to create DB + seed data
│
├── config/
│   └── db.php              ← ⚠️ Edit DB credentials here
│
├── includes/
│   ├── auth.php            ← Session, login, CSRF
│   ├── functions.php       ← Shared business logic
│   ├── header.php          ← Shared layout top
│   └── footer.php          ← Shared layout bottom
│
├── assets/
│   ├── css/main.css
│   └── js/main.js
│
├── admin/                  ← Admin portal
│   ├── dashboard.php
│   ├── students.php
│   ├── student_report.php
│   ├── teachers.php
│   ├── subjects.php
│   ├── classes.php
│   ├── marks.php
│   ├── attendance.php
│   ├── terms.php
│   └── reports.php
│
├── teacher/                ← Teacher portal
│   ├── dashboard.php
│   ├── enter_marks.php
│   ├── attendance.php
│   ├── remarks.php
│   └── my_students.php
│
└── student/                ← Student portal
    ├── dashboard.php
    ├── marks.php
    ├── attendance.php
    ├── remarks.php
    └── progress.php
```

---

## ⚙️ Installation

### Step 1 – Database Setup
```sql
-- In MySQL Workbench, phpMyAdmin, or terminal:
mysql -u root -p < database.sql
```
This creates the `academiq` database with all tables and sample data.

### Step 2 – Configure DB Connection
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_user');
define('DB_PASS', 'your_mysql_password');
```

### Step 3 – Web Server
**Option A – XAMPP/Laragon:**
- Place the `academiq/` folder in `htdocs/` or `www/`
- Access at `http://localhost/academiq/`

**Option B – PHP Built-in Server (development only):**
```bash
cd academiq
php -S localhost:8080
# Visit: http://localhost:8080
```

**Option C – Apache VirtualHost:**
```apache
<VirtualHost *:80>
    ServerName academiq.local
    DocumentRoot /var/www/academiq
    <Directory /var/www/academiq>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Step 4 – (Optional) .htaccess for Apache
Create `academiq/.htaccess`:
```apache
Options -Indexes
DirectoryIndex index.php
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
</IfModule>
```

---

## 🔑 Demo Credentials

| Role    | Username  | Password     | Name                     |
|---------|-----------|--------------|--------------------------|
| Admin   | `admin`   | `admin123`   | Dr. Sarah Mutesi         |
| Teacher | `pierre`  | `teacher123` | Mr. Pierre Habimana      |
| Teacher | `alice`   | `teacher123` | Ms. Alice Uwimana        |
| Teacher | `david`   | `teacher123` | Mr. David Kayumba        |
| Student | `jb`      | `student123` | Jean-Baptiste Nkurunziza |
| Student | `amina`   | `student123` | Amina Uwase              |
| Student | `eric`    | `student123` | Eric Hakizimana          |
| Student | `grace`   | `student123` | Grace Mukamana           |

> ⚠️ **Change all passwords before production deployment!**

---

## 🗄️ Database Schema

| Table           | Purpose                                    |
|-----------------|--------------------------------------------|
| `users`         | All users (admin, teachers, students)      |
| `roles`         | Role definitions                           |
| `teachers`      | Teacher profiles linked to users           |
| `students`      | Student profiles with class assignment     |
| `classes`       | Class/stream definitions                   |
| `subjects`      | Subjects with teacher assignment           |
| `class_subjects`| Class ↔ Subject many-to-many mapping      |
| `terms`         | Academic terms (Term 1/2/3)               |
| `marks`         | Marks per student/subject/term             |
| `attendance`    | Attendance per student/term               |
| `remarks`       | Teacher comments per student/subject/term |
| `v_marks`       | View with computed totals, %, grade        |

**Scoring System:**
- Test: 20 points
- Assignment: 20 points  
- Exam: 80 points
- Total: 120 points → Grade = (Total/120) × 100%

**Grade Scale:**
- A: 80–100% | B: 70–79% | C: 60–69% | D: 50–59% | F: <50%

---

## 🔐 Security Features

- ✅ bcrypt password hashing (`password_hash` / `password_verify`)
- ✅ CSRF token validation on all POST forms
- ✅ Session regeneration on login
- ✅ Role-based access control (admin/teacher/student)
- ✅ PDO prepared statements (SQL injection prevention)
- ✅ `htmlspecialchars` output sanitization
- ✅ HttpOnly session cookies

---

## 📊 Features Summary

### 👮 Admin
- Dashboard with stats, charts, top students
- Full CRUD for Students, Teachers, Subjects, Classes, Terms
- All marks overview with subject filter
- Attendance overview
- Reports: term comparison, grade distribution, radar chart, performance heatmap

### 👨‍🏫 Teacher
- Dashboard with personal stats
- Enter/edit/delete marks (own subjects only)
- Update student attendance
- Add/delete remarks
- View all students with performance summary

### 🧑‍🎓 Student
- Personal dashboard with radar chart
- Subject-by-subject marks with progress bars
- Attendance breakdown with day-grid visualization
- Teacher remarks grouped by term
- Multi-term progress charts (line + subject comparison + heatmap table)

---

## 🛠️ Customisation

**Change school name:** Search and replace `AcadIQ` in `includes/header.php` and `index.php`

**Add more grades:** Edit `computeGrade()` in `includes/functions.php`

**Change scoring:** Marks are stored raw; update the `/120` divisor in queries and `v_marks` view

**Add email notifications:** Use PHPMailer in `includes/auth.php` after login
