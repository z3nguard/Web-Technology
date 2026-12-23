<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Department | About</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php
require_once 'config.php';
require 'header.php';
?>
<h2>About Our Department</h2>
<p>Our department helps students build a strong foundation in programming,
software engineering, databases, networking, and emerging technologies.</p>
<p><strong>College:</strong> <?php echo htmlspecialchars($collegeName); ?></p>
<?php require 'footer.php'; ?>
</body>
</html>
