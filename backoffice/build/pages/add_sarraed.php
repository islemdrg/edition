<?php
include '../../../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $date = $_POST['date'];

    // Gestion de l'image
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $uploadDir = 'assets/';
    move_uploaded_file($imageTmp, $uploadDir . $imageName);

    $pdo = config::getConnexion();
    $sql = "INSERT INTO sarraed (title, description, image, price, date) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $description, $imageName, $price, $date]);

    header("Location: list_sarraed.php?success=1");
    exit();
}
?>

<form action="add_sarraed.php" method="POST" enctype="multipart/form-data" class="p-6 bg-white rounded shadow">
    <input type="text" name="title" placeholder="Title" required class="mb-2 p-2 w-full border" />
    <textarea name="description" placeholder="Description" required class="mb-2 p-2 w-full border"></textarea>
    <input type="file" name="image" required class="mb-2" />
    <input type="number" name="price" placeholder="Price" required class="mb-2 p-2 w-full border" />
    <input type="date" name="date" required class="mb-4 p-2 w-full border" />
    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">Ajouter</button>
</form>
