
##  Login & Registration System 



A PHP & MySQL web application built with a focus on student record management (CRUD), secure authentication, and session control.

---

### 📌 Project Overview
This web application provides a secure platform for user authentication and student record management. Users can register and log in securely, while authenticated users can manage student records through complete **CRUD (Create, Read, Update, Delete)** operations.  
The system also includes an administrative dashboard to display student statistics and department-wise analytics using Chart.js.

---

### 🚀 Key Features
* **Complete Student CRUD Operations** (Create, Read, Update, Delete)
* **Detailed Student Profile View**
* **User Registration & Secure Login**
* **Session Protection & Authentication**
* **Admin Dashboard with Department Statistics (Chart.js)**
* **Responsive Bootstrap UI**

---

### 🔒 Security Implementation
* **Password Security:** Passwords are encrypted using PHP's `PASSWORD_DEFAULT` hashing.
* **SQL Injection Prevention:** Uses prepared statements for safe database querying.
* **Session Protection:** Restricts unauthenticated access to sensitive pages via session checks (`$_SESSION["user"]`).
* **Clean Logout:** Completely destroys user sessions upon logging out.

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
| `students.php` | Main table view displaying all student records |
| `add_student.php` | Form interface to add a new student record |
| `view_student.php` | Displays individual student profile details |
| `edit_student.php` | Form interface to update student information |
| `delete_student.php` | Handles deletion of student records |
| `login.php` & `registration.php` | User sign-in and sign-up interfaces |
| `logout.php` | Destroys the active session |
| `database.php` | Database connection configuration |
| `index.php` | Admin dashboard with statistics and charts |
| `style.css` | Custom styling and UI design |

---

### 🗄️ Database Tables
The project uses a MySQL database named **`login_register`**.

* **`students` (Main Entity):** `id`, `student_name`, `department`, `contact_number`, `email`, `address`, `created_at`
* **`users` (Authentication):** `id`, `full_name`, `email`, `password`

---

### 🔮 Future Enhancements
* Implementation of search and multi-column filtering for student records.
* Server-side pagination support for handling large datasets.
* Profile image upload functionality for students.

