<?php
$students = [
    "2026001" => ["name" => "Ali", "age" => 20, "department" => "Computer Science", "cgpa" => 3.70],
    "2026002" => ["name" => "Sara", "age" => 21, "department" => "Software Engineering", "cgpa" => 3.20],
    "2026003" => ["name" => "Ahmed", "age" => 22, "department" => "Computer Science", "cgpa" => 2.80]
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = trim($_POST["delete_id"]);
    if (isset($students[$deleteId])) {
        unset($students[$deleteId]);
        $message = "Student record deleted.";
    } else {
        $message = "Student ID not found.";
    }
}

function academicStatus($cgpa) {
    if ($cgpa >= 3.5) return "Excellent";
    if ($cgpa >= 3.0) return "Good";
    return "Average";
}
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>Student Records</title></head><body>
<h1>Student Result Management System</h1>
<?php if (!empty($message)) echo '<p>' . htmlspecialchars($message) . '</p>'; ?>
<table border="1" cellpadding="8">
<tr><th>Student ID</th><th>Name</th><th>Age</th><th>Department</th><th>CGPA</th><th>Status</th></tr>
<?php foreach ($students as $id => $student): ?>
<tr>
<td><?php echo htmlspecialchars($id); ?></td>
<td><?php echo htmlspecialchars($student["name"]); ?></td>
<td><?php echo htmlspecialchars((string)$student["age"]); ?></td>
<td><?php echo htmlspecialchars($student["department"]); ?></td>
<td><?php echo htmlspecialchars((string)$student["cgpa"]); ?></td>
<td><?php echo academicStatus($student["cgpa"]); ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Total students: <?php echo count($students); ?></p>
<h3>Delete a Student</h3>
<form method="post">
<label>Student ID: <input type="text" name="delete_id" required></label>
<button type="submit">Delete</button>
</form>
<p><em>Note: The array is recreated whenever the page reloads; deletion lasts for this request only.</em></p>
<p><a href="index.php">Back to tasks</a></p>
</body></html>
