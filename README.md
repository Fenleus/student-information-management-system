# Student Information Management System

A comprehensive PHP-based web application for managing student information, courses, subjects, grades, and curriculum data. This system provides a complete educational database management solution with an intuitive web interface.

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [File Structure](#file-structure)
- [Usage](#usage)
- [Database Schema](#database-schema)
- [Screenshots](#screenshots)
- [Contributing](#contributing)

## ✨ Features

- **Student Management**: Add, edit, and view student records with personal information
- **Course Management**: Manage academic courses with year level associations
- **Subject Management**: Handle subjects linked to specific courses
- **Grade Management**: Record and track student grades for different subjects
- **Curriculum Management**: Manage curriculum periods with start/end dates
- **Year Level Management**: Handle different academic year levels (Freshman, Sophomore, Junior, Senior)
- **Responsive Design**: Clean, mobile-friendly interface
- **Grade Analytics**: Automatic calculation of student average grades

## 🔧 System Requirements

- **Web Server**: Apache/Nginx
- **PHP**: Version 7.0 or higher
- **Database**: MySQL 5.7 or higher
- **Browser**: Modern web browser (Chrome, Firefox, Safari, Edge)

## 📦 Installation

1. **Clone or Download** the project files to your web server directory
2. **Database Setup**: Create a MySQL database named `finals`
3. **Configure Database Connection**: Update database credentials in all PHP files if needed
   ```php
   $mysqli = new mysqli("localhost", "root", "", "finals");
   ```

## 🗄️ Database Setup

Create the following tables in your `finals` database:

### Tables Required:

1. **student**
   - `student_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `first_name` (VARCHAR)
   - `last_name` (VARCHAR)
   - `age` (INT)
   - `grade_id` (INT)

2. **course**
   - `course_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `course_title` (VARCHAR)
   - `year_level_id` (INT)

3. **subject**
   - `subject_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `subject_title` (VARCHAR)
   - `subject_code` (VARCHAR)
   - `course_id` (INT, FOREIGN KEY)

4. **grades**
   - `grade_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `grade` (DECIMAL)
   - `student_id` (INT, FOREIGN KEY)
   - `subject_code` (VARCHAR, FOREIGN KEY)

5. **curriculum**
   - `curriculum_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `curriculum_start_date` (DATE)
   - `curriculum_end_date` (DATE)
   - `is_active` (BOOLEAN)

6. **year_level**
   - `year_level_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
   - `year_level` (VARCHAR)
   - `curriculum_id` (INT, FOREIGN KEY)

## 📁 File Structure

```
/
├── index.php           # Main dashboard/navigation page
├── student.php         # Student management interface
├── course.php          # Course management interface
├── subject.php         # Subject management interface
├── grade.php           # Grade management interface
├── curriculum.php      # Curriculum management interface
├── year_level.php      # Year level management interface
├── db.css             # Stylesheet for all pages
└── README.md          # Project documentation
```

### File Descriptions:

- **`index.php`**: Main landing page with navigation menu to all system modules
- **`student.php`**: Complete CRUD operations for student records
- **`course.php`**: Manage courses with year level associations
- **`subject.php`**: Handle subjects linked to courses
- **`grade.php`**: Advanced grade management with student-subject matrix view
- **`curriculum.php`**: Manage curriculum periods with automatic year level creation
- **`year_level.php`**: Manage academic year levels linked to curriculum
- **`db.css`**: Responsive CSS styling for consistent UI across all pages

## 🚀 Usage

### Getting Started

1. **Access the System**: Navigate to `index.php` in your web browser
2. **Navigation**: Use the main menu to access different modules:
   - Students
   - Subjects  
   - Grades
   - Courses
   - Year Levels
   - Curriculums

### Module Features:

#### Student Management
- Add new students with personal information
- Edit existing student records
- View all students in a structured table
- Associate students with year levels

#### Course Management
- Create courses linked to specific year levels
- Edit course information
- View all courses with their associated year levels

#### Subject Management
- Add subjects with unique codes
- Link subjects to specific courses
- Edit subject details

#### Grade Management
- Record grades for student-subject combinations
- View comprehensive grade matrix
- Automatic average grade calculation
- Prevent duplicate grade entries

#### Curriculum Management
- Create curriculum periods with date ranges
- Automatic deactivation of old curriculums
- Automatic year level creation for new curriculums

#### Year Level Management
- Manage academic year levels
- Link year levels to specific curriculums

## 🎨 Design Features

- **Responsive Layout**: Works on desktop and mobile devices
- **Clean Interface**: Professional styling with hover effects
- **Form Validation**: Client and server-side validation
- **Error Handling**: Comprehensive error messages
- **Navigation**: Consistent back buttons and menu system

## 🔒 Security Features

- **SQL Injection Prevention**: Uses prepared statements and input sanitization
- **Data Validation**: Server-side validation for all inputs
- **Error Handling**: Proper MySQL error handling
- **Data Integrity**: Prevents duplicate entries where appropriate

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📝 Notes

- Database credentials are currently set for local development (`localhost`, `root`, no password)
- Update database connection details in production environments
- Ensure proper MySQL privileges for the database user
- Regular backups recommended for production use

## 🐛 Troubleshooting

### Common Issues:

1. **Database Connection Failed**: Check MySQL service and credentials
2. **Tables Not Found**: Ensure all required tables are created
3. **Permission Denied**: Check file permissions on web server
4. **Styling Issues**: Verify `db.css` is accessible

### Database Connection Example:
```php
$mysqli = new mysqli("localhost", "root", "", "finals");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}
```

---

**Last Updated**: August 2025  
**Version**: 1.0  
**Author**: Database Management System
