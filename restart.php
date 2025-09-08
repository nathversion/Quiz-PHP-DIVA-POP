<?php
// php/restart.php
session_start();
$_SESSION = [];
session_destroy();
header('Location: ../html/index.html');
exit;
