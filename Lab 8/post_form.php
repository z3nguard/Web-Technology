<!DOCTYPE html><html lang="en"><head>
<link rel="stylesheet" href="style.css"><meta charset="UTF-8"><title>POST Registration</title></head><body>
<h1>Student Registration (POST)</h1>
<form action="post_result.php" method="post">
<label>Student Name: <input type="text" name="student_name" required></label><br><br>
<label>Email: <input type="email" name="email" required></label><br><br>
<label>Password: <input type="password" name="password" required></label><br><br>
<label>Age: <input type="number" name="age" min="1" required></label><br><br>
<label>Department: <input type="text" name="department" required></label><br><br>
<label>CGPA: <input type="number" name="cgpa" min="0" max="4" step="0.01" required></label><br><br>
<button type="submit">Register</button>
</form>
<p><a href="index.php">Back</a></p>
</body></html>
