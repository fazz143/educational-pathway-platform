# Educational Pathway Platform

A web platform that helps students find universities and courses, apply for courses and book career guidance.
I developed it as a university group project for Aero Launch Pvt Ltd at the South Eastern University of Sri Lanka.

## Features

**Students**
- Browse six partner universities and their courses
- Sign up and log in (passwords are hashed)
- Apply for a course with a CV upload
- Book a career guidance appointment
- See their applications on a personal dashboard

**Admin**
- Dashboard with totals for students, courses and applications
- Add, edit and delete courses
- View students, course applicants and career guidance requests

## Built with

- PHP
- MySQL
- HTML, CSS and JavaScript

## Run it

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin, go to **Import** and import `database.sql`.
4. Open http://localhost/educational-pathway-platform/

Admin page: `/admin/admin.php`. A demo admin is created by `database.sql`:
`admin@example.com` / `admin123`. Change it before putting the site online.

## Author

M.F.F. Fazila
