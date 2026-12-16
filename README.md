# Student Feedback System

A responsive CRUD web application using HTML, CSS and JavaScript for the interface and client-side validation, PHP for server-side processing, and MySQL for storage.

## Features
- Add student feedback with name, email, course/subject, rating and comments.
- View all feedback entries.
- Edit an existing entry.
- Delete an entry after confirmation.
- Browser-side validation and PHP-side validation.
- Prepared SQL statements and HTML escaping.

## Requirements
- XAMPP / WAMP / LAMP (Apache, PHP 8+, MySQL or MariaDB)
- Web browser
- Git (for GitHub upload)

## Run locally with XAMPP
1. Copy the `student_feedback_system` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database.sql`, and click **Go**. This creates the `student_feedback` database and table.
5. Open `config.php`. For a default XAMPP installation, the database settings are usually:
   - host: `localhost`
   - database: `student_feedback`
   - username: `root`
   - password: empty
6. Visit `http://localhost/student_feedback_system/`.

## Upload to a new GitHub repository
Create a new empty repository on https://github.com/new. Do not add a README, license or .gitignore there because this project already has a README.

Open Command Prompt / Terminal and run these commands from inside the project folder:

```bash
cd C:\\xampp\\htdocs\\student_feedback_system
git init
git add .
git commit -m "Initial commit: Student Feedback System"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/student-feedback-system.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username and use the repository URL shown by GitHub. GitHub may ask you to authenticate in your browser or with Git Credential Manager.

## Main files
- `index.php` — page layout and feedback list.
- `style.css` — responsive design.
- `script.js` — browser validation, AJAX requests and dynamic list updates.
- `config.php` — database connection.
- `api.php` — add, list, edit and delete operations.
- `database.sql` — database and table creation script.

## Security notes
The PHP API validates all submitted values and uses prepared statements. Output is HTML-escaped. For a production deployment, add authentication and authorization, CSRF protection, rate limiting, and HTTPS before allowing public users to modify or delete records.
