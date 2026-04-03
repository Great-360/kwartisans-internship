<?php

$users = [
    ['id' => 1, 'name' => 'John Doe', 'email' => 'john.doe@example.com'],
    ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane.smith@example.com'],
    ['id' => 3, 'name' => 'Alice Johnson', 'email' => 'alice.johnson@example.com'],
    ['id'=> 4, 'name'=> 'Bob Brown', 'email' => 'bob.brown@example.com'],   
    ['id' => 5, 'name' => 'Charlie Davis', 'email' => 'charlie.davis@example.com'],
    ['id'=> 6, 'name'=> 'Diana Wilson', 'email' => 'diana.wilson@example.com'],
    ['id' => 7, 'name' => 'Eve Miller', 'email' => 'eve.miller@example.com'],
    ['id' => 8, 'name' => 'Frank Harris', 'email' => 'frank.harris@example.com']
];

$filename = 'users-' . date('Ymd-His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

if (!$output) {
    http_response_code(500);
    echo 'Error: Unable to open output stream.';
    exit;
}

foreach ($users as $user) {
    fputcsv($output, [
        $user['id'] ?? '',
        $user['name'] ?? '',
        $user['email'] ?? ''
    ]);
}
fclose($output);
exit;