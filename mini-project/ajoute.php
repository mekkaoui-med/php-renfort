<?php 
require_once __DIR__ . '/db.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    try{
        $stm = db()->prepare(
            'INSERT INTO accessoires (nom,prix_jour, stock) VALUES (:nom, :prix_jour, :stock)'
        );
        $stm->execute([
            ':nom'=>$name,
            ':prix_jour'=>$price,
            ':stock'=>$stock,
        ]);
        header('Location: index.php');
        exit;

    }catch(Throwable $error){

    }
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
    <form action="ajoute.php" method="POST">
        <label for="name">name</label>
        <input type="text" id="name" name="name">
        <label for="price" >price</label>
        <input type="number" id="price" name="price" >
        <label for="stock">stock</label>
        <input type="number" id="stock" name="stock">
        <button>ajoute</button>
    </form>
</body>
</html>