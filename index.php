<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form action="insert.php" method="POST">

<label>Name</label><br>
<input type="text" name="name" required><br><br>

<label>Registration Number</label><br>
<input type="text" name="reg_no" required><br><br>

<label>Course</label><br>
<input type="text" name="course" required><br><br>

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Phone</label><br>
<input type="text" name="phone" required><br><br>

<input type="submit" value="Save Student">

</form>

</body>
</html>