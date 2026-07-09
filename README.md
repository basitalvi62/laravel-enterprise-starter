# Laravel Enterprise API Boilerplate

A production-ready Laravel 12 API Boilerplate built with clean architecture, modern PHP practices, and enterprise development standards.

This project demonstrates how to build scalable REST APIs using Laravel while following SOLID principles, service-oriented architecture, static analysis, code formatting, and automated testing.

> **Project Status:** 🚧 Active Development

---

# Features

### Authentication

* User Registration
* Laravel Sanctum Authentication
* API Token Management

### Architecture

* Service Layer
* Action Classes
* Form Requests
* API Resources
* Dependency Injection
* Thin Controllers
* Versioned API (`/api/v1`)

### Code Quality

* PHP 8.4
* Laravel 12
* Laravel Pint
* PHPStan (Larastan)
* Strict Types
* PSR-12 Coding Standards

---

# Tech Stack

| Technology      | Version            |
| --------------- | ------------------ |
| PHP             | 8.4                |
| Laravel         | 12                 |
| Authentication  | Laravel Sanctum    |
| Database        | MySQL              |
| Testing         | Pest               |
| Static Analysis | PHPStan (Larastan) |
| Code Formatter  | Laravel Pint       |

---

# Project Structure

```text
app
├── Actions
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Resources
├── Models
├── Services
└── ...
```

---

# Installation

Clone the repository.

```bash
git clone https://github.com/basitalvi62/laravel-enterprise-starter.git
```

Move into the project.

```bash
cd laravel-enterprise-starter
```

Install dependencies.

```bash
composer install
```

Create the environment file.

```bash
cp .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Run database migrations.

```bash
php artisan migrate
```

Start the development server.

```bash
php artisan serve
```

---

# Code Quality

Run the formatter.

```bash
composer pint
```

Run static analysis.

```bash
composer stan
```

Run the test suite.

```bash
composer test
```

---

# Current API Endpoints

| Method | Endpoint                | Description         |
| ------ | ----------------------- | ------------------- |
| POST   | `/api/v1/auth/register` | Register a new user |

---

# Development Principles

This project follows these principles:

* Clean Architecture
* SOLID Principles
* Service-Oriented Design
* Dependency Injection
* Thin Controllers
* Request Validation
* API Resources
* Static Analysis
* Consistent Code Style

---

# Roadmap

## Authentication

* ✅ Register
* ⏳ Login
* ⏳ Logout
* ⏳ Refresh Token
* ⏳ Email Verification
* ⏳ Password Reset

## User Management

* ⏳ User Profile
* ⏳ Update Profile
* ⏳ Change Password

## API

* ⏳ Standard API Responses
* ⏳ Global Exception Handler
* ⏳ Pagination
* ⏳ Filtering
* ⏳ Sorting
* ⏳ API Documentation

## Quality

* ⏳ Feature Tests
* ⏳ GitHub Actions CI
* ⏳ Docker Support

---

# Contributing

Contributions, suggestions, and improvements are welcome. Feel free to open an issue or submit a pull request.

---

# License

This project is open-sourced under the MIT License.
