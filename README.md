# CodeIgniter 4 User Authentication System

A secure user authentication system built with CodeIgniter 4.  
This project demonstrates industry-level login, registration, session handling, and security practices.

---

## Features Implemented

### 🔹 User Registration  
Users can create accounts with proper server-side validation. Passwords are securely stored using PHP password hashing.

### 🔹 Secure Login  
Login system validates credentials and creates sessions for authenticated users.

### 🔹 Remember Me  
Optional persistent login implemented using cookies to keep users logged in after browser restart.

### 🔹 Session Management  
Session regeneration after login and session destroy on logout implemented to prevent session hijacking.

### 🔹 Auth Filter  
Protected dashboard routes using CodeIgniter Filters to block unauthorized access.

### 🔹 CSRF Protection  
All forms are protected using CSRF tokens to prevent cross-site request forgery attacks.

### 🔹 Input Validation  
Email normalization, trimming and server-side validation applied on all forms.

### 🔹 Rate Limiting  
Login attempts are limited to prevent brute-force attacks.

### 🔹 Clean UI  
Login, Register and Dashboard designed using card-based responsive layout.

---

## Planned Improvements

- Account locking after multiple failed attempts  
- Forgot password functionality (token based)  
- Email verification  
- Login activity logging  
- Role based access (Admin/User)  
- UI enhancements and inline validation messages  

---

## Development Approach

This project follows incremental development.  
Core authentication features were implemented first, followed by UI improvements and security enhancements.  
New features are continuously added using Git version control.

---

## Tech Stack

- PHP 8.2  
- CodeIgniter 4  
- MySQL  
- HTML / CSS  
- Git & GitHub  

---

## Screenshots

### Login Page
![Login](screenshots/login.png)

### Register Page
![Register](screenshots/register.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)


---

##  Author

Suman Tiwari

