<?php
session_start();

// Store username in session
$_SESSION['username'] = "Rami";
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Internship</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<h2>Welcome to PHP Internship</h2>

<p>Hello, <?php echo $_SESSION['username']; ?>!</p>

<a href="profile.php">Go to Profile</a>

<?php include 'footer.php'; ?>

</body>
</html>