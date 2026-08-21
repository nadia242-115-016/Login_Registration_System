
#  Login & Registration System 

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)

> [!NOTE]
> A robust PHP & MySQL web application built with a primary focus on student record management (CRUD), supported by secure user authentication and interactive analytics.

---

### 📌 Project Overview
This web application provides a secure platform for user authentication and student record management. Users can register and log in securely, while authenticated users can manage student records through complete **CRUD (Create, Read, Update, Delete)** operations.  
The system also includes an administrative dashboard to display student statistics and department-wise analytics using Chart.js.

---

### 🚀 Key Features
* 📝 **Complete Student CRUD Operations** (`Create`, `Read`, `Update`, `Delete`)
* 👤 **Detailed Student Profile View** (`view_student.php`)
* 🔐 **User Registration & Secure Login**
* 🛡️ **Session Protection & Authentication Routing**
* 📊 **Admin Dashboard with Department Analytics** (Chart.js)
* 🎨 **Responsive & Modern UI** (Bootstrap 5)

---

### 🔒 Security Implementation
* 🔑 **Password Security:** Passwords are encrypted using PHP's native `PASSWORD_DEFAULT` hashing.
* 🛡️ **SQL Injection Protection:** Uses prepared statements for safe and parameterized database queries.
* 🚫 **Session Guards:** Restricts unauthenticated direct URL access via strict `$_SESSION["user"]` checks.
* 🚪 **Clean Logout:** Completely flushes and destroys user sessions upon logging out.

---

### 🛠️ Tech Stack
* **Backend Engine:** PHP (Procedural)
* **Database Management:** MySQL
* **Frontend UI:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
* **Data Visualization:** Chart.js
* **Environment:** XAMPP / Apache

---

### 📂 File Structure

| File | Module | Primary Purpose |
| :--- | :--- | :--- |
| `students.php` | **CRUD** | Main table view displaying all student records |
| `add_student.php` | **CRUD** | Form interface to add a new student record |
| `view_student.php` | **CRUD** | Displays individual student profile details |
| `edit_student.php` | **CRUD** | Form interface to update student information |
| `delete_student.php` | **CRUD** | Handles deletion of student records |
| `login.php` & `registration.php` | **Auth** | User sign-in and sign-up interfaces |
| `logout.php` | **Auth** | Destroys the active session |
| `database.php` | **Core** | Database connection configuration |
| `index.php` | **Core** | Admin dashboard with statistics and charts |
| `style.css` | **UI** | Custom styling and theme design |

---

### 🗄️ Database Architecture
The project operates on a MySQL database named **`login_register`**.

* **`students` (Main CRUD Entity):** `id`, `student_name`, `department`, `contact_number`, `email`, `address`, `created_at`
* **`users` (Authentication):** `id`, `full_name`, `email`, `password`

---

### 🔮 Future Enhancements
* 🔍 **Smart Search & Filtering:** Multi-column search and department filters for fast lookup.
* 📄 **Pagination Support:** Server-side pagination for handling large student datasets.
* 🖼️ **Profile Images:** Support for student avatar/image uploads.
