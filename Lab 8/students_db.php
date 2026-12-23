<?php
require_once "db_connection.php";
$message = "";

// Add student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_student"])) {
    $name = trim($_POST["student_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $cgpa = trim($_POST["cgpa"] ?? "");

    if ($name === "" || $email === "" || $department === "" || $cgpa === "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email.";
    } elseif (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 4) {
        $message = "CGPA must be between 0 and 4.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (student_name, email, department, cgpa) VALUES (?, ?, ?, ?)");
        $cgpaValue = (float)$cgpa;
        $stmt->bind_param("sssd", $name, $email, $department, $cgpaValue);
        $message = $stmt->execute() ? "Student added successfully." : "Insert failed: " . $stmt->error;
        $stmt->close();
    }
}

// Update CGPA
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_cgpa"])) {
    $id = (int)($_POST["student_id"] ?? 0);
    $cgpa = trim($_POST["new_cgpa"] ?? "");
    if ($id <= 0 || $cgpa === "" || !is_numeric($cgpa) || $cgpa < 0 || $cgpa > 4) {
        $message = "Enter a valid Student ID and CGPA (0 to 4).";
    } else {
        $value = (float)$cgpa;
        $stmt = $conn->prepare("UPDATE students SET cgpa = ? WHERE student_id = ?");
        $stmt->bind_param("di", $value, $id);
        $stmt->execute();
        $message = $stmt->affected_rows > 0 ? "CGPA updated successfully." : "No record updated. Check the ID or existing CGPA.";
        $stmt->close();
    }
}

// Delete student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_student"])) {
    $id = (int)($_POST["student_id"] ?? 0);
    if ($id <= 0) {
        $message = "Enter a valid Student ID.";
    } else {
        $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = $stmt->affected_rows > 0 ? "Student deleted successfully." : "Student ID not found.";
        $stmt->close();
    }
}

$result = $conn->query("SELECT student_id, student_name, email, department, cgpa FROM students ORDER BY student_id");
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>Student Management System</title></head><body>
<h1>Student Management System - MySQL</h1>
<p>Database connection successful. Database: university_db</p>
<p><?php echo htmlspecialchars($message); ?></p>

<h2>Add Student</h2>
<form method="post">
<input type="hidden" name="add_student" value="1">
<label>Name: <input type="text" name="student_name" required></label><br><br>
<label>Email: <input type="email" name="email" required></label><br><br>
<label>Department: <input type="text" name="department" required></label><br><br>
<label>CGPA: <input type="number" name="cgpa" min="0" max="4" step="0.01" required></label><br><br>
<button type="submit">Add Student</button>
</form>

<h2>All Students</h2>
<table border="1" cellpadding="8">
<tr><th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>CGPA</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo (int)$row["student_id"]; ?></td>
<td><?php echo htmlspecialchars($row["student_name"]); ?></td>
<td><?php echo htmlspecialchars($row["email"]); ?></td>
<td><?php echo htmlspecialchars($row["department"]); ?></td>
<td><?php echo htmlspecialchars($row["cgpa"]); ?></td>
</tr>
<?php endwhile; ?>
</table>

<h2>Update Student CGPA</h2>
<form method="post">
<label>Student ID: <input type="number" name="student_id" min="1" required></label>
<label>New CGPA: <input type="number" name="new_cgpa" min="0" max="4" step="0.01" required></label>
<button type="submit" name="update_cgpa">Update CGPA</button>
</form>

<h2>Delete Student</h2>
<form method="post">
<label>Student ID: <input type="number" name="student_id" min="1" required></label>
<button type="submit" name="delete_student" onclick="return confirm('Delete this student?')">Delete Student</button>
</form>
<p><a href="index.php">Back to tasks</a></p>
</body></html>
<?php $conn->close(); ?>
