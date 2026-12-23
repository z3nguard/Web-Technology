<?php
$message = "";
$uploadedImage = "";
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentName = trim($_POST["student_name"] ?? "");
    $studentId = trim($_POST["student_id"] ?? "");
    $department = trim($_POST["department"] ?? "");

    if ($studentName === "" || $studentId === "" || $department === "") {
        $message = "Please complete all student fields.";
    } elseif (!isset($_FILES["profile_image"]) || $_FILES["profile_image"]["error"] !== UPLOAD_ERR_OK) {
        $message = "Please select an image to upload.";
    } else {
        $file = $_FILES["profile_image"];
        $allowedExtensions = ["jpg", "jpeg", "png"];
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $maxSize = 2 * 1024 * 1024;
        $imageInfo = @getimagesize($file["tmp_name"]);

        if (!in_array($extension, $allowedExtensions, true) || !$imageInfo ||
            !in_array($imageInfo["mime"], ["image/jpeg", "image/png"], true)) {
            $message = "Invalid file. Only JPG, JPEG, and PNG images are allowed.";
        } elseif ($file["size"] > $maxSize) {
            $message = "Image size must not exceed 2 MB.";
        } else {
            $safeName = bin2hex(random_bytes(8)) . "." . $extension;
            $destination = $uploadDir . $safeName;
            if (move_uploaded_file($file["tmp_name"], $destination)) {
                $message = "Image uploaded successfully for " . $studentName . " (ID: " . $studentId . ", " . $department . ").";
                $uploadedImage = "uploads/" . $safeName;
                $message .= " File name: " . $file["name"] . "; size: " . $file["size"] . " bytes; type: " . $imageInfo["mime"] . ".";
            } else {
                $message = "Could not save the uploaded image.";
            }
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>Student Profile Image Upload</title></head><body>
<h1>Student Profile Image Upload</h1>
<form method="post" enctype="multipart/form-data">
<label>Student Name: <input type="text" name="student_name" required></label><br><br>
<label>Student ID: <input type="text" name="student_id" required></label><br><br>
<label>Department: <input type="text" name="department" required></label><br><br>
<label>Profile Image: <input type="file" name="profile_image" accept=".jpg,.jpeg,.png" required></label><br><br>
<button type="submit">Upload Image</button>
</form>
<p><?php echo htmlspecialchars($message); ?></p>
<?php if ($uploadedImage): ?><img src="<?php echo htmlspecialchars($uploadedImage); ?>" alt="Uploaded profile image" width="180"><?php endif; ?>
<p>Allowed formats: JPG, JPEG, PNG. Maximum size: 2 MB.</p>
<a href="index.php">Back</a>
</body></html>
