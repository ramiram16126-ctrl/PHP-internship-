<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<h2>User Profile</h2>

<?php
if (isset($_SESSION['username'])) {
    echo "Welcome " . htmlspecialchars($_SESSION['username']);
} else {
    echo "Session not found. Please visit Home page.";
}
?>

<?php include 'footer.php'; ?>

</body>
</html>