<?php 
require_once __DIR__ . '/db.php';
try{
    $stm = db()->prepare(
        'SELECT * FROM velos'
    );
    $stm->execute();
    $velos = $stm->fetchAll(PDO::FETCH_ASSOC);
    // $=var_dump($velos);
    echo count($velos);
}catch(Throwable $error){
    error_log('Vehicles listing error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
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
   
</body>
</html>