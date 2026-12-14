# Student Management System

A full-stack web-based Student Management System built using PHP, MySQL, HTML, CSS, and JavaScript. This application helps administrators manage student records, attendance, and academic information through a centralized dashboard.

## 🚀 Features

### Authentication & Administration
- Secure administrator login and logout.
- Password hashing and verification.
- Admin profile management.
- Change password functionality.
- Role-based access control:
  - Super Admin
  - Admin
- Manage administrator accounts (Super Admin only).

### Student Management
- Add new student records.
- View all registered students.
- Edit student information.
- Delete student records.
- Search students.
- Automatically generated student IDs.
- Individual student profile pages.

### Attendance Management
- Mark students as Present, Absent, or Late.
- Manage daily attendance.
- View individual student attendance records.
- Track attendance statistics.

### Analytics Dashboard
- Total student count.
- Daily attendance statistics.
- Course distribution charts.
- Monthly student registration trends.
- Attendance trends for the last seven days.
- Interactive charts using Chart.js.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Structure |
| CSS3 | Styling and responsive layout |
| JavaScript | Client-side functionality |
| PHP | Backend development |
| MySQL | Database management |
| PDO | Secure database connectivity |
| Chart.js | Data visualization |
| Git & GitHub | Version control |

## 📁 Project Structure

```text
student_management_system/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── config/
│   └── database.example.php
│
├── includes/
│   ├── auth.php
│   └── super_admin.php
│
├── database/
│   └── student_management_db.sql
│
├── screenshots/
│
├── index.php
├── login.php
├── logout.php
├── add_student.php
├── edit_student.php
├── delete_student.php
├── students.php
├── student_profile.php
├── attendance.php
├── analytics.php
├── admin_profile.php
├── change_password.php
├── manage_admins.php
│
└── README.md
```

## ⚙️ Installation & Setup

### Requirements
- Windows, Linux, or macOS.
- XAMPP or WAMP server.
- PHP.
- MySQL.
- Web browser.

### 1. Clone the repository

```bash
git clone https://github.com/RADZERAYoo/student-management-system.git
```

### 2. Move the project

For WAMP, place the project inside:

```text
C:\wamp64\www\
```

### 3. Create the database

1. Start Apache and MySQL through WAMP.
2. Open phpMyAdmin.
3. Create a database named:

```text
student_management_db
```

4. Select the database.
5. Import the SQL file:

```text
database/student_management_db.sql
```

### 4. Configure the database connection

1. Open the `config` folder.
2. Copy `database.example.php`.
3. Rename the copied file to `database.php`.
4. Enter your local MySQL credentials.

### 5. Run the application

Open your browser and visit:

```text
http://localhost/student_management_system/
```

## 🔐 Security Features

- Password hashing using PHP password functions.
- PDO prepared statements.
- Session-based authentication.
- Role-based authorization.
- CSRF protection for administrator management forms.
- Server-side input validation.

## 📸 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Student Management
![Student List](screenshots/students.png)

### Attendance Management
![Attendance](screenshots/attendance.png)

### Analytics Dashboard
![Analytics](screenshots/analytics.png)

### Admin Management
![Manage Admins](screenshots/manage-admins.png)
## 🎯 Project Objective

This project was developed to gain practical experience in full-stack web development, database management, authentication, authorization, CRUD operations, and data visualization.

## 👨‍💻 Developer

**RADZERAYoo**

GitHub: https://github.com/RADZERAYoo

---

⭐ If you find this project useful, consider giving the repository a star!