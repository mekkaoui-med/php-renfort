<?php 
function validerVelo( string $modele, string $reference, int $price){
    $errors = [];
    if(mb_strlen($modele) < 2 || mb_strlen($modele) > 40){
        $errors[] = 'le modele entre 2 et 40 caractaires';
    }
    if(!preg_match('/^VEL-\d{3}\z/', $reference)){
        $errors[] = 'le reference may be start with VEL-XXX';
    }
    if($price < 1000 || $price >50000){
        $errors[] = 'price between 1000 and 50000';
    }
    return $errors;
    
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $modele = trim($_POST['modele'] ?? '');
        $reference = trim($_POST['reference'] ?? '');
        $price = (int) $_POST['price'];
        $errors = validerVelo($modele, $reference, $price);
       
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
    <?php if(!empty($errors)): ?>
        <div>
            <h2>correct this </h2>
            <ul>
                <?php foreach($errors as $error):?>
                    <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach;?>
            </ul>
        </div>
        <?php endif; ?>
    <form action="velosB.php" method="POST">
        <label for="modele">modele</label>
        <input type="text" id="modele" name = "modele" value = "<?= htmlspecialchars($modele) ?>">
        <label for="reference" >reference</label>
        <input type="text" id="reference" name = "reference" value="<?= htmlspecialchars($reference) ?>">
        <label for="price">price</label>
        <input type="text" name="price" id="price" value="<?= htmlspecialchars($price) ?>">
        <button  type="submit">add</buttont>
    </form>
</body>
</html>