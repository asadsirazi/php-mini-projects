<?php

//Number Classifier Project

$number = 5;


if ($number > 0) {
    $pn_result = "Positive";
} elseif ($number < 0) {
    $pn_result = "Negative";
} else {
    $pn_result = "Zero";
}


if ($number % 2 == 0) {
    $oe_result = "Even";
} else {
    $oe_result = "Odd";
}


echo "The number $number is $pn_result and $oe_result.";




?>