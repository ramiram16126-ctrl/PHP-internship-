<?php
require_once __DIR__ . "/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Notice ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT notices.*, 
               categories.category_name,
               users.name AS user_name
        FROM notices
        LEFT JOIN categories 
        ON notices.category_id = categories.id
        LEFT JOIN users 
        ON notices.user_id = users.id
        WHERE notices.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$notice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$notice) {
    die("Notice not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Notice</title>
</head>
<body>

<h2>Notice Details</h2>

<h3><?php echo htmlspecialchars($notice['title']); ?></h3>

<p>
<strong>Description:</strong>
<?php echo htmlspecialchars($notice['description']); ?>
</p>

<p>
<strong>Category:</strong>
<?php echo htmlspecialchars($notice['category_name'] ?? 'N/A'); ?>
</p>

<p>
<strong>Posted By:</strong>
<?php echo htmlspecialchars($notice['user_name'] ?? 'N/A'); ?>
</p>

<a href="index.php">Back to Home</a>

</body>
</html>