<?php

// Калькулятор для массива чисел (ПЛОХОЙ КОД ДЛЯ РЕВЬЮ)
// Автор: JuniorDev (студент не посещавший занятия по "Разработке кода")

// Функция вычисления статистики массива (более 10 ошибок!)
function calculateStats($numbers) {
    $sum = 0;
    $min = $numbers[0];
    $max = $numbers[0];
    $count = count($numbers);
    
    for ($i = 0; $i < $count; $i++) {
        $sum += $numbers[$i];
        
        if ($numbers[$i] < $min) {
            $min = $numbers[$i];
        }
        if ($numbers[$i] > $max) {
            $max = $numbers[$i];
        }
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

// Тестирование
$test1 = [1, 2, 3, 4, 5];
$result1 = calculateStats($test1);
echo "Sum: " . $result1['sum'] . "\n";

$test2 = [];  
$result2 = calculateStats($test2);

$test3 = [1, 2, 'abc', 4];
$result3 = calculateStats($test3);