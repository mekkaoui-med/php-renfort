<?php 
    function formatPrix(int $centimes):int {
        $madprice = $centimes / 100;
        return $madprice;
    }
    $priceMad = formatPrix(8000);
    echo $priceMad;
?>
