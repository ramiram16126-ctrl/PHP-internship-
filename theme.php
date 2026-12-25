<?php
// Save theme using Cookie

if (isset($_POST['theme'])) {

    $theme = $_POST['theme'];

    if ($theme == "light" || $theme == "dark") {
        setcookie("user_theme", $theme, time() + (86400 * 30), "/");
    }

    header("Location: theme.php");
    exit;
}

// Read saved theme
$theme = $_COOKIE['user_theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Settings</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo htmlspecialchars($theme); ?>">

<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<h2>Choose Your Theme</h2>

<form method="POST">
    <button type="submit" name="theme" value="light">
        Light Theme
    </button>

    <button type="submit" name="theme" value="dark">
        Dark Theme
    </button>
</form>

<p>Current Theme: <?php echo htmlspecialchars($theme); ?></p>

<?php include 'footer.php'; ?>

</body>
</html>