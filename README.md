# Staff Salary Tracking System

A modern, secure, and fully-featured **Staff Management & Salary Tracking System** designed for educational institutions and organizations. This system provides comprehensive staff management, precise attendance tracking (including QR-code mobile check-in), multi-level leave approval workflows, detailed reporting, and automatic account management – all built with Laravel 12 and FilamentPHP.

Live Demo: [Add link if available]  
Demo Credentials: [Optional]

---

## Key Features

### Staff Management

- Add, edit, delete, and search staff profiles (name, contact, department, position, etc.)
- Advanced filtering, sorting, and bulk operations
- Data migration support from legacy systems

### Role-Based Access Control

- Multiple user roles: **Administrator, HR, Faculty Head, Lecturer, Staff**
- Granular permissions using **Filament Shield**
- Separate authenticated panels with role-specific dashboards

### Attendance Tracking

- Daily check-in / check-out with timestamp recording
- Track absences, tardiness, and overtime sessions
- **QR Code Mobile Attendance** – Staff can scan QR codes via mobile app for instant check-in
- Real-time sync between web and mobile

### Leave Management System

- Support for Annual, Special, Mission, Sick leaves, etc.
- Configurable multi-level approval workflow
- Automated email/SMS notifications and reminders
- Leave balance tracking and history

### Overtime & Session Tracking

- Record attendance for extra classes and scheduled sessions
- Generate overtime reports for payroll integration

### Reporting & Exports

- Customizable reports (Staff Directory, Attendance Summary, Leave Balance, Overtime Hours)
- Export to **PDF, Excel, CSV**
- Printable and shareable formats

### Security & Automation

- Automatic account locking after **7 years of inactivity**
- Reactivation workflow for dormant accounts
- Secure authentication with remember-me and password policies

### User Experience

- Fully responsive design (Desktop, Tablet, Mobile)
- Built with **Tailwind CSS** and **Alpine.js**
- Fast, reactive interface powered by **Livewire 3**
- WCAG-compliant accessibility features

### Mobile Application (Companion App)

- Native/hybrid mobile app for QR code attendance
- Real-time synchronization with central database
- Simple and intuitive scanning interface

---

## Technology Stack

| Technology              | Purpose                              |
|-------------------------|---------------------------------------|
| **Laravel 12**          | Backend Framework                     |
| **FilamentPHP 4**       | Beautiful Admin Panel & Resource Management |
| **Filament Shield**     | Advanced Role & Permission Management |
| **Livewire 3**          | Reactive Components                    |
| **Alpine.js**           | Lightweight Frontend Interactivity    |
| **Tailwind CSS**        | Modern, Responsive Styling            |
| **MySQL**               | Database                              |
| **Laravel Sanctum**     | API Authentication (for Mobile App)   |
| **Laravel Queue**       | Background Jobs (Reports, Notifications) |
| **Laravel Scheduler**   | Automated Tasks (Account Locking, Reminders) |

---

## Project Structure Highlights

- Clean MVC architecture  
- All Filament resources with full CRUD  
- Custom policies and gates for authorization  
- Queue workers for heavy tasks (PDF generation, emails)  
- Event-driven notifications  
- Seeders and factories for testing/demo data  

---

## Installation (Local Development)

```bash
git clone https://github.com/yourusername/staff-salary-tracking-system.git
cd staff-salary-tracking-system

composer install
cp .env.example .env

composer install

php artisan key:generate

php artisan serve

<!-- create database  Go to your project folder: \database\ database.sqlite->  -->

php artisan migrate
php artisan session:table
php artisan migrate

php artisan db:seed
