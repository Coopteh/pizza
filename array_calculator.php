<?php

function calculateStats($numbers) {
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
    $min = $numbers[0];
    $max = $numbers[0];
    
    for ($i = 0; $i < $count; $i++) {
        if (!is_numeric($numbers[$i])) {
            continue;
        }
        
        $num = (float)$numbers[$i];
        $sum += $num;
        
        if ($num < $min) {
            $min = $num;
        }
        if ($num > $max) {
            $max = $num;
        }
    }

    $validCount = 0;
    foreach ($numbers as $value) {
        if (is_numeric($value)) {
            $validCount++;
        }
    }
    
    if ($validCount === 0) {
        return [
            'sum' => 0,
            'min' => null,
            'max' => null,
            'avg' => null,
            'cnt' => 0
        ];
    }
    
    $average = $sum / $validCount;  
    
    return [
        'sum' => $sum,
        'min' => $min,
        'max' => $max,
        'avg' => $average,
        'cnt' => $validCount
    ];
}


$test1 = [1, 2, 3, 4, 5];
$result1 = calculateStats($test1);
echo "Sum: " . $result1['sum'] . "\n";

$test2 = [];  
$result2 = calculateStats($test2);
var_dump($result2);

$test3 = [1, 2, 'abc', 4];
$result3 = calculateStats($test3);
var_dump($result3); 