<?php
// Дозволяємо запити (CORS), якщо це необхідно
header("Content-Type: application/json");

if (isset($_POST['number'])) {
    $number = floatval($_POST['number']);
    $square = $number * $number;

    echo json_encode([
        "success" => true,
        "result" => "Квадрат числа $number дорівнює $square"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Число не отримано"
    ]);
}
?>