<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Department | Home</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include_once 'config.php';
include 'header.php';
?>
<h2>Welcome to the Department of Computer Science</h2>
<p>Explore learning, innovation, and practical computing skills with our department.</p>
<p><strong>College:</strong> <?php echo htmlspecialchars($collegeName); ?></p>
<?php include 'footer.php'; ?>
</body>
</html>
