<?php
$curriculum_id = '';
$curriculum_start_date = '';
$curriculum_end_date = '';
$is_active = '';

if (isset($_GET['editCurriculum'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $edit = (int)$_GET['edit'];
    $sql = "SELECT * FROM curriculum WHERE curriculum_id = $edit";
    $result = $mysqli->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $curriculum_id = $row['curriculum_id'];
        $curriculum_start_date = htmlspecialchars($row['curriculum_start_date']);
        $curriculum_end_date = htmlspecialchars($row['curriculum_end_date']);
        $is_active = $row['is_active'] ? 'TRUE' : 'FALSE';
    } else {
        echo "Record not found.";
    }

    $mysqli->close();
}

if (isset($_POST['addCurriculum'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $curriculum_start_date = $mysqli->real_escape_string($_POST['curriculum_start_date']);
    $curriculum_end_date = $mysqli->real_escape_string($_POST['curriculum_end_date']);
    $is_active = 1; 

    $deactivate_sql = "UPDATE curriculum SET is_active = 0 WHERE is_active = 1";
    if (!$mysqli->query($deactivate_sql)) {
        echo "Error deactivating old curriculums: " . $mysqli->error;
        exit();
    }

    $insert_sql = "INSERT INTO curriculum (curriculum_start_date, curriculum_end_date, is_active) 
                   VALUES ('$curriculum_start_date', '$curriculum_end_date', $is_active)";
    
    if (!$mysqli->query($insert_sql)) {
        echo "Error inserting new curriculum: " . $mysqli->error;
        exit();
    }

    $curriculum_id = $mysqli->insert_id;

    $year_levels = [
        ['id' => 1, 'name' => 'Freshmen'],
        ['id' => 2, 'name' => 'Sophomore'],
        ['id' => 3, 'name' => 'Junior'],
        ['id' => 4, 'name' => 'Senior']
    ];

    foreach ($year_levels as $level) {
        $insert_year_level_sql = "INSERT INTO year_level (year_level, curriculum_id) 
                                   VALUES ('{$level['name']}', $curriculum_id)";

        if (!$mysqli->query($insert_year_level_sql)) {
            echo "Error inserting year level: " . $mysqli->error;
            exit();
        }
    }

    $deactivate_sql = "CALL deactivate_old_curriculum($curriculum_id)";
    if (!$mysqli->query($deactivate_sql)) {
        echo "Error deactivating old curriculum: " . $mysqli->error;
        exit();
    }

    $mysqli->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['updateCurriculum'])) {
    $mysqli = new mysqli("localhost", "root", "", "finals");

    if ($mysqli->connect_errno) {
        echo "Failed to connect to MySQL: " . $mysqli->connect_error;
        exit();
    }

    $curriculum_id = $_POST['curriculum_id'];
    $curriculum_start_date = $_POST['curriculum_start_date'];
    $curriculum_end_date = $_POST['curriculum_end_date'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $mysqli->prepare("UPDATE curriculum 
                              SET curriculum_start_date = ?, curriculum_end_date = ?, is_active = ? 
                              WHERE curriculum_id = ?");
    $stmt->bind_param('ssii', $curriculum_start_date, $curriculum_end_date, $is_active, $curriculum_id);

    if ($stmt->execute()) {
        echo "Curriculum updated successfully.";
    } else {
        echo "Error updating curriculum: " . $stmt->error;
    }

    $stmt->close();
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
    <title>Curriculum Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>
<button class="back-button" onclick="window.location.href='index.php'">Back</button>
<form method="POST" action="">
    <input type="hidden" name="curriculum_id" value="<?php echo $curriculum_id; ?>">
    <input type="date" name="curriculum_start_date" value="<?php echo $curriculum_start_date; ?>" placeholder="Start Date" required>
    <input type="date" name="curriculum_end_date" value="<?php echo $curriculum_end_date; ?>" placeholder="End Date" required>
    <button type="submit" name="<?php echo $curriculum_id ? 'updateCurriculum' : 'addCurriculum'; ?>">
        <?php echo $curriculum_id ? 'Update Curriculum' : 'Add Curriculum'; ?>
    </button>
</form>

<br><br>

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Active</th>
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

        $sql = "SELECT * FROM curriculum";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<tr>
                        <td>' .$row["curriculum_id"]. '</td>
                        <td>' .$row["curriculum_start_date"]. '</td>
                        <td>' .$row["curriculum_end_date"]. '</td>
                        <td>' .($row["is_active"] ? 'ACTIVE' : 'INACTIVE'). '</td>
                        <td>
                            <form method="GET" action="">
                                <input type="hidden" name="edit" value="' . $row["curriculum_id"] . '">
                                <button type="submit" name="editCurriculum">Edit</button>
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
