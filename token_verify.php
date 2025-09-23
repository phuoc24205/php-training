<?php

header('Content-Type: application/json');

// read input
$input = file_get_contents('php://input');
if (!$input) {
    echo json_encode(['valid' => false]);
    exit;
}

$data = json_decode($input, true);
if (!$data || empty($data['token'])) {
    echo json_encode(['valid' => false]);
    exit;
}

$token = preg_replace('/[^a-f0-9]/', '', $data['token']);
if ($token === '') {
    echo json_encode(['valid' => false]);
    exit;
}


try {
    $redis = new Redis();
    $redis->connect('web-redis', 6379);
    $key = "auth:$token";
    $exists = $redis->exists($key);
    if ($exists) {
        echo json_encode(['valid' => true]);
        exit;
    }
} catch (Exception $e) {
}

echo json_encode(['valid' => false]);

?>