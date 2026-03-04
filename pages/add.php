<?php
require_once "../config/database.php";
require_once "../classes/Student.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db       = $database->connect();
    $student  = new Student($db);

    $student->name       = trim($_POST['name']);
    $student->email      = trim($_POST['email']);
    $student->course     = trim($_POST['course']);
    $student->year_level = trim($_POST['year_level']);

    if (empty($student->name) || empty($student->email) || empty($student->course) || empty($student->year_level)) {
        $error = "All fields are required.";
    } else {
        if ($student->create()) {
            header("Location: ../index.php?added=1");
            exit;
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #4CAF50; }
        .btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; text-decoration: none; }
        .btn-back { background: #9e9e9e; margin-left: 10px; }
        .error { color: red; background: #fdecea; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h2>➕ Add New Student</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="e.g. Juan Dela Cruz" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

        <label>Email</label>
        <input type="email" name="email" placeholder="e.g. juan@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label>Course</label>
        <input type="text" name="course" placeholder="e.g. BSIT" value="<?= htmlspecialchars($_POST['course'] ?? '') ?>">

        <label>Year Level</label>
        <select name="year_level">
            <option value="">-- Select Year --</option>
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <option value="<?= $i ?>" <?= (isset($_POST['year_level']) && $_POST['year_level'] == $i) ? 'selected' : '' ?>>
                    Year <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit" class="btn">Save Student</button>
        <a href="../index.php" class="btn btn-back">Back</a>
    </form>
</div>
</body>
</html>
