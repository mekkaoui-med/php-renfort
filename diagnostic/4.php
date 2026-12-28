<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $errors = [];
    $price = (int) $_POST['price'];
    if($price >=50000 || $price <1000){
        $errors[]= 'invalide range of price';
    }else{
        $errors[] = 'valid range';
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
    <form action="4.php" method = "POST" >
        <label for="price">price</label>
        <input type="text" id="price" name="price" value="<?= htmlspecialchars($price) ?>">
        <button>submit</button>
        <ul>
            <?php foreach($errors as $error): ?>
                <li><?=  $error ?></li>
            <?php endforeach;?>
        </ul>
    </form>
</body>
</html>