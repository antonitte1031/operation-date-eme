<?php
$host = 'sql304.infinityfree.com';
$db   = 'if0_43753803_db_crush';
$user = 'if0_43753803';
$pass = '4cbZ4skB5J1XhGY';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed.');
}