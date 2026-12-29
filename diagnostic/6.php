<?php 
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = trim($_POST['model'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $price = (int) trim($_POST['price'] ?? '');
    try{
        $stm = $pdo->prepare(
            'INSERT INTO velos (modele, reference, prix_jour) VALUES (:modele, :reference, :prix_jour)'
        );
        $stm->execute([
            ':modele' => $nom,
            ':reference'=>$reference,
            ':prix_jour'=>$price,
        ]);
        header("Location: 5.php");
    exit;
    }catch(Throwable $error){

    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add product</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 22rem; margin: 3rem auto; padding: 0 1rem; }
        label { display: block; margin-top: 1rem; }
        input, button { width: 100%; box-sizing: border-box; padding: .6rem; margin-top: .3rem; font: inherit; }
        button { margin-top: 1.5rem; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Add product</h1>

   

    <form method="post">
        <label for="model">Model</label>
        <input id="model" name="model" maxlength="100" value="<?= $nom ?>" required>

        <label for="reference">Reference</label>
        <input id="reference" name="reference" maxlength="50" value="<?= $reference ?>" required>

        <label for="price">Price</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="<?= $price ?>" required>

        <button type="submit">Add product</button>
    </form>
</body>
</html>