# College Gate Pass System

A web-based gate pass management system for colleges, built with PHP, MySQL and XAMPP.

## Features
- Students register, log in and apply for a gate pass
- 3-level approval: Teacher, then HOD, then Principal
- In-app notifications for every approval or rejection
- Pass ID and QR code generated after final approval
- Security verifies the pass, then records exit and return
- Request history and status tracking

## Roles
| Role | What they do |
|------|--------------|
| Student | Apply for a pass, track status, view the pass |
| Teacher | First-level approval |
| HOD | Second-level approval |
| Principal | Final approval, pass is generated |
| Security | Verify the pass, mark exit and return |

## Tech Stack
HTML, CSS, JavaScript, PHP, MySQL, XAMPP

## How to Run
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\gatepass`.
3. Open `http://localhost/phpmyadmin`, create a database named `gatepass_db`, and import `gatepass_db.sql`.
4. Open `http://localhost/gatepass/` in your browser.

## Author
Chaithra HP