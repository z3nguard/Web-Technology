<?php
$studentId = trim($_GET["student_id"] ?? "");
$department = trim($_GET["department"] ?? "");
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>GET Result</title></head><body>
<h1>Submitted Search Information</h1>
<?php if ($studentId === "" || $department === ""): ?>
<p>Please provide both Student ID and Department.</p>
<?php else: ?>
<p>Student ID: <?php echo htmlspecialchars($studentId); ?></p>
<p>Department: <?php echo htmlspecialchars($department); ?></p>
<?php endif; ?>
<a href="get_form.php">Back</a>
</body></html>
