<?php
if (!isset($_GET['text'])) {
    die('Параметр text отсутствует.');
}
$content = $_GET['text'];


header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="download.txt"');
echo $content;
exit();
?>