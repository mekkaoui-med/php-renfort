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
$result = validerVelo("VTT Test", "VEL-006", 8000);
echo count($result)
?>