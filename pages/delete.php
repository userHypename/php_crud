<?php
require_once "../config/database.php";
require_once "../classes/Student.php";

$database = new Database();
$db       = $database->connect();
$student  = new Student($db);

$student->id = $_GET['id'] ?? null;

if ($student->id && $student->delete()) {
    header("Location: ../index.php?deleted=1");
} else {
    header("Location: ../index.php");
}
exit;
?>
