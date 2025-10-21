<?php

// Simple log viewer
$type = isset($_GET['type']) ? $_GET['type'] : 'payments';
$logFile = __DIR__ . '/logs/' . $type . '.log';

header('Content-Type: text/plain');

if (file_exists($logFile)) {
    echo file_get_contents($logFile);
} else {
    echo "No {$type} logs found.";
}
