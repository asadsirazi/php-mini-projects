<?php

// Temperature Converter

const FACTOR = 5/9;
const OFFSET = 32;

echo "Enter your temperature value: ";
$temperature_value = (float)readline();

echo "Choose conversion type (F: Celsius to Fahrenheit, C: Fahrenheit to Celsius): ";
$choice = readline(); 


switch ($choice) {
    case "F":
        
        $result = ($temperature_value * (1/FACTOR)) + OFFSET; 
        echo "$temperature_value °C = $result °F\n";
        break;

    case "C":
       
        $result = ($temperature_value - OFFSET) * FACTOR;
        echo "$temperature_value °F = $result °C\n";
        break;

    default:
        echo "Invalid choice! Please select F or C.\n";
        break;
}



?>