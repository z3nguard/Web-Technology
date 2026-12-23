<?php
$fields = ["student_name", "email", "password", "age", "department", "cgpa"];
$errors = [];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");
    if ($data[$field] === "") $errors[] = ucfirst(str_replace("_", " ", $field)) . " is required.";
}
if (!$errors && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
if (!$errors && (!is_numeric($data["cgpa"]) || $data["cgpa"] < 0 || $data["cgpa"] > 4)) $errors[] = "CGPA must be between 0 and 4.";
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>Registration Result</title></head><body>
<h1>Registration Result</h1>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
<p>Please submit the registration form first.</p>
<?php elseif ($errors): ?>
<h3>Please correct these errors:</h3><ul>
<?php foreach ($errors as $error): ?><li><?php echo htmlspecialchars($error); ?></li><?php endforeach; ?>
</ul>
<?php else: ?>
<p>Registration submitted successfully.</p>
<p>Name: <?php echo htmlspecialchars($data["student_name"]); ?></p>
<p>Email: <?php echo htmlspecialchars($data["email"]); ?></p>
<p>Password: [hidden for security]</p>
<p>Age: <?php echo htmlspecialchars($data["age"]); ?></p>
<p>Department: <?php echo htmlspecialchars($data["department"]); ?></p>
<p>CGPA: <?php echo htmlspecialchars($data["cgpa"]); ?></p>
<?php endif; ?>
<a href="post_form.php">Back to form</a>
</body></html>
