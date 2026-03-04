<?php
class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $name;
    public $email;
    public $course;
    public $year_level;

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ - Get all students
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ - Get single student
    public function getOne() {
        $query = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE - Add new student
    public function create() {
        $query = "INSERT INTO {$this->table} (name, email, course, year_level)
                  VALUES (:name, :email, :course, :year_level)";
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name       = htmlspecialchars(strip_tags($this->name));
        $this->email      = htmlspecialchars(strip_tags($this->email));
        $this->course     = htmlspecialchars(strip_tags($this->course));
        $this->year_level = htmlspecialchars(strip_tags($this->year_level));

        $stmt->bindParam(":name",       $this->name);
        $stmt->bindParam(":email",      $this->email);
        $stmt->bindParam(":course",     $this->course);
        $stmt->bindParam(":year_level", $this->year_level);

        return $stmt->execute();
    }

    // UPDATE - Edit student
    public function update() {
        $query = "UPDATE {$this->table}
                  SET name = :name, email = :email, course = :course, year_level = :year_level
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->name       = htmlspecialchars(strip_tags($this->name));
        $this->email      = htmlspecialchars(strip_tags($this->email));
        $this->course     = htmlspecialchars(strip_tags($this->course));
        $this->year_level = htmlspecialchars(strip_tags($this->year_level));
        $this->id         = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name",       $this->name);
        $stmt->bindParam(":email",      $this->email);
        $stmt->bindParam(":course",     $this->course);
        $stmt->bindParam(":year_level", $this->year_level);
        $stmt->bindParam(":id",         $this->id);

        return $stmt->execute();
    }

    // DELETE - Remove student
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }
}
?>
