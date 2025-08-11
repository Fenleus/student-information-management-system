<?php
$subject_id = '';
$subject_title = '';
$subject_code = '';
$course_id = '';
$course_title = ''; 

$mysqli = new mysqli("localhost", "root", "", "finals");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit(); 
}

$courses = [];
$sql = "SELECT course_id, course_title FROM course";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[$row['course_id']] = htmlspecialchars($row['course_title']);
    }
}

$mysqli->close();

$year_levels = ['Freshmen', 'Sophomore', 'Junior', 'Senior'];

if (isset($_GET['editSubject'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $edit = (int)$_GET['edit'];
    $sql = "SELECT s.*, c.course_title FROM subject s 
            JOIN course c ON s.course_id = c.course_id 
            WHERE s.subject_id = $edit";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $subject_id = $row['subject_id'];
        $subject_title = htmlspecialchars($row['subject_title']);
        $subject_code = htmlspecialchars($row['subject_code']);
        $course_id = (int)$row['course_id'];
        $course_title = htmlspecialchars($row['course_title']);
    } else {
        echo "Record not found.";
    }

    $mysqli->close();
}

if (isset($_POST['addSubject'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $subject_title = $mysqli->real_escape_string($_POST['subject_title']);
    $subject_code = $mysqli->real_escape_string($_POST['subject_code']);
    $course_id = (int)$_POST['course_id'];

    $sql = "INSERT INTO subject (subject_title, subject_code, course_id) 
            VALUES ('$subject_title', '$subject_code', $course_id)";

    if ($mysqli->query($sql)) {
        echo "New subject added successfully.";
    } else {
        echo "Error: " . $mysqli->error;
    }

    $mysqli->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['updateSubject'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $subject_id = (int)$_POST['subject_id'];
    $subject_title = $mysqli->real_escape_string($_POST['subject_title']);
    $subject_code = $mysqli->real_escape_string($_POST['subject_code']);
    $course_id = (int)$_POST['course_id'];

    $sql = "UPDATE subject 
            SET subject_title = '$subject_title', 
                subject_code = '$subject_code', 
                course_id = $course_id 
            WHERE subject_id = $subject_id";

    if ($mysqli->query($sql)) {
        echo "Subject record updated successfully.";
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
    <title>Subject Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>
<button class="back-button" onclick="window.location.href='index.php'">Back</button>
<form method="POST" action="">
    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
    <input type="text" name="subject_title" value="<?php echo $subject_title; ?>" placeholder="Subject Title" required>
    <input type="text" name="subject_code" value="<?php echo $subject_code; ?>" placeholder="Subject Code" required>

    <select name="course_id" required>
        <option value="" disabled>Select Course</option>
        <?php
        foreach ($courses as $id => $title) {
            $selected = ($course_id == $id) ? 'selected' : '';
            $year_level_index = array_search($id, array_keys($courses)) % count($year_levels);
            echo "<option value='$id' $selected>$title ({$year_levels[$year_level_index]})</option>";
        }
        ?>
    </select>

    <button type="submit" name="<?php echo $subject_id ? 'updateSubject' : 'addSubject'; ?>">
        <?php echo $subject_id ? 'Update Subject' : 'Add Subject'; ?>
    </button>
</form>

<br><br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Subject Title</th>
            <th>Subject Code</th>
            <th>Course Title</th>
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

        $sql = "SELECT s.*, c.course_title FROM subject s 
                JOIN course c ON s.course_id = c.course_id";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<tr>
                        <td>' . $row["subject_id"] . '</td>
                        <td>' . $row["subject_title"] . '</td>
                        <td>' . $row["subject_code"] . '</td>
                        <td>' . $row["course_title"] . '</td>
                        <td>
                            <form method="GET" action="">
                                <input type="hidden" name="edit" value="' . $row["subject_id"] . '">
                                <button type="submit" name="editSubject">Edit</button>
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
