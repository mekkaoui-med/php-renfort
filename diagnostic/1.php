<?php 

$pricesArr = [8000,5000,15000, 3000,12000];
$totalPrice = 0;
$above700 = [];
foreach($pricesArr as $priceArr){
    if($priceArr > 7000){
        $above700[] = $priceArr;
    }
    $totalPrice += $priceArr;
}
echo $totalPrice ."\n";
print_r(count($above700)) ."\n";
?>