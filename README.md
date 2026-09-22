# Employee Management Portal

A PHP-based **Employee Management Portal** designed to manage employees, projects, tasks, timesheets, employee status, and user access through a centralized web application.

## 🚀 Features

* 🔐 User Login & Authentication
* 👨‍💼 Employee Management
* 👤 Employee Profile Management
* 📊 Employee Dashboard
* 📋 Project Management
* ✅ Task Management
* ⏱️ Timesheet Management
* 📅 Single & Bulk Timesheet Entry
* 🔄 Employee Status Management
* 👥 Employee User Type Management
* 🔑 Forgot Password Functionality
* 📈 Project Status Management
* 🗑️ Record Management
* 📊 Management Dashboard

## 🛠️ Technologies Used

* **Backend:** PHP
* **Database:** MySQL
* **Frontend:** HTML, CSS, JavaScript
* **UI:** Bootstrap / Custom CSS
* **Dependency Management:** Composer
* **Web Server:** Apache
* **Version Control:** Git & GitHub

## 📁 Project Structure

```text
super_admin/
│
├── admin_assets/       # Admin-side assets
├── includes/           # Common PHP includes and configurations
├── lib/                # Libraries and supporting components
├── login_assets/       # Login page assets
├── sheets/             # Supporting sheet-related files
│
├── index.php           # Main entry point
├── login.php           # User login
├── logout.php          # Logout functionality
├── employees.php       # Employee management
├── myprofile.php       # Employee profile
├── employeestatus.php  # Employee status management
├── projects.php        # Project management
├── projectstatus.php   # Project status management
├── mprojects.php       # Management project view
├── tasks.php           # Task management
├── get_tasks.php       # Retrieve task information
├── timesheets.php      # Timesheet management
├── singletimesheet.php # Individual timesheet
├── save_bulk.php       # Bulk timesheet processing
├── mdashboard.php      # Management dashboard
├── edashboard.php      # Employee dashboard
│
├── action.php          # Application actions
├── delete_row.php      # Record deletion
├── forgotpassword.php  # Password recovery
│
├── composer.json       # PHP dependencies
├── composer.lock       # Locked dependency versions
└── .gitignore          # Git ignored files
```

## ⚙️ Requirements

Before running the project, make sure you have:

* PHP 7.x or later
* MySQL
* Apache Web Server
* Composer
* Git

## 🔧 Installation

### 1. Clone the repository

```bash
git clone https://github.com/mvchudamani191-alt/super_admin.git
```

### 2. Navigate to the project

```bash
cd super_admin
```

### 3. Install Composer dependencies

```bash
composer install
```

### 4. Configure the database

Create a MySQL database and update the application's database configuration with:

```text
Database Host
Database Name
Database Username
Database Password
```

### 5. Configure Apache

Place the project inside your Apache document root, for example:

```text
/var/www/html/super_admin
```

or for XAMPP:

```text
C:/xampp/htdocs/super_admin
```

### 6. Start the application

Open the application in your browser:

```text
http://localhost/super_admin/
```

## 🔐 Security

The application includes authentication and access-management functionality.

For production deployment, ensure that:

* Database credentials are stored securely.
* Sensitive configuration files are not committed to Git.
* User input is validated and sanitized.
* SQL queries use prepared statements where applicable.
* Production error reporting is disabled.
* HTTPS is enabled.
* Passwords are stored using secure hashing.

## 👥 User Roles

The portal supports different user types and provides functionality for employees and management users.

Typical functionality includes:

| User Type     | Functionality                          |
| ------------- | -------------------------------------- |
| Employee      | Profile, tasks, projects, timesheets   |
| Manager       | Employees, projects, tasks, timesheets |
| Administrator | User and system management             |

## 📌 Main Modules

### Employee Management

Manage employee information, employee status, profiles, and user types.

### Project Management

Create and manage projects and track project status.

### Task Management

Assign and manage tasks and retrieve task information.

### Timesheet Management

Employees can maintain individual or bulk timesheet records.

### Dashboard

Separate dashboard functionality is available for employees and management users.

## 🔮 Future Improvements

Possible improvements include:

* REST API integration
* Role-Based Access Control (RBAC)
* Advanced reporting
* Email notifications
* Improved audit logging
* Responsive UI improvements
* Automated testing
* Docker support
* CI/CD deployment
* Enhanced security and input validation

## 📄 License

This project is currently maintained as a private/internal application. Add an appropriate open-source license if you intend to distribute the source code publicly.

## 👩‍💻 Author

**Chudamani MV**

Web Developer

GitHub: [mvchudamani191-alt](https://github.com/mvchudamani191-alt)
