<?php
require_once "config/database.php";
require_once "classes/Student.php";

$database = new Database();
$db       = $database->connect();
$student  = new Student($db);

$result = $student->getAll();
$count  = $result->rowCount();

// Handle delete action
$msg = "";
if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    $msg = "<div class='alert success'>Student deleted successfully!</div>";
}
if (isset($_GET['added']) && $_GET['added'] == 1) {
    $msg = "<div class='alert success'>Student added successfully!</div>";
}
if (isset($_GET['updated']) && $_GET['updated'] == 1) {
    $msg = "<div class='alert success'>Student updated successfully!</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Records</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; margin-bottom: 20px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        a.btn { padding: 8px 16px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }
        a.btn-edit { background: #2196F3; }
        a.btn-delete { background: #f44336; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f9f9f9; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 10px; font-size: 12px; background: #e3f2fd; color: #1565c0; }
        .alert { padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; }
        .alert.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .no-data { text-align: center; padding: 30px; color: #888; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>📚 Student Records (<?= $count ?>)</h2>
        <a href="pages/add.php" class="btn">+ Add Student</a>
    </div>

    <?= $msg ?>

    <?php if ($count > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['course']) ?></td>
                <td><span class="badge">Year <?= $row['year_level'] ?></span></td>
                <td>
                    <a href="pages/edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="pages/delete.php?id=<?= $row['id'] ?>" class="btn btn-delete"
                       onclick="return confirm('Delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div class="no-data">No students found. <a href="pages/add.php">Add one now!</a></div>
    <?php endif; ?>
</div>
</body>
</html>
