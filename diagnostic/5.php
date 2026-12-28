<?php
    $host = 'localhost';
    $port = '5432';
    $dbname = 'velo_nador';
    $user = 'postgres';
    $password = 'med123';
    
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

    try{
        $pdo  = new PDO($dsn, $user,$password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        $stmt = $pdo->prepare(
            'SELECT modele,prix_jour FROM velos
            '
        );
        $stmt->execute();
        $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                <th>model</th>
                <th>price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($velos as $velo): ?>
                <tr>
                    <td><?= $velo['modele'] ?></td>
                    <td><?= (string)$velo['prix_jour'] ?></td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>