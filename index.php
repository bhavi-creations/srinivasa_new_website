<?php
$host = strtolower(preg_replace('/:\\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));

if (preg_match('/^blogs?\\./', $host)) {
    require __DIR__ . '/blogs_srinivasa_multispeciality_dental_hospital.php';
    exit;
}

require __DIR__ . '/Home.php';
