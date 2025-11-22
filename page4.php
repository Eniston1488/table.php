<?php
session_start(); 

$visits = isset($_SESSION['visit_count']) ? $_SESSION['visit_count'] : 'неизвестно';

unset($_SESSION['visit_count']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page 4</title>
</head>
<body>
    <h1>Количество открытий предыдущей страницы: <?php echo $visits; ?></h1>
</body>
</html>