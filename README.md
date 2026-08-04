# 🏥 Clinic Management API

A comprehensive, scalable RESTful API backend built with **Laravel 11** designed to streamline medical clinic management. This API supports patient records, appointment scheduling, detailed visit logs, medical histories, billing, and document management.

---

## 🚀 System Architecture & Features

This system provides a complete set of API endpoints for clinic operations:

### 🔐 1. Authentication & User Profiles

- User registration, login, and token-based authentication via **Laravel Sanctum**.
- Doctor profile management including bio, experience years, and professional certificates (`CertificateController`).

### 👥 2. Patient Management & Medical Background

- **Patient Profiles:** Complete CRUD operations for patient demographic and contact data.
- **Emergency Contacts:** Store and manage emergency contact information per patient (`EmergencyContactController`).
- **Insurance Info:** Patient health insurance policy details and provider management (`InsuranceInfoController`).
- **Medical Histories:** Track chronic diseases (`ChronicDiseaseController`), allergies (`AllergyController`), surgeries (`SurgeryController`), and family medical histories (`FamilyHistoryController`).

### 📅 3. Appointments & Clinic Visits

- **Appointment Scheduling:** Book, update, and manage appointment statuses (`AppointmentController`).
- **Medical Visits:** Detailed medical visit logs including diagnoses, physical examination notes, and prescribed medications (`VisitController`, `MedicationController`).
- **Attachments:** Upload and manage patient lab results, X-rays, and medical documents (`AttachmentController`).

### 💳 4. Billing, Invoices & Payments

- Issue patient invoices for clinical services (`InvoiceController`).
- Record and track full or partial invoice payments (`PaymentController`).

---

## 🛠️ Tech Stack

- **Framework:** Laravel 11.x
- **Language:** PHP 8.2+
- **Authentication:** Laravel Sanctum
- **Database:** MySQL / PostgreSQL
- **Architecture:** Form Request Validations, Eloquent ORM, Resource Controllers.

---

## ⚡ Quick Start & Setup

### Prerequisites

Make sure you have installed:

- PHP >= 8.2
- Composer
- MySQL Server

### Installation Steps

1. **Clone the Repository:**
    ```bash
    git clone [https://github.com/mohamedyahya125/clinic-management-api.git](https://github.com/mohamedyahya125/clinic-management-api.git)
    cd clinic-management-api
    ```

- User registration, login, and token-based authentication via **Laravel Sanctum**.
- Doctor profile management including bio, experience years, and professional certificates (`CertificateController`).

### 👥 2. Patient Management & Medical Background

- **Patient Profiles:** Complete CRUD operations for patient demographic and contact data.
- **Emergency Contacts:** Store and manage emergency contact information per patient (`EmergencyContactController`).
- **Insurance Info:** Patient health insurance policy details and provider management (`InsuranceInfoController`).
- **Medical Histories:** Track chronic diseases (`ChronicDiseaseController`), allergies (`AllergyController`), surgeries (`SurgeryController`), and family medical histories (`FamilyHistoryController`).

### 📅 3. Appointments & Clinic Visits

- **Appointment Scheduling:** Book, update, and manage appointment statuses (`AppointmentController`).
- **Medical Visits:** Detailed medical visit logs including diagnoses, physical examination notes, and prescribed medications (`VisitController`, `MedicationController`).
- **Attachments:** Upload and manage patient lab results, X-rays, and medical documents (`AttachmentController`).

### 💳 4. Billing, Invoices & Payments

- Issue patient invoices for clinical services (`InvoiceController`).
- Record and track full or partial invoice payments (`PaymentController`).

---

## 🛠️ Tech Stack

- **Framework:** Laravel 11.x
- **Language:** PHP 8.2+
- **Authentication:** Laravel Sanctum
- **Database:** MySQL / PostgreSQL
- **Architecture:** Form Request Validations, Eloquent ORM, Resource Controllers.

---

## ⚡ Quick Start & Setup

### Prerequisites

Make sure you have installed:

- PHP >= 8.2
- Composer
- MySQL Server

### Installation Steps

1. **Clone the Repository:**
    ```bash
    git clone [https://github.com/mohamedyahya125/clinic-management-api.git](https://github.com/mohamedyahya125/clinic-management-api.git)
    cd clinic-management-api
    ```
