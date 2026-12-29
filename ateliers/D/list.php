<?php 
require_once __DIR__ . '/db.php';
try{
    $stm = db()->prepare(
        'SELECT id, modele, reference,prix_jour FROM velos'
    );
    $stm->execute();
    $velos = $stm->fetchAll(PDO::FETCH_ASSOC);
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
        <thead>
            <tr>
                <th>modele</th>
                <th>reference</th>
                <th>price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($velos as $velo):?>
                <tr>

                    <td><?= $velo['modele'] ?></td>
                    <td><?= $velo['reference'] ?></td>
                    <td><?= $velo['prix_jour'] ?></td>
                    <td>
                        <form action="supprime.php" method="POST">
                            <input type="hidden" name="id" value="<?= $velo['id'] ?>">
                            <button>delet</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach;?>

        </tbody>
    </table>
</body>
</html>