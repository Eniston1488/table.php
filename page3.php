<?php
session_start(); 

if (!isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count'] = 0;
}

$_SESSION['visit_count']++;


if ($_SESSION['visit_count'] >= 3) {
    header('Location: page4.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page 3</title>
</head>
<body>
    <h1>Вы открыли эту страницу <?php echo $_SESSION['visit_count']; ?> раз!</h1>
</body>
</html>