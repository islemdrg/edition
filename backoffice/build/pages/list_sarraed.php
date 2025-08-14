<?php
include '../../../db.php';
$pdo = config::getConnexion();
$data = $pdo->query("SELECT * FROM sarraed")->fetchAll();
?>

<div class="flex flex-wrap -mx-3 mt-10">
  <div class="flex-none w-full max-w-full px-3">
    <div class="relative flex flex-col bg-white shadow-xl rounded-2xl">
      <div class="p-6 pb-0 mb-0 border-b border-b-transparent">
        <h6>Liste des éléments</h6>
      </div>
      <div class="flex-auto px-0 pt-0 pb-2">
        <div class="overflow-x-auto">
          <table class="items-center w-full text-slate-500 border-collapse">
            <thead>
              <tr>
                <th class="px-6 py-3">Image</th>
                <th class="px-6 py-3">Titre</th>
                <th class="px-6 py-3">Description</th>
                <th class="px-6 py-3">Prix</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($data as $row): ?>
              <tr>
                <td class="p-2"><img src="assets/<?= htmlspecialchars($row['image']) ?>" width="50"></td>
                <td class="p-2"><?= htmlspecialchars($row['title']) ?></td>
                <td class="p-2"><?= htmlspecialchars($row['description']) ?></td>
                <td class="p-2"><?= htmlspecialchars($row['price']) ?> TND</td>
                <td class="p-2"><?= htmlspecialchars($row['date']) ?></td>
                <td class="p-2">
                  <a href="update_sarraed.php?id=<?= $row['id'] ?>" class="text-blue-500 font-bold">Update</a>
                  |
                  <a href="delete_sarraed.php?id=<?= $row['id'] ?>" class="text-red-500 font-bold" onclick="return confirm('Confirmer la suppression ?')">Delete</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
