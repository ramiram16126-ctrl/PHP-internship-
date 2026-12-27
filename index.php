<?php

require_once "db.php";
try {

    $sql = "SELECT * FROM notices ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Error fetching notices: " . $e->getMessage());

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Notice Board</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Notice Board</h1>

    <?php if (!empty($notices)): ?>

        <?php foreach ($notices as $notice): ?>

            <div clss="no">
                <h3>
                    <?= htmlspecialchars($notice['title'] ?? 'Notice') ?>
                </h3>

                <p>
                    <?= htmlspecialchars($notice['description'] ?? '') ?>
                </p>
            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No notices available.</p>

    <?php endif; ?>

</body>
</html>