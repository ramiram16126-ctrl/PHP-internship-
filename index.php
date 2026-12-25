<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student Registration Form</h2>

<form action="process.php" method="POST">

    <input type="text" name="name" placeholder="Full Name">

    <input type="email" name="email" placeholder="Email">

    <input type="text" name="phone" placeholder="Phone Number">

    <button type="submit">Register (POST)</button>

</form>

<hr>

<form action="process.php" method="GET">

    <input type="text" name="name" placeholder="Full Name">

    <input type="email" name="email" placeholder="Email">

    <input type="text" name="phone" placeholder="Phone Number">

    <button type="submit">Register (GET)</button>

</form>

</body>
</html>