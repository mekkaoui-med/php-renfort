<?php 
require_once __DIR__ . '/db.php';
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $model = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $price = (int) $_POST['price'];

    $stm  = db()->prepare(
        'SELECT COUNT(*) FROM velos WHERE reference = :reference'
    );
    $stm->execute([
        ':reference' => $reference
    ]);
    $count = $stm->fetchColumn();

if ($count > 0) {
    $errors[] = "You cannot add a duplicate reference.";
}

    $stm = db()->prepare(
        'INSERT INTO velos (modele, reference, prix_jour) VALUES (:modele, :reference, :prix_jour)'
    );
    $stm->execute([
        ':modele' => $model,
        ':reference' => $reference,
        ':prix_jour' => $price,
    ]);
    header('Location: list.php');
    exit;
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="ajout.php" method="POST">
        <label for="modele">modele</label>
        <input type="text" id="modele" name = "modele" value = "">
        <label for="reference" >reference</label>
        <input type="text" id="reference" name = "reference" value="">
        <label for="price">price</label>
        <input type="text" name="price" id="price" value="">
<button type="submit">Add</button>    </form>
</body>
</html>