# Kwartisans Internship Repository

This repository contains all the tasks and projects assigned during my internship at Kwartisans.

## Overview

1. Clone the repository.
2. Open `index.html` in a web browser.

## Tasks
- [x] Task 1: Basic HTML page (`task1/index.html`)
- [x] Task 2: Generate Users CSV in PHP (`task 2/generate.php`)
- [ ] Task 3: [Description]
- And so on...

## Task 2: Users CSV Generator

This task involves creating a PHP script to generate a CSV file containing user data.

### Setup and Usage

1. **Prerequisites**: Ensure PHP is installed on your system. Check with `php -v`.

2. **Running the Script**:
   - Navigate to the project directory: `cd /home/pierrette/Code/kwartisans-internship`
   - Start the built-in PHP server: `php -S localhost:8000`
   - Open your browser and go to: `http://localhost:8000/task%202/generate.php`
     - Note: Use `%20` for the space in "task 2", or rename the folder to `task2` to avoid URL encoding.

3. **Alternative Setup with Apache**:
   - Install Apache and PHP: `sudo apt install apache2 php libapache2-mod-php`
   - Start Apache: `sudo systemctl start apache2`
   - Copy the project to `/var/www/html/kwartisans-internship/`
   - Access via: `http://localhost/kwartisans-internship/task%202/generate.php`

The script will generate and download a `users-YYYYMMDD-HHMMSS.csv` file containing sample user data. 