⚡ DBMS Electricity Billing System

📌 Project Description

The Electricity Billing System is a web-based application developed using PHP, MySQL, HTML, and CSS.
This system helps electricity departments manage customer information and generate electricity bills efficiently.

The system allows administrators to create and manage bills, and customers to view and pay their electricity bills.

This project demonstrates the practical use of Database Management System (DBMS) concepts such as data storage, retrieval, and management.

---

🎯 Objectives

- To store customer electricity data in a database
- To generate electricity bills automatically
- To allow customers to view and pay bills
- To manage customer records efficiently

---

🛠️ Technologies Used

Frontend:

- HTML
- CSS

Backend:

- PHP

Database:

- MySQL

Server:

- XAMPP (Apache Server)

---

📂 Project Files Explanation

index.php -  Main homepage of the system


login.php -  Login page for users


register.php -  New customer registration


admin_dashboard.php -  Admin control panel


customer_dashboard.php - Customer dashboard


generate_bill_admin.php - Admin generates electricity bill


view_bill.php -  Customers can view their bill


pay_bill.php - Customers can pay their bill


receipt.php - Shows payment receipt


print_receipt.php - Prints the bill receipt


profile.php - Displays user profile


search.php -  Search customer details


update.php - Update customer information


delete.php - Delete customer record


total_report.php - Shows total billing reports


db.php -  Database connection file


style.css - Design and styling

---

⚙️ Installation and Setup

Step 1: Install XAMPP

Download and install XAMPP.

Start the following services:

- Apache
- MySQL

---

Step 2: Copy Project Folder

Place the project folder inside:

C:\xampp\htdocs\

Example:

C:\xampp\htdocs\DBMS_Electricity_Billing

---

Step 3: Create Database

Open:

http://localhost/phpmyadmin

Create a database named:

electricity_billing

---

Step 4: Create Tables

Example table for storing customer data:

CREATE TABLE customers (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
phone VARCHAR(15),
address TEXT
);

Example table for storing electricity bills:

CREATE TABLE bills (
bill_id INT AUTO_INCREMENT PRIMARY KEY,
customer_id INT,
units INT,
amount INT,
bill_date DATE,
status VARCHAR(20)
);

---

🚀 How the System Works

1️⃣ User Login

Users log in using their username and password.

The system checks the details in the MySQL database.

---

2️⃣ Admin Dashboard

The admin can:

- Add customers
- Generate electricity bills
- Update customer information
- Delete customer records
- View billing reports

---

3️⃣ Bill Generation

The admin enters the number of electricity units used.

The system calculates the bill amount and stores it in the database.

---

4️⃣ View Bill

Customers can log in and view their electricity bill.

They can check:

- Units consumed
- Total amount
- Bill date
- Payment status

---

5️⃣ Bill Payment

Customers can pay their bill through the system.

After payment:

Status changes to PAID.

---

6️⃣ Receipt Generation

After payment, a receipt is generated showing:

- Customer name
- Bill amount
- Payment date
- Payment status

Users can also print the receipt.

---

📊 DBMS Concepts Used

- Database Design
- Tables and Relationships
- SQL Queries
- CRUD Operations (Create, Read, Update, Delete)
- Data Storage and Retrieval

---

🔮 Future Improvements

- Online payment integration
- Email bill notifications
- Graphical billing reports
- Mobile-friendly design
