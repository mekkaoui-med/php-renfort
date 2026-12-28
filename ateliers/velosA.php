<?php 
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $price = (int) $_POST['price'];
    echo htmlspecialchars($modele);
    echo htmlspecialchars($reference);
    echo htmlspecialchars($price);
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
    <form action="velos.php" method="POST">
        <label for="modele">modele</label>
        <input type="text" id="modele" name = "modele" value = "">
        <label for="reference" >reference</label>
        <input type="text" id="reference" name = "reference" value="">
        <label for="price">price</label>
        <input type="text" name="price" id="price" value="">
        <button  type="submit">add</buttont>
    </form>
</body>
</html>