<?php
function calculateStats(array $numbers): array
{
    if (empty($numbers)) {
        throw new InvalidArgumentException('Array must not be empty.');
    }

    foreach ($numbers as $value) {
        if (!is_numeric($value)) {
            throw new InvalidArgumentException('All elements must be numeric.');
        }
    }

    $sum = array_sum($numbers);
    $min = min($numbers);
    $max = max($numbers);
    $count = count($numbers);
    $average = $sum / $count;

    return [
        'sum' => $sum,
        'min' => $min,
        'max' => $max,
        'average' => $average,
        'count' => $count
    ];
}
// Тест 1: нормальный случай
try {
    $result = calculateStats([1, 2, 3, 4, 5]);
    assert($result['sum'] === 15);
    assert($result['average'] === 3.0);
    echo "Test 1 passed.\n";
} catch (Exception $e) {
    echo "Test 1 failed: " . $e->getMessage() . "\n";
}

// Тест 2: пустой массив
try {
    calculateStats([]);
    echo "Test 2 failed: should throw exception.\n";
} catch (InvalidArgumentException $e) {
    echo "Test 2 passed: caught expected exception.\n";
}

// Тест 3: некорректные данные
try {
    calculateStats([1, 2, 'abc', 4]);
    echo "Test 3 failed: should throw exception.\n";
} catch (InvalidArgumentException $e) {
    echo "Test 3 passed: caught expected exception.\n";
}