<?php
$grade_id = '';
$grade = '';
$student_id = '';
$subject_code = '';

if (isset($_GET['editGrade'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $edit = (int)$_GET['edit'];
    $sql = "SELECT * FROM grades WHERE grade_id = $edit";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $grade_id = $row['grade_id'];
        $grade = htmlspecialchars($row['grade']);
        $student_id = (int)$row['student_id'];
        $subject_code = htmlspecialchars($row['subject_code']);
    } else {
        echo "Record not found.";
    }

    $mysqli->close();
}

if (isset($_POST['updateGrade'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $grade_id = (int)$_POST['grade_id'];
    $grade = (float)$_POST['grade'];
    $subject_code = $_POST['subject_code'];
    $student_id = (int)$_POST['student_id'];

    // Check if the combination of student_id and subject_code already exists for another record
    $check_sql = "SELECT * FROM grades WHERE student_id = $student_id AND subject_code = '$subject_code' AND grade_id != $grade_id";
    $check_result = $mysqli->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "Error: A grade for this student and subject already exists. Please update the existing record.";
    } else {
        // Proceed with the update if no duplicate found
        $sql = "UPDATE grades 
                SET grade = $grade, subject_code = '$subject_code'
                WHERE grade_id = $grade_id";

        if ($mysqli->query($sql)) {
            echo "Grade record updated successfully.";
        } else {
            echo "Error: " . $mysqli->error;
        }
    }

    $mysqli->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['addGrade'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $grade = (float)$_POST['grade'];
    $student_id = (int)$_POST['student_id'];
    $subject_code = $_POST['subject_code'];

    // Check if the record already exists
    $check_sql = "SELECT * FROM grades WHERE student_id = $student_id AND subject_code = '$subject_code'";
    $check_result = $mysqli->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "Error: A grade for this student and subject already exists. Please update the existing record.";
    } else {
        $sql_insert = "INSERT INTO grades (grade, student_id, subject_code) 
                       VALUES ($grade, $student_id, '$subject_code')";

        if ($mysqli->query($sql_insert)) {
            echo "New grade added successfully.";
        } else {
            echo "Error: " . $mysqli->error;
        }
    }

    $mysqli->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>

<!-- Back Button -->
<button class="back-button" onclick="window.location.href='index.php'">Back</button>

<?php if (!$grade_id): ?>
    <h2>Add New Grade</h2>
    <form method="POST" action="">
        <label for="grade">Grade:</label>
        <input type="number" name="grade" placeholder="Grade" required step="0.01">

        <label for="student_id">Student:</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php
            $mysqli = new mysqli("localhost", "root", "", "finals");
            $sql = "SELECT student_id, CONCAT(first_name, ' ', last_name) AS student_name FROM student";
            $result = $mysqli->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['student_id'] . "'>" . htmlspecialchars($row['student_name']) . "</option>";
            }
            $mysqli->close();
            ?>
        </select>

        <label for="subject_code">Subject:</label>
        <select name="subject_code" required>
            <option value="">Select Subject</option>
            <?php
            $mysqli = new mysqli("localhost", "root", "", "finals");
            $sql = "SELECT subject_code, subject_title FROM subject";
            $result = $mysqli->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['subject_code'] . "'>" . htmlspecialchars($row['subject_title']) . "</option>";
            }
            $mysqli->close();
            ?>
        </select>

        <button type="submit" name="addGrade">Add Grade</button>
    </form>
<?php endif; ?>

<br><br>

<?php if ($grade_id): ?>
    <h2>Edit Grade</h2>
    <form method="POST" action="">
        <input type="hidden" name="grade_id" value="<?php echo $grade_id; ?>">
        
        <label for="grade">Grade:</label>
        <input type="number" name="grade" value="<?php echo $grade; ?>" placeholder="Grade" required step="0.01">

        <label for="student_id">Student:</label>
        <select name="student_id" disabled>
            <?php
            $mysqli = new mysqli("localhost", "root", "", "finals");
            $sql = "SELECT student_id, CONCAT(first_name, ' ', last_name) AS student_name FROM student";
            $result = $mysqli->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['student_id'] . "'" . ($student_id == $row['student_id'] ? " selected" : "") . ">" . htmlspecialchars($row['student_name']) . "</option>";
            }
            $mysqli->close();
            ?>
        </select>

        <label for="subject_code">Subject:</label>
        <select name="subject_code" required>
            <?php
            $mysqli = new mysqli("localhost", "root", "", "finals");
            $sql = "SELECT subject_code, subject_title FROM subject";
            $result = $mysqli->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['subject_code'] . "'" . ($subject_code == $row['subject_code'] ? " selected" : "") . ">" . htmlspecialchars($row['subject_title']) . "</option>";
            }
            $mysqli->close();
            ?>
        </select>

        <button type="submit" name="updateGrade">Update Grade</button>
    </form>
<?php endif; ?>

<br><br>

<table border="1">
<thead>
    <tr>
        <th>Student</th>
        <th>Subjects</th>
        <th>Grades</th>
        <th>Action</th>
        <th>Average Grade</th>
    </tr>
</thead>
<tbody>
    <?php
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    // Fetch all students
    $students_sql = "SELECT student_id, CONCAT(first_name, ' ', last_name) AS student_name FROM student";
    $students_result = $mysqli->query($students_sql);

    if ($students_result->num_rows > 0) {
        while ($student = $students_result->fetch_assoc()) {
            $student_id = $student['student_id'];

            // Calculate average grade for this student
            $average_sql = "SELECT AVG(grade) AS average_grade FROM grades WHERE student_id = $student_id";
            $average_result = $mysqli->query($average_sql);
            $average_data = $average_result->fetch_assoc();
            $average_grade = $average_data['average_grade'] ?? 0;

            echo '<tr>';
            echo '<td>' . htmlspecialchars($student['student_name']) . '</td>';

            echo '<td colspan="3">';
            echo '<table border="1" style="width:100%;">';
            
            // Fetch all subjects
            $subjects_sql = "SELECT subject_code, subject_title FROM subject";
            $subjects_result = $mysqli->query($subjects_sql);

            while ($subject = $subjects_result->fetch_assoc()) {
                $subject_code = $subject['subject_code'];

                // Fetch the grade for this student and subject
                $grade_sql = "
                    SELECT grade, grade_id 
                    FROM grades 
                    WHERE student_id = $student_id
                    AND subject_code = '$subject_code'
                ";
                $grade_result = $mysqli->query($grade_sql);
                $grade_data = $grade_result->fetch_assoc();
                $grade = $grade_data ? $grade_data['grade'] : "-";

                echo '<tr>';
                echo '<td>' . htmlspecialchars($subject['subject_title']) . '</td>';
                echo '<td>' . htmlspecialchars($grade) . '</td>';
                echo '<td>';
                if ($grade !== "-") {
                    echo '<a href="?editGrade=1&edit=' . $grade_data['grade_id'] . '">Edit</a>';
                } else {
                    echo '-';
                }
                echo '</td>';
                echo '</tr>';
            }

            echo '</table>';
            echo '</td>';
            echo '<td>' . ($average_grade ? number_format($average_grade, 2) : '-') . '</td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="5">No students found.</td></tr>';
    }

    $mysqli->close();
    ?>
</tbody>
</table>


</body>
</html>
