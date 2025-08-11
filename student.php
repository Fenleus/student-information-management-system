<?php
$student_id = '';
$first_name = '';
$last_name = '';
$age = '';
$grade_id = '';

if (isset($_GET['editStudent'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $edit = (int)$_GET['edit'];
    $sql = "SELECT * FROM student WHERE student_id = $edit";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $student_id = $row['student_id'];
        $first_name = htmlspecialchars($row['first_name']);
        $last_name = htmlspecialchars($row['last_name']);
        $age = (int)$row['age'];
        $grade_id = (int)$row['grade_id'];
    } else {
        echo "Record not found.";
    }

    $mysqli->close();
}

if (isset($_POST['addStudent'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $first_name = $mysqli->real_escape_string($_POST['first_name']);
    $last_name = $mysqli->real_escape_string($_POST['last_name']);
    $age = (int)$_POST['age'];
    $grade_id = (int)$_POST['grade_id'];

    $sql = "INSERT INTO student (first_name, last_name, age, grade_id) 
            VALUES ('$first_name', '$last_name', $age, $grade_id)";

    if ($mysqli->query($sql)) {
        echo "New student added successfully.";
    } else {
        echo "Error: " . $mysqli->error;
    }

    $mysqli->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['updateStudent'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $student_id = (int)$_POST['student_id'];
    $first_name = $mysqli->real_escape_string($_POST['first_name']);
    $last_name = $mysqli->real_escape_string($_POST['last_name']);
    $age = (int)$_POST['age'];
    $grade_id = (int)$_POST['grade_id'];

    $sql = "UPDATE student 
            SET first_name = '$first_name', 
                last_name = '$last_name', 
                age = $age,
                grade_id = $grade_id 
            WHERE student_id = $student_id";

    if ($mysqli->query($sql)) {
        echo "Student record updated successfully.";
    } else {
        echo "Error: " . $mysqli->error;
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
    <title>Student Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>
<button class="back-button" onclick="window.location.href='index.php'">Back</button>
<?php if (!$student_id): ?>
    <h3>Add Student</h3>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <select name="grade_id" required>
            <option value="">Select Year Level</option>
            <option value="1">Freshman</option>
            <option value="2">Sophomore</option>
            <option value="3">Junior</option>
            <option value="4">Senior</option>
        </select>
        <button type="submit" name="addStudent">Add Student</button>
    </form>
<?php endif; ?>

<?php if ($student_id): ?>
    <h3>Update Student</h3>
    <form method="POST" action="">
        <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
        <input type="text" name="first_name" value="<?php echo $first_name; ?>" placeholder="First Name" required>
        <input type="text" name="last_name" value="<?php echo $last_name; ?>" placeholder="Last Name" required>
        <input type="number" name="age" value="<?php echo $age; ?>" placeholder="Age" required>
        <select name="grade_id" required>
            <option value="">Select Year Level</option>
            <option value="1" <?php echo ($grade_id == 1) ? 'selected' : ''; ?>>Freshman</option>
            <option value="2" <?php echo ($grade_id == 2) ? 'selected' : ''; ?>>Sophomore</option>
            <option value="3" <?php echo ($grade_id == 3) ? 'selected' : ''; ?>>Junior</option>
            <option value="4" <?php echo ($grade_id == 4) ? 'selected' : ''; ?>>Senior</option>
        </select>
        <button type="submit" name="updateStudent">Update Student</button>
    </form>
<?php endif; ?>

<br><br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Grade ID</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $mysqli = new mysqli("localhost", "root", "", "finals");

        if ($mysqli->connect_errno) {
            echo "Failed to connect to MySQL: " . $mysqli->connect_error;
            exit();
        }

        $sql = "SELECT student_id, CONCAT(first_name, ' ', last_name) AS full_name, age, grade_id FROM student";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<tr>
                        <td>' . $row["student_id"] . '</td>
                        <td>' . $row["full_name"] . '</td>
                        <td>' . $row["age"] . '</td>
                        <td>' . $row["grade_id"] . '</td>
                        <td>
                            <form method="GET" action="">
                                <input type="hidden" name="edit" value="' . $row["student_id"] . '">
                                <button type="submit" name="editStudent">Edit</button>
                            </form>
                        </td>
                    </tr>';
            }
        } else {
            echo '<tr><td colspan="5">No records found</td></tr>';
        }

        $mysqli->close();
        ?>
    </tbody>
</table>

</body>
</html>
