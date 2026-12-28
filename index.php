<?php
require_once __DIR__ . "/db.php";

$sql = "SELECT notices.*, 
               categories.category_name,
               users.name AS user_name
        FROM notices
        LEFT JOIN categories 
        ON notices.category_id = categories.id
        LEFT JOIN users 
        ON notices.user_id = users.id
        ORDER BY notices.id DESC";

$stmt = $pdo->query($sql);
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notice Board</title>
</head>
<body>

<h2>Notice Board</h2>

<a href="create.php">Create New Notice</a>

<hr>

<?php foreach ($notices as $notice): ?>

    <h3><?php echo htmlspecialchars($notice['title']); ?></h3>

    <p><?php echo htmlspecialchars($notice['description']); ?></p>

    <p>
        Category:
        <?php echo htmlspecialchars($notice['category_name'] ?? 'N/A'); ?>
    </p>

    <p>
        Posted By:
        <?php echo htmlspecialchars($notice['user_name'] ?? 'N/A'); ?>
    </p>

    <a href="view.php?id=<?php echo $notice['id']; ?>">View</a> |
    <a href="edit.php?id=<?php echo $notice['id']; ?>">Edit</a> |
    <a href="delete.php?id=<?php echo $notice['id']; ?>">Delete</a>

    <hr>

<?php endforeach; ?>

</body>
</html>