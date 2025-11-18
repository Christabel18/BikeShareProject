BikeShare PHP Project

Project Overview

BikeShare is a web-based bike-sharing system built with PHP, MySQL, and HTML, CSS and Bootstrap.
Users can:
- Register and provide account details
- Log in and manage their account
- Reserve bikes at various stations
- Choose bike types and payment methods

In the backend-php Folder, there are  files:
- db_connect.php : database connection file
- front_page.php : 
- registration.php: User sign up page
- account_details: page used to collect additional user information
- login.php: User login page
- dashboard.php: User dashboard
- reserve_bike: Page for user to reserve a Bike
- transaction.php: User payment transaction page
- reservation_confirmation.php: User Confirmation page after reservation
- download_reservation.php: For downloading user reservation details
- logout.php: User logout page
- bike_share_db.sql: SQL file to create the database and tables

The frontend-static folder contains only the front end aspect of the project

Setup Instructions

- Install/Open XAMPP
  - Ensure you have a local server environment with Apache and MySQL running.

- To run PHP files locally, they must be inside the XAMPP htdocs directory.
  - Locate your XAMPP installation (usually C:\xampp\ on Windows).
  - Open the htdocs folder:
      C:\xampp\htdocs\
  - Copy your BikeShare project folder into htdocs, so:
      C:\xampp\htdocs\[FOLDER NAME]

- Create Database
  - Open phpMyAdmin (http://localhost/phpmyadmin)
  - Create a database named BikeShare
  - Import BikeShare.sql (this includes all tables: USERS, RESERVATIONS, STATIONS, BIKE_TYPES)

- Update Database Connection
  - Open db_connect.php and update the MySQL credentials if necessary:
        $servername = "localhost";
        $username = "root";       // your DB username
        $password = "";           // your DB password
        $dbname = "BIKE_SHARING_DB";

- Run the Project
  - Open your browser and go to:
   http://localhost/[FOLDER NAME]/front_page.php

[FOLDER NAME] can be whatever the name of the folder where the php code is in directly in your xampp folder.

TOD0
- Admin Data
- Updating Bike Availability