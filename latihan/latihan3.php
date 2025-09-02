<?php

$total = 100000;
$disc = 0;

if ($total >= 5000000) {
    $disc =  0.2 * $total;
} elseif ($total >= 250000) {
    $disc = 0.1 * $total;
} else {
    $disc = 0;
}
 
echo "total". $total . "<br>";
echo "discount" .$disc ."<br>";
echo "total after discount: " . ($total - $disc) . "<br>";  