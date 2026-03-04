<?php
require_once "../config/database.php";
require_once "../classes/Student.php";

$database = new Database();
$db       = $database->connect();
$student  = new Student($db);

$student->id = $_GET['id'] ?? null;
if (!$student->id) {
    header("Location: ../index.php");
    exit;
}

$row   = $student->getOne();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student->name       = trim($_POST['name']);
    $student->email      = trim($_POST['email']);
    $student->course     = trim($_POST['course']);
    $student->year_level = trim($_POST['year_level']);

    if (empty($student->name) || empty($student->email) || empty($student->course) || empty($student->year_level)) {
        $error = "All fields are required.";
    } else {
        if ($student->update()) {
            header("Location: ../index.php?updated=1");
            exit;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

$name       = $_POST['name']       ?? $row['name'];
$email      = $_POST['email']      ?? $row['email'];
$course     = $_POST['course']     ?? $row['course'];
$year_level = $_POST['year_level'] ?? $row['year_level'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #2196F3; }
        .btn { display: inline-block; padding: 10px 20px; background: #2196F3; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-back { background: #9e9e9e; margin-left: 10px; }
        .error { color: red; background: #fdecea; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>✏️ Edit Student</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">

        <label>Course</label>
        <input type="text" name="course" value="<?= htmlspecialchars($course) ?>">

        <label>Year Level</label>
        <select name="year_level">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <option value="<?= $i ?>" <?= $year_level == $i ? 'selected' : '' ?>>
                    Year <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit" class="btn">Update Student</button>
        <a href="../index.php" class="btn btn-back">Back</a>
    </form>
</div>
</body>
</html>
