📅 Automatic Time Table Generator
📌 Project Overview

The Automatic Time Table Generator is a web-based application developed to automate the process of generating academic timetables for educational institutions such as schools and colleges.

Traditionally, creating a timetable manually is a time-consuming task and often leads to scheduling conflicts. This system simplifies the process by automatically generating a structured timetable based on available subjects, time slots, and schedules.

The system is built using PHP, HTML, CSS, and MySQL, providing a simple and efficient interface for timetable management.

🎯 Objectives

The main objectives of this project are:

Automate timetable creation

Reduce human effort and scheduling errors

Manage subjects and time slots efficiently

Provide a simple interface for timetable management

Store and manage timetable data using a database

🛠 Technologies Used
Frontend

HTML

CSS

Backend

PHP

Database

MySQL

Tools

XAMPP / WAMP

phpMyAdmin

GitHub

📂 Project Structure
Automatic-Time-Table-Generator
│
├── SQL File
│   └── timetable_db.sql
│
├── ttg
│   ├── index.php
│   ├── dashboard.php
│   ├── add_subject.php
│   ├── add_teacher.php
│   ├── generate_timetable.php
│   ├── css
│   ├── js
│   └── other project files
│
├── README.md
└── .gitattributes
⚙ Features

Automatic timetable generation

Add/Edit/Delete timetable entries

Manage subjects

Manage time slots

Organized timetable display

Database-based system

Simple and user-friendly interface

🗄 Database

The system uses a MySQL database.

Database file included:

timetable_db.sql

This file contains the tables required to store:

Subjects

Timetable data

Scheduling information

🚀 Installation Guide
1️⃣ Download or Clone Repository
git clone https://github.com/molapiyajafarali/Automatic-Time-Table-Generator.git
2️⃣ Move Project to XAMPP

Copy the project folder to:

xampp/htdocs/
3️⃣ Start Server

Open XAMPP Control Panel and start:

Apache

MySQL

4️⃣ Create Database

Open phpMyAdmin

Create a new database:

timetable_db
5️⃣ Import Database

Import the file:

timetable_db.sql
6️⃣ Run the Project

Open browser and run:

http://localhost/ttg
📊 System Workflow

Admin enters subjects and scheduling information

The system processes the input data

The application generates the timetable automatically

Timetable is stored in the database

Users can view or manage the generated timetable

🔮 Future Enhancements

Admin / Student / Teacher login system

PDF export for timetable

Automatic clash detection

Mobile responsive UI

Notifications for schedule updates

Advanced timetable optimization

👨‍💻 Author

Molapiya Jafarali
BCA Student

GitHub:
https://github.com/molapiyajafarali

📄 License

This project is developed for educational purposes only.
