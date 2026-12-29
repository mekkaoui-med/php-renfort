<?php 
require_once __DIR__ . '/db.php';
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT,
    [
        'options' =>[
            'min_range'=> 1
        ]
    ]
);
if($id === false){
    http_response_code(400);
    exit('invalide id');
}
try{
    $stm = db()->prepare(
        'SELECT modele, reference,prix_jour FROM velos WHERE id = :id'
    );
    $stm->execute(
        [':id'=>$id]
    );
    $velo  = $stm->fetch(PDO::FETCH_ASSOC);
    if(!$velo){
        http_response_code(404);
        exit('velo not found');
    }


}catch(Throwable $error){
    error_log('clients listing error:' . $error->getMessage());
    http_response_code(500);
    exit('an internal errror occurred . pleas try again later.');
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $price = $_POST['prix_jour'];

    $velo['modele'] = $modele;
    $velo['reference'] = $reference;
    $velo['prix_jour'] = $price;

    try{
        $stm = db()->prepare(
            'UPDATE velos SET modele = :modele, reference = :reference, prix_jour = :price WHERE id = :id '
        );
       $stm->execute([
                ':modele' => $modele,
                ':reference' => $reference,
                ':price' => $price,
                ':id' => $id
            ]);
        header('Location: list.php');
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
    <title>edit-velo</title>
</head>
<body>
    <form method="POST" action="edit.php?id=<?= $id ?>">
        <label for="modele">model</label>
        <input type="text" id="modele" name="modele" value="<?= $velo['modele'] ?>">
        <label for="reference">reference</label>
        <input type="text" id="reference" name="reference" value="<?= $velo['reference'] ?>">
        <label for="prix_jour">price</label>
        <input type="text" id="prix_jour" name="prix_jour" value="<?= $velo['prix_jour'] ?>">
        <button type="submit">sumbit</button>
    </form>
</body>
</html>