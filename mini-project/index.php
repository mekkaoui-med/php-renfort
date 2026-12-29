<?php 
    require_once __DIR__ . '/db.php';
    try{
        $stm = db()->prepare(
            'SELECT nom, prix_jour, stock FROM accessoires'
        );
        $stm->execute();
        $accessoires = $stm->fetchAll(PDO::FETCH_ASSOC);


    }catch(Throwable $error){
         error_log('clients listing error:' . $error->getMessage());
    http_response_code(500);
    exit('an internal errror occurred . pleas try again later.');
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
    <table>
    <tr>
        <th>Nom</th>
        <th>Prix par jour</th>
        <th>Stock</th>
    </tr>
    <?php foreach ($accessoires as $accessoire): ?>
        <tr>
            <td><?= htmlspecialchars($accessoire['nom']) ?></td>
            <td><?= htmlspecialchars((string) $accessoire['prix_jour'] / 100) ?></td>
            <td><?= (int) $accessoire['stock'] === 0 ? 'Stock critique' : htmlspecialchars((string) $accessoire['stock']) ?></td>
            <td>
                
            </td>
        </tr>
    <?php endforeach; ?>
    
</table>
<a href="ajoute.php">ajoute</a>
</body>
</html>