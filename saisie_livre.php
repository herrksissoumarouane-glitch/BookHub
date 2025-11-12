<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Saisie Livre</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center min-h-screen py-10">

  <div class="flex gap-4 mb-6">
    <a href="liste_livre.php" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">📚 Liste des livres</a> 
  </div>

  <fieldset class="bg-white shadow-lg p-6 rounded-lg w-[400px]">
    <legend class="text-2xl font-semibold text-gray-700 mb-4">Saisie Livre</legend>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $titre = htmlspecialchars(trim($_POST["titre"]));
        $auteur = htmlspecialchars(trim($_POST["auteur"]));
        $langue = htmlspecialchars(trim($_POST["langue"]));
        $date_parution = $_POST["date_parution"];
        $editeur = htmlspecialchars(trim($_POST["editeur"]));
        $date_impression = $_POST["date_impression"];
        $nb_page = $_POST["nb_page"];

        if ($titre && $auteur && $langue && $date_parution && $editeur && $date_impression && $nb_page) {
            $ligne = "$titre^$auteur^$langue^$date_parution^$editeur^$date_impression^$nb_page\n";
            file_put_contents("bibliotheque.txt", $ligne, FILE_APPEND);
            echo "<p class='text-green-600 font-semibold'>✅ Livre ajouté avec succès !</p>";
        } else {
            echo "<p class='text-red-600 font-semibold'>⚠️ Veuillez remplir tous les champs.</p>";
        }
    }
    ?>

    <form method="post" class="flex flex-col gap-3 mt-4">
      <input type="text" name="titre" placeholder="Titre" class="border p-2 rounded">
      <input type="text" name="auteur" placeholder="Auteur" class="border p-2 rounded">
      <input type="text" name="langue" placeholder="Langue" class="border p-2 rounded">
      <label class="text-gray-600">Date de parution :</label>
      <input type="date" name="date_parution" class="border p-2 rounded">
      <input type="text" name="editeur" placeholder="Éditeur" class="border p-2 rounded">
      <label class="text-gray-600">Date d'impression :</label>
      <input type="date" name="date_impression" class="border p-2 rounded">
      <input type="number" name="nb_page" placeholder="Nombre de pages" class="border p-2 rounded">

      <button type="submit" class="bg-green-500 text-white py-2 rounded hover:bg-green-600 font-semibold">Valider</button>
    </form>
  </fieldset>

</body>
</html>
