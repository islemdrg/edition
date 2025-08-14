<?php
include '../../../db.php';
$pdo = config::getConnexion();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM sarraed WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $date = $_POST['date'];

    // Image facultative
    if (!empty($_FILES['image']['name'])) {
        $imageName = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'assets/' . $imageName);
    } else {
        $imageName = $_POST['old_image'];
    }

    $stmt = $pdo->prepare("UPDATE sarraed SET title = ?, description = ?, image = ?, price = ?, date = ? WHERE id = ?");
    $stmt->execute([$title, $description, $imageName, $price, $date, $id]);

    header("Location: list_sarraed.php");
    exit();
}
?>

<form method="POST" enctype="multipart/form-data" class="p-6 bg-white rounded shadow">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="old_image" value="<?= $row['image'] ?>">
    <input type="text" name="title" value="<?= $row['title'] ?>" required class="mb-2 p-2 w-full border">
    <textarea name="description" required class="mb-2 p-2 w-full border"><?= $row['description'] ?></textarea>
    <input type="file" name="image" class="mb-2">
    <input type="number" name="price" value="<?= $row['price'] ?>" required class="mb-2 p-2 w-full border">
    <input type="date" name="date" value="<?= $row['date'] ?>" required class="mb-2 p-2 w-full border">
    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded">Modifier</button>
</form>
