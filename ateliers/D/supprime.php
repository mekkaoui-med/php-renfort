<?php 
require_once __DIR__ . '/db.php';
$id = filter_var(
    $_POST['id'],
    FILTER_VALIDATE_INT,
    ['options' =>['min_range'=> 1]]

);
if(!$id){
    http_response_code(404);
    exit('id invalide');
}
$error=[];
try{
    $stm = db()->prepare(
        'SELECT COUNT(*) FROM locations WHERE velo_id = :id'
    );
    $stm->execute([
        ':id' =>$id
    ]);
    $number = $stm->fetch(PDO::FETCH_ASSOC);
    if($number > 0){
        $error[]='have already a reserfation';
        $message = $error[0];
        print_r($message) ;
        
        
    }
    $stm = db()->prepare(
        'DELETE FROM velos WHERE id =:id'
    );
    $stm->execute([

        ':id' => $id
    ]
    );
    header("Location: list.php");
    exit;

}catch(Throwable $error){
    error_log('client deletion check error :' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later');
}