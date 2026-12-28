
<?php
require_once __DIR__."/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $sql = "UPDATE notices
            SET title = :title,
                description = :description
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':id' => $id
    ]);

    echo "Notice updated successfully!";

    echo '<br><a href="view.php">View Notices</a>';
}
?>