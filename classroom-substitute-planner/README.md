# 📚 Classroom Substitute Planner
A **web-based classroom management system** that automates **teacher leave handling** and **substitute teacher assignment**. The system ensures **zero class disruption**, avoids **double-booking of substitutes**, and provides **full administrative transparency**.

---

## 🚀 Key Highlights

* Fully automated substitute allocation
* Subject-aware matching logic
* Conflict-free scheduling
* Admin-controlled approvals
* Complete leave & assignment history

---


## ✨ Features

### 🔍 Leave Impact Analysis

Automatically identifies affected classes when a teacher applies for leave.

### 🎯 Subject-Aware Substitute Matching

Substitutes are selected based on **subject expertise** and **availability**.

### ❌ Conflict-Free Assignment

Prevents assigning the same substitute to multiple classes at the same time.

### 🛠️ Admin Control & Transparency

Admins can approve/reject leaves and manually override assignments if required.

### 📜 Historical Tracking

Maintains logs of:

* Leave requests
* Substitute assignments
* Class coverage history

---

## 🧰 Tech Stack

| Layer           | Technology           |
| --------------- | -------------------- |
| Frontend        | HTML, CSS, Bootstrap |
| Backend         | PHP                  |
| Database        | MySQL                |
| Dynamic Updates | JavaScript, AJAX     |
| Server          | Apache (XAMPP)       |

---

## 📁 Project Structure

CLASSROOM-SUBSTITUTE-PLANNER/
│
├── config/
│   └── db.php
│       └── Database connection settings
│
├── controllers/
│   ├── AdminController.php
│   │   └── Admin actions (approve leave, assign substitute)
│   ├── AuthController.php
│   │   └── Login, logout, authentication logic
│   └── LeaveController.php
│       └── Teacher leave request & processing logic
│
├── public/
│   │
│   ├── ajax/
│   │   └── admin_actions.php
│   │       └── AJAX handlers for dynamic admin operations
│   │
│   ├── partials/
│   │   ├── head.php
│   │   │   └── Common HTML head (CSS, Bootstrap, meta)
│   │   └── footer.php
│   │       └── Common footer scripts
│   │
│   ├── admin-dashboard.php
│   │   └── Admin dashboard view
│   │
│   ├── daily-overview.php
│   │   └── Daily class & substitute overview
│   │
│   ├── index.php
│   │   └── Application entry point
│   │
│   ├── login.php
│   │   └── User login page
│   │
│   ├── logout.php
│   │   └── Session destroy & logout
│   │
│   ├── substitute-suggestion.php
│   │   └── Automatic substitute recommendation logic (UI)
│   │
│   └── teacher-leave.php
│       └── Teacher leave application page.
│
├── README.md
│   └── Project documentation
│
└── database/
    └── classroom_substitute.sql
        └── Database schema & sample data

└── README.md
```

---

## ⚙️ Installation & Setup

### 1️⃣ Clone the Repository

```bash
git clone https://github.com/your-username/classroom-substitute-planner.git
```

### 2️⃣ Setup Database

* Open **phpMyAdmin**
* Create a database: `classroom_planner`
* Import:

  ```
  database/classroom_substitute.sql
  ```

### 3️⃣ Configure Database Connection

Edit:

```php
config/db.php
```

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "classroom_substitute";
```

### 4️⃣ Run the Project

* Start **Apache** and **MySQL** in XAMPP
* Open browser:

```
http://localhost/classroom-substitute-planner/public/login.php
```

---

## 🔐 User Roles

### 👨‍🏫 Teacher

* Apply for leave
* View approval status

### 👨‍💼 Admin

* Approve/reject leave requests
* Assign substitutes
* View history

---

## 🧪 Future Enhancements

* Email & SMS notifications
* AI-based substitute ranking
* Timetable auto-generation
* Role-based dashboards

