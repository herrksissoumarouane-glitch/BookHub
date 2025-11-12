<?php
$file = "bibliotheque.txt";
if (!isset($_GET['index']) || !file_exists($file)) {
    die("Index invalide ou fichier manquant.");
}

$index = (int)$_GET['index'];
$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (!isset($lines[$index])) {
    die("Livre introuvable.");
}

$info = explode("^", $lines[$index]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = htmlspecialchars(trim($_POST["titre"]));
    $auteur = htmlspecialchars(trim($_POST["auteur"]));
    $langue = htmlspecialchars(trim($_POST["langue"]));
    $date_parution = $_POST["date_parution"];
    $editeur = htmlspecialchars(trim($_POST["editeur"]));
    $date_impression = $_POST["date_impression"];
    $nb_page = $_POST["nb_page"];

    $lines[$index] = "$titre^$auteur^$langue^$date_parution^$editeur^$date_impression^$nb_page\n";
    file_put_contents($file, implode("\n", $lines));

    header("Location: liste_livre.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Livre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center py-10">

    <h1 class="text-2xl font-bold mb-6">✏️ Modifier le Livre</h1>

    <form method="post" class="bg-white shadow-lg p-6 rounded w-[400px] flex flex-col gap-3">
        <input type="text" name="titre" value="<?= htmlspecialchars($info[0]) ?>" required class="border p-2 rounded">
        <input type="text" name="auteur" value="<?= htmlspecialchars($info[1]) ?>" required class="border p-2 rounded">
        <input type="text" name="langue" value="<?= htmlspecialchars($info[2]) ?>" required class="border p-2 rounded">
        <label class="text-gray-600">Date de parution :</label>
        <input type="date" name="date_parution" value="<?= $info[3] ?>" class="border p-2 rounded">
        <input type="text" name="editeur" value="<?= htmlspecialchars($info[4]) ?>" class="border p-2 rounded">
        <label class="text-gray-600">Date d'impression :</label>
        <input type="date" name="date_impression" value="<?= $info[5] ?>" class="border p-2 rounded">
        <input type="number" name="nb_page" value="<?= $info[6] ?>" class="border p-2 rounded">

        <button type="submit" class="bg-yellow-500 text-white py-2 rounded hover:bg-yellow-600 font-semibold">
            💾 Enregistrer
        </button>
    </form>

</body>
</html>
