<?php
$host = 'localhost';
$port = 5959;

$cmd = "php -S $host:$port -t " . __DIR__;

echo "Starting PHP Development Server on http://$host:$port\n";
echo "Press Ctrl+C to stop the server\n\n";

system($cmd);
?>