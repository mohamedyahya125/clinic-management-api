# 🏥 Clinic Management API

A comprehensive RESTful API built with Laravel 12 for managing clinic operations, patient records, appointments, medical history, billing, and healthcare services.

The project follows RESTful API principles and provides secure authentication using Laravel Sanctum.

---

## 🚀 Features

### Authentication & Security

- User Registration
- User Login
- User Logout
- Profile Management
- Laravel Sanctum Authentication
- Protected API Routes

### Patient Management

- Create Patients
- View Patient Details
- Update Patient Information
- Delete Patients

### Appointment Management

- Schedule Appointments
- View Appointments
- Update Appointment Status
- Cancel Appointments

### Medical Records

- Allergies Management
- Chronic Diseases Management
- Medications Management
- Surgery History Management
- Family Medical History Management

### Healthcare Services

- Emergency Contacts Management
- Insurance Information Management
- Visit Records Management

### Financial Management

- Invoice Creation
- Invoice Tracking
- Payment Management

### Development Features

- Form Request Validation
- API Resources
- Eloquent Relationships
- RESTful Architecture
- MySQL Database Integration
- Clean Project Structure

---

## 🛠️ Tech Stack

| Technology      | Version         |
| --------------- | --------------- |
| PHP             | 8.x             |
| Laravel         | 12              |
| MySQL           | Latest          |
| Authentication  | Laravel Sanctum |
| API Testing     | Postman         |
| Version Control | Git & GitHub    |

---

## 📂 Project Structure

```text
app
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Resources
├── Models

database
├── migrations
├── seeders

routes
└── api.php
```

---

## ⚙️ Installation

### Clone Repository

```bash
git clone https://github.com/mohamedyahya125/clinic-management-api.git
cd clinic-management-api
```

### Install Dependencies

```bash
composer install
```

### Create Environment File

```bash
cp .env.example .env
```

### Configure Database

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic
DB_USERNAME=root
DB_PASSWORD=
```

### Generate Application Key

```bash
php artisan key:generate
```

### Run Migrations

```bash
php artisan migrate
```

### Start Development Server

```bash
php artisan serve
```

Server will run on:

```text
http://127.0.0.1:8000
```

---

## 🔐 Authentication

This API uses Laravel Sanctum for authentication.

### Register

```http
POST /api/register
```

### Login

```http
POST /api/login
```

### Logout

```http
POST /api/logout
```

### Authorization Header

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 📋 API Modules

### Authentication

- Register
- Login
- Logout
- Update Profile

### Patients

- Create Patient
- Get All Patients
- Get Single Patient
- Update Patient
- Delete Patient

### Appointments

- Create Appointment
- Get Appointments
- Update Appointment
- Delete Appointment

### Invoices

- Create Invoice
- Get Invoice
- Update Invoice
- Delete Invoice

### Emergency Contacts

- Create Emergency Contact
- View Emergency Contacts
- Update Emergency Contact
- Delete Emergency Contact

### Insurance Information

- Create Insurance Record
- View Insurance Details
- Update Insurance Information
- Delete Insurance Information

### Chronic Diseases

- Create Disease Record
- View Disease Records
- Update Disease Record
- Delete Disease Record

### Allergies

- Create Allergy Record
- View Allergy Records
- Update Allergy Record
- Delete Allergy Record

### Medications

- Create Medication Record
- View Medications
- Update Medication
- Delete Medication

### Surgeries

- Create Surgery Record
- View Surgery Records
- Update Surgery Record
- Delete Surgery Record

### Family Medical History

- Create Family History Record
- View Family History
- Update Family History
- Delete Family History

---

## 🧪 API Testing

The project includes a complete Postman Collection for testing all API endpoints.

Import the Postman Collection and start testing immediately.

---

## 📊 Database Design

The database contains multiple related entities including:

- Users
- Patients
- Appointments
- Visits
- Invoices
- Payments
- Allergies
- Medications
- Surgeries
- Chronic Diseases
- Family Histories
- Emergency Contacts
- Insurance Information

---

## 🔄 Future Improvements

- Swagger/OpenAPI Documentation
- Automated Unit Testing
- Role & Permission System
- Notifications System
- Appointment Reminder Service
- Reporting Dashboard
- Docker Support

---

## 👨‍💻 Author

Mohamed Yahya

GitHub:
https://github.com/mohamedyahya125

---

## 📄 License

This project is open-source and available for educational and portfolio purposes.
