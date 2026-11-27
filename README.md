# Food Donation Platform

A web application that connects food donors with receivers to reduce waste and fight hunger.

## 🚀 Features

### For Donors (Individuals/Businesses)
- Register and login to the platform
- Add food donations with details (type, quantity, location, time)
- Track donation status
- View donation history

### For Receivers (NGOs, Orphanages, Shelters)
- Register and get verified by admin
- Browse available food donations
- Claim donations
- Confirm pickup

### For Admins
- Manage users (verify, delete)
- Manage donations
- View reports and analytics
- Monitor platform activity

## 🛠️ Technology Stack

- **Frontend**: HTML, CSS, JavaScript, Bootstrap
- **Backend**: PHP
- **Database**: MySQL
- **Server**: XAMPP (for local development)

## 📋 Prerequisites

- XAMPP (or any local server with PHP and MySQL)
- Web browser

## 🚀 Setup Instructions

### 1. Install XAMPP
- Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
- Start Apache and MySQL services

### 2. Database Setup
- Open phpMyAdmin (usually at http://localhost/phpmyadmin)
- Create a new database named `food_donation`
- Import the SQL schema from `database_schema.sql` file

### 3. Project Setup
- Place the project folder in `xampp/htdocs/` directory
- Name the folder `food_donation` (or any name you prefer)

### 4. Configuration
- Open `includes/db.php` file
- Update database credentials if needed (default: root, no password)

### 5. Running the Application
- Open your browser and go to `http://localhost/food_donation`
- The application should now be running

## 🔐 Default Admin Account

- **Username**: admin
- **Password**: (default password from database schema)

## 📖 Usage

### For Donors:
1. Register as a donor
2. Login to your account
3. Add food donations with required details
4. Wait for receivers to claim your donations

### For Receivers:
1. Register as a receiver (organization)
2. Wait for admin verification
3. Once verified, browse and claim available donations
4. Confirm pickup when collected

### For Admins:
1. Login to admin panel
2. Verify receiver accounts
3. Manage users and donations
4. View reports and analytics

## 📁 Directory Structure

```
food_donation/
├── css/
│   └── style.css
├── js/
│   └── main.js
├── images/
├── includes/
│   ├── db.php
│   └── auth.php
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── manage_users.php
│   ├── manage_donations.php
│   ├── reports.php
│   └── ...
├── donor/
│   ├── index.php
│   ├── add_donation.php
│   ├── my_donations.php
│   └── ...
├── receiver/
│   ├── index.php
│   ├── available_donations.php
│   ├── my_donations.php
│   └── ...
├── database_schema.sql
├── index.php
├── login.php
├── register.php
└── logout.php
```

## 🛡️ Security Features

- Password hashing using PHP's password_hash()
- Input sanitization
- SQL injection prevention using prepared statements
- Session management
- User role-based access control

## 📝 Notes

- The application uses PHP sessions for authentication
- Database connection is established through includes/db.php
- All user inputs are sanitized to prevent XSS attacks
- The system automatically handles foreign key relationships

## 🤝 Contributing

Feel free to fork this project and submit pull requests for improvements.

## 📄 License

This project is created for educational purposes.
