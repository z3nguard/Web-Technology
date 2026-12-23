<?php
$fileName = __DIR__ . "/students.txt";
$studentNames = "Ali\nSara\nAhmed\n";
$message = "";
if (isset($_POST["create_file"])) {
    $file = fopen($fileName, "w");
    if ($file) {
        fwrite($file, $studentNames);
        fclose($file);
        $message = "students.txt was created and student names were saved.";
    } else {
        $message = "Unable to create the file. Check folder permissions.";
    }
}
$content = "";
if (file_exists($fileName)) {
    $file = fopen($fileName, "r");
    if ($file) {
        $content = fread($file, filesize($fileName));
        fclose($file);
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>PHP File Handling</title></head><body>
<h1>File Handling - students.txt</h1>
<form method="post"><button type="submit" name="create_file">Create and Read File</button></form>
<p><?php echo htmlspecialchars($message); ?></p>
<?php if ($content !== ""): ?>
<h3>Names stored in the file:</h3>
<p><?php echo nl2br(htmlspecialchars($content)); ?></p>
<?php else: ?><p>Click the button to create the file and write the names.</p><?php endif; ?>
<a href="index.php">Back</a>
</body></html>
