# Login_Registration_System

1. Introduction

A Login and Registration System is a web-based application that provides secure user authentication and management. Developed using PHP and MySQL, the system allows users to register, log in, access a protected dashboard, and perform CRUD (Create, Read, Update, and Delete) operations on user records. It ensures efficient data management, secure session handling, and a user-friendly experience.

# 🎓 Login & Registration System 

A PHP & MySQL web application featuring secure authentication, session management, and a student record management dashboard.

---

### 📌 Project Overview
This web application provides a simple platform for user authentication and student record management. Users can register and log in securely, while authenticated users can access the dashboard and manage student records through complete CRUD operations.  
The dashboard also displays student statistics and department-wise data using Chart.js.

---

### 🚀 Key Features
* **User Registration & Login**
* **Secure Session Management**
* **Admin Dashboard with Statistics**
* **Student CRUD Operations**
* **Department-wise Chart using Chart.js**
* **Responsive Bootstrap UI**

---

### 🛠️ Tech Stack
* **Backend:** PHP
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Chart.js
* **Server:** XAMPP / Apache

---

### 📂 File Structure

| File | Purpose |
| :--- | :--- |
| `login.php` & `registration.php` | User sign-in and sign-up |
| `logout.php` | Destroys the active session |
| `database.php` | Database connection |
| `index.php` | Dashboard with statistics and charts |
| `students.php` | Displays all student records |
| `add_student.php` | Adds a new student record |
| `view_student.php` | Displays individual student details |
| `edit_student.php` | Updates student information |
| `delete_student.php` | Deletes a student record |
| `style.css` | Custom styles |

---

### 🗄️ Database Tables
The project uses a MySQL database named **`login_register`**.

* **`users`:** `id`, `full_name`, `email`, `password`
* **`students`:** `id`, `student_name`, `department`, `contact_number`, `email`, `address`, `created_at`

---

### ⚙️ Quick Setup
1. Place the project in XAMPP `htdocs`.
2. Start Apache and MySQL.
3. Create the `login_register` database in phpMyAdmin.
4. Create the required tables and configure `database.php`.
5. Open `http://localhost/your-project-folder/` in your browser.
