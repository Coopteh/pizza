<?php

function calculateStats($numbers) {

    if ($numbers == null) {
        throw new InvalidArgumentException("Array is null!");
    }
    if (!is_array($numbers)) {

        throw new InvalidArgumentException('Input must be an array');
    }    

    $count = count($numbers);
    if ($count === 0) {
        return [
            'sum' => 0,
            'min' => null,
            'max' => null,
            'avg' => null,
            'cnt' => 0
        ];
    }

    $sum = 0;
    $min = null;
    $max = null;
    
    foreach ($numbers as $value) {
        if (!is_numeric($value)) {

            throw new InvalidArgumentException("Non-numeric value found: " . var_export($value, true));
        }
        
        $num = (float) $value;
        $sum += $num;
        
        if ($min === null || $num < $min) $min = $num;
        if ($max === null || $num > $max) $max = $num;
    }
    
    $average = $sum / $count;  
    
    return [
        'sum' => $sum,
        'min' => $min,
        'max' => $max,
        'avg' => $average,
        'cnt' => $count
    ];
}

function printDick($array) {
    
    echo "Sum: " . $array['sum'] . "<br>";
    echo "Min: " . $array['min'] . "<br>";
    echo "Max: " . $array['max'] . "<br>";
    echo "Avg: " . $array['avg'] . "<br>";
    echo "Cnt: " . $array['cnt'] . "<br>";
}

echo "<br>";

$test1 = [1, 2, 3, 4, 5];
$result1 = calculateStats($test1);
printDick($result1);
echo "<br>";

$test2 = [];  
$result2 = calculateStats($test2);
printDick($result2);
echo "<br>";

$test3 = [1, 2, 'abc', 4];
$result3 = calculateStats($test3);
printDick($result3);