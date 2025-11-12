<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Livres</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
  <nav class="bg-white shadow mb-6">
    <div class="max-w-4xl mx-auto px-4 py-3 flex justify-between">
      <div class="space-x-4">
        <a href="liste_livre.php" class="text-blue-600 font-medium hover:underline">📚 Liste des livres</a>
        <a href="saisie_livre.php" class="text-blue-600 font-medium hover:underline">✏️ Saisie</a>
      </div>
      <span class="text-sm text-gray-500">Gestion de bibliothèque</span>
    </div>
  </nav>

  <main class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-700 text-center">📖 Liste des Livres</h1>
<div class="flex gap-2 mb-4">
    <a href="export.php?type=csv" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
        Export CSV
    </a>
    <a href="export.php?type=json" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
        Export JSON
    </a>
</div>

    <?php
    
    $file = "bibliotheque.txt";
    if (file_exists($file)) {
      $tab = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

      if (count($tab) > 0) {
        echo "<div class='overflow-x-auto'>";
        echo "<table class='min-w-full border border-gray-300 rounded-lg'>";
        echo "<thead class='bg-gray-200 text-gray-700'>
              <tr>
                <th class='px-4 py-2 text-left'>Titre</th>
                <th class='px-4 py-2 text-left'>Auteur</th>
                <th class='px-4 py-2 text-left'>Langue</th>
                <th class='px-4 py-2 text-left'>Date Parution</th>
                <th class='px-4 py-2 text-left'>Éditeur</th>
                <th class='px-4 py-2 text-left'>Date Impression</th>
                <th class='px-4 py-2 text-left'>Pages</th>
                <th class='px-4 py-2 text-center'>Action</th>
              </tr>
            </thead><tbody>";

        foreach ($tab as $i => $l) {
          $info = explode("^", $l);
          echo "<tr class='border-t hover:bg-gray-50'>";
          foreach ($info as $v) {
            echo "<td class='px-4 py-2'>" . htmlspecialchars($v) . "</td>";
          }
          echo "<td class='px-4 py-2 text-center'>
                  <button onclick='deleteLivre($i)' class='bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700'>
                    🗑️ Delete
                  </button>
                </td>";
          echo "</tr>";
        }

        echo "</tbody></table></div>";
      } else {
        echo "<p class='text-center text-gray-600'>Aucun livre enregistré.</p>";
      }
    } else {
      echo "<p class='text-center text-gray-600'>Aucun fichier trouvé.</p>";
    }
    ?>
    <div id="msg" class="mt-6 text-center font-medium hidden"></div>
  </main>

  <script>
    async function deleteLivre(index) {
      if (!confirm("🗑️ Voulez-vous vraiment supprimer ce livre ?")) return;

      const res = await fetch("delete_livre.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ index })
      });
      const result = await res.json();

      const msg = document.getElementById("msg");
      msg.classList.remove("hidden");
      if (result.ok) {
        msg.textContent = "✔️ Livre supprimé avec succès !";
        msg.className = "mt-6 text-center font-medium text-green-600";
        setTimeout(() => location.reload(), 800);
      } else {
        msg.textContent = "❌ Erreur lors de la suppression !";
        msg.className = "mt-6 text-center font-medium text-red-600";
      }
    }
  </script>
</body>
</html>
