# 🏢 Mini HR: Attendance & Leave Management API

A robust RESTful API built with **Laravel 11** & **MySQL** to manage employee records, daily attendance, and leave requests. This project demonstrates advanced Laravel concepts including Custom Authentication, Policies, Background Queues, and Mailables.

---

## 🚀 Key Features

* **🔐 Authentication:** Secure Token-based auth using **Laravel Sanctum** (Custom `Employee` model).
* **👥 Employee Management:** Admin-controlled CRUD operations for employee profiles.
* **⏱️ Attendance System:** * Smart Check-in / Check-out logic.
    * Prevents duplicate check-ins or invalid check-outs.
    * Tracks daily status (Present/Absent).
* **📅 Leave Management:** * Employees can apply for leave.
    * **Authorization:** Only Admins can Approve/Reject leaves (via Laravel Policies).
    * Employees can only edit their own pending requests.
* **📩 Notifications:** Asynchronous email notifications sent to Admins via **Queues & Jobs** when a leave is applied.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 11
* **Database:** MySQL
* **Auth:** Laravel Sanctum
* **Queue Driver:** Database
* **Mail Driver:** Log (For local testing)

---

## ⚙️ Installation & Setup

1.  **Clone the repository**
    ```bash
    git clone <your-repo-url>
    cd <project-folder>
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Environment Configuration**
    Copy the example env file and generate the key.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    * Create a database in MySQL (e.g., `mini_hr_db`).
    * Update your `.env` file with DB credentials.
    * **Crucial:** Ensure Queue and Mail drivers are set for local testing:
    ```env
    DB_DATABASE=mini_hr_db
    QUEUE_CONNECTION=database
    MAIL_MAILER=log
    ```

5.  **Run Migrations**
    ```bash
    php artisan migrate
    ```

---

## 🏃‍♂️ How to Run

To fully test the application (including background emails), you need two terminal windows running.

**Terminal 1: Start the API Server**
```bash
php artisan serve --port=8081

Here is a clean, professional, and ready-to-paste README.md file. It covers all the features you implemented (Sanctum, Policies, Queues, Attendance Logic) in a structured format.
Markdown

# 🏢 Mini HR: Attendance & Leave Management API

A robust RESTful API built with **Laravel 11** & **MySQL** to manage employee records, daily attendance, and leave requests. This project demonstrates advanced Laravel concepts including Custom Authentication, Policies, Background Queues, and Mailables.

---

## 🚀 Key Features

* **🔐 Authentication:** Secure Token-based auth using **Laravel Sanctum** (Custom `Employee` model).
* **👥 Employee Management:** Admin-controlled CRUD operations for employee profiles.
* **⏱️ Attendance System:** * Smart Check-in / Check-out logic.
    * Prevents duplicate check-ins or invalid check-outs.
    * Tracks daily status (Present/Absent).
* **📅 Leave Management:** * Employees can apply for leave.
    * **Authorization:** Only Admins can Approve/Reject leaves (via Laravel Policies).
    * Employees can only edit their own pending requests.
* **📩 Notifications:** Asynchronous email notifications sent to Admins via **Queues & Jobs** when a leave is applied.

---

## 🛠️ Tech Stack

* **Framework:** Laravel 11
* **Database:** MySQL
* **Auth:** Laravel Sanctum
* **Queue Driver:** Database
* **Mail Driver:** Log (For local testing)

---

## ⚙️ Installation & Setup

1.  **Clone the repository**
    ```bash
    git clone <your-repo-url>
    cd <project-folder>
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    ```

3.  **Environment Configuration**
    Copy the example env file and generate the key.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    * Create a database in MySQL (e.g., `mini_hr_db`).
    * Update your `.env` file with DB credentials.
    * **Crucial:** Ensure Queue and Mail drivers are set for local testing:
    ```env
    DB_DATABASE=mini_hr_db
    QUEUE_CONNECTION=database
    MAIL_MAILER=log
    ```

5.  **Run Migrations**
    ```bash
    php artisan migrate
    ```

---

## 🏃‍♂️ How to Run

To fully test the application (including background emails), you need two terminal windows running.

**Terminal 1: Start the API Server**
```bash
php artisan serve --port=8081
```
**Terminal 2: Start the Queue Worker (For Emails)**
```bash
php artisan queue:work
```

## 📡 API Endpoints Reference

### 1. Authentication
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/register` | Register a new employee (Default role: employee) |
| `POST` | `/api/login` | Login to receive `Bearer Token` |
| `POST` | `/api/logout` | Revoke token |

### 2. Employees (Protected)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/employees` | List all employees |
| `POST` | `/api/employees` | Create a new employee |
| `GET` | `/api/employees/{id}` | Get employee details |

### 3. Attendance
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/attendances/check-in` | Marks attendance for today |
| `POST` | `/api/attendances/check-out` | Marks check-out time |
| `GET` | `/api/attendances` | View attendance history |

### 4. Leaves (Authorization Enabled)
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/leaves` | Apply for leave (Triggers Email Job) |
| `PUT` | `/api/leaves/{id}` | **Admin:** Approve/Reject status. **User:** Edit details. |


## 🧪 Testing Notes

1)  Testing Emails: Since MAIL_MAILER=log, checking emails will not send to a real inbox. Instead, check the log file:

      File: storage/logs/laravel.log

      Search for: "New Leave Request"

2)   Testing Permissions:

      Create a user with role: 'admin' in the database to test leave approvals.

      Regular employees will receive 403 Forbidden if they try to approve leaves.


## Author
Himanshu Singh