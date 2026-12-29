<?php
function db():PDO
{
    static $pdo = null;
    if($pdo != null){
        return $pdo;
    }
    try{

        $host = 'localhost';
        $port = '5432';
        $dbname = 'velo_nador';
        $user = 'postgres';
        $password = 'med123';
    
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
        $pdo = new PDO($dsn,$user,$password);
        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        return $pdo;
    }catch (Throwable $e) {

        error_log('Database error: ' . $e->getMessage());

        http_response_code(500);

        exit('An internal error occurred. Please try again later.');
    }
}
?>