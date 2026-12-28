<?php
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];
    $user_id = 1;

    $sql = "INSERT INTO notices
            (title, description, category_id, user_id)
            VALUES
            (:title, :description, :category_id, :user_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':category_id' => $category_id,
        ':user_id' => $user_id
    ]);

    echo "Notice created successfully!";
}
?>

<h2>Create Notice</h2>

<form method="POST">

    Title:
    <input type="text" name="title" required>
    <br><br>

    Description:
    <textarea name="description" required></textarea>
    <br><br>

    Category:
    <select name="category_id" required>
        <option value="">Select Category</option>
        <option value="1">Education</option>
        <option value="2">Events</option>
        <option value="3">General</option>
    </select>
    <br><br>

    <button type="submit">Create</button>

</form>

<a href="index.php">Back to Home</a>