<?php
$course_id = '';
$course_title = '';
$year_level_id = '';

if (isset($_GET['editCourse'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $edit= (int)$_GET['edit'];
    $sql = "SELECT * FROM course WHERE course_id = $edit";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $course_id = $row['course_id'];
        $course_title = htmlspecialchars($row['course_title']);
        $year_level_id = (int)$row['year_level_id'];
    } else {
        echo "Record not found.";
    }

    $mysqli->close();
}

if (isset($_POST['addCourse'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $course_title = $mysqli->real_escape_string($_POST['course_title']);
    $year_level_id = (int)$_POST['year_level_id'];

    $insert_course = "INSERT INTO course (course_title, year_level_id) 
                         VALUES ('$course_title', '$year_level_id')";

    if ($mysqli->query($insert_course)) {
        echo "New course added successfully.";
    } else {
        echo "Error: " . $mysqli->error;
    }

    $mysqli->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['updateCourse'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $course_id = (int)$_POST['course_id'];
    $course_title = $mysqli->real_escape_string($_POST['course_title']);
    $year_level_id = (int)$_POST['year_level_id'];

    $sql = "UPDATE course 
            SET course_title = '$course_title', 
                year_level_id = $year_level_id 
            WHERE course_id = $course_id";

    if ($mysqli->query($sql)) {
        echo "Course record updated successfully.";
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
    <title>Course Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>
<button class="back-button" onclick="window.location.href='index.php'">Back</button>
<form method="POST" action="">
    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
    <input type="text" name="course_title" value="<?php echo $course_title; ?>" placeholder="Course Title" required>

    <select name="year_level_id" required>
        <option value="" disabled>Select Year Level</option>
        <option value="1" <?php echo ($year_level_id == 1) ? 'selected' : ''; ?>>Freshmen</option>
        <option value="2" <?php echo ($year_level_id == 2) ? 'selected' : ''; ?>>Sophomore</option>
        <option value="3" <?php echo ($year_level_id == 3) ? 'selected' : ''; ?>>Junior</option>
        <option value="4" <?php echo ($year_level_id == 4) ? 'selected' : ''; ?>>Senior</option>
    </select>

    <button type="submit" name="<?php echo $course_id ? 'updateCourse' : 'addCourse'; ?>">
        <?php echo $course_id ? 'Update Course' : 'Add Course'; ?>
    </button>
</form>

<br><br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Course Title</th>
            <th>Year Level</th>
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

        $sql = "SELECT * FROM course";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $year_level_id = $row['year_level_id'];
                $year_level_query = "SELECT year_level FROM year_level WHERE year_level_id = $year_level_id";
                $year_level_result = $mysqli->query($year_level_query);
                $year_level = ($year_level_result->num_rows > 0) ? $year_level_result->fetch_assoc()['year_level'] : 'N/A';
                
                echo '<tr>
                        <td>' . $row["course_id"] . '</td>
                        <td>' . $row["course_title"] . '</td>
                        <td>' . $year_level . '</td>
                        <td>
                            <form method="GET" action="">
                                <input type="hidden" name="edit" value="' . $row["course_id"] . '">
                                <button type="submit" name="editCourse">Edit</button>
                            </form>
                        </td>
                    </tr>';
            }
        } else {
            echo '<tr><td colspan="4">No records found</td></tr>';
        }

        $mysqli->close();
        ?>
    </tbody>
</table>

</body>
</html>
