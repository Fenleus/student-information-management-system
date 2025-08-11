<?php
$message = ''; 
$year_level = '';
$curriculum_id = '';
$year_level_id = '';

$mysqli = new mysqli("localhost", "root", "", "finals");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$year_level_options = [];
$curriculum_options = [];

$sql_year_levels = "SELECT year_level_id, year_level FROM year_level";
$result_year_levels = $mysqli->query($sql_year_levels);
if ($result_year_levels->num_rows > 0) {
    while ($row = $result_year_levels->fetch_assoc()) {
        $year_level_options[] = $row;
    }
}

$sql_curriculum = "SELECT curriculum_id, curriculum_start_date, curriculum_end_date FROM curriculum";
$result_curriculum = $mysqli->query($sql_curriculum);
if ($result_curriculum->num_rows > 0) {
    while ($row = $result_curriculum->fetch_assoc()) {
        $curriculum_options[] = $row;
    }
}

if (isset($_POST['addYearLevel'])) {
    $year_level = $mysqli->real_escape_string($_POST['year_level']);
    $curriculum_id = (int)$_POST['curriculum_id'];

    $sql = "INSERT INTO year_level (year_level, curriculum_id) 
            VALUES ('$year_level', $curriculum_id)";

    if ($mysqli->query($sql)) {
        $message = "New year level added successfully.";
    } else {
        $message = "Error: " . $mysqli->error;
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_POST['updateYearLevel'])) {
    $year_level_id = (int)$_POST['year_level_id'];
    $year_level = $mysqli->real_escape_string($_POST['year_level']);
    $curriculum_id = (int)$_POST['curriculum_id'];

    $sql = "UPDATE year_level 
            SET year_level = ?, curriculum_id = ? 
            WHERE year_level_id = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('sii', $year_level, $curriculum_id, $year_level_id);

    if ($stmt->execute()) {
        $message = "Year level record updated successfully.";
    } else {
        $message = "Error: " . $mysqli->error;
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

if (isset($_GET['edit'])) {
    $year_level_id = (int)$_GET['edit'];

    $stmt = $mysqli->prepare("SELECT year_level, curriculum_id FROM year_level WHERE year_level_id = ?");
    $stmt->bind_param('i', $year_level_id);
    $stmt->execute();
    $stmt->bind_result($year_level, $curriculum_id);
    $stmt->fetch();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Year Level Management</title>
    <link rel="stylesheet" href="db.css">
</head>
<body>
<button class="back-button" onclick="window.location.href='index.php'">Back</button>
<?php if (!empty($message)): ?>
    <div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="year_level_id" value="<?php echo $year_level_id; ?>">

    <label for="year_level">Year Level Name</label>
    <select name="year_level" required>
        <option value="">Select Year Level</option>
        <option value="1" <?php echo ($year_level_id === '1') ? 'selected' : ''; ?>>Freshmen</option>
        <option value="2" <?php echo ($year_level_id === '2') ? 'selected' : ''; ?>>Sophomore</option>
        <option value="3" <?php echo ($year_level_id === '3') ? 'selected' : ''; ?>>Junior</option>
        <option value="4" <?php echo ($year_level_id === '4') ? 'selected' : ''; ?>>Senior</option>
    </select>

    <label for="curriculum_id">Curriculum</label>
    <select name="curriculum_id" required>
        <option value="" diasbled>Select Curriculum</option>
        <?php foreach ($curriculum_options as $curriculum): ?>
            <option value="<?php echo $curriculum['curriculum_id']; ?>" 
                <?php echo ($curriculum['curriculum_id'] == $curriculum_id) ? 'selected' : ''; ?>>
                <?php echo $curriculum['curriculum_start_date'] . " - " . $curriculum['curriculum_end_date']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" name="<?php echo $year_level_id ? 'updateYearLevel' : 'addYearLevel'; ?>">
        <?php echo $year_level_id ? 'Update Year Level' : 'Add Year Level'; ?>
    </button>
</form>

<br><br>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Year Level Name</th>
            <th>Curriculum</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT yl.year_level_id, yl.year_level, c.curriculum_start_date, c.curriculum_end_date 
                FROM year_level yl
                LEFT JOIN curriculum c ON yl.curriculum_id = c.curriculum_id";
        $result = $mysqli->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<tr>
                        <td>' . $row["year_level_id"] . '</td>
                        <td>' . $row["year_level"] . '</td>
                        <td>' . $row["curriculum_start_date"] . ' - ' . $row["curriculum_end_date"] . '</td>
                        <td>
                            <form method="GET" action="">
                                <input type="hidden" name="edit" value="' . $row["year_level_id"] . '">
                                <button type="submit">Edit</button>
                            </form>
                        </td>
                    </tr>';
            }
        } else {
            echo '<tr><td colspan="4">No records found</td></tr>';
        }
        ?>
    </tbody>
</table>

</body>
</html>
