<?php
include 'includes/db.php';
include 'includes/header.php';
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$file = 'pages/' . $page . '.php';
if(file_exists($file)){
    include $file;
} else {
    echo "<h2>Página no encontrada</h2>";
}
include 'includes/footer.php';
?>
