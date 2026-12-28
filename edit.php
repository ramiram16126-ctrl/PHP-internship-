<?php
require_once __DIR__ . "/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Notice ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM notices WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$notice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$notice) {
    die("Notice not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];

    $sql = "UPDATE notices
            SET title = :title,
                description = :description,
                category_id = :category_id
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':category_id' => $category_id,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<h2>Edit Notice</h2>

<form method="POST">

    Title:
    <input type="text" name="title"
    value="<?php echo htmlspecialchars($notice['title']); ?>" required>
    <br><br>

    Description:
    <textarea name="description" required><?php
    echo htmlspecialchars($notice['description']);
    ?></textarea>
    <br><br>

    Category:
    <select name="category_id" required>
        <option value="1" <?php if ($notice['category_id'] == 1) echo 'selected'; ?>>Education</option>
        <option value="2" <?php if ($notice['category_id'] == 2) echo 'selected'; ?>>Events</option>
        <option value="3" <?php if ($notice['category_id'] == 3) echo 'selected'; ?>>General</option>
    </select>
    <br><br>

    <button type="submit">Update Notice</button>

</form>

<a href="index.php">Back to Home</a>