<?php
require __DIR__ . '/config.php';
session_destroy();
session_start();
$_SESSION['flash'] = 'Anda telah logout.';
redirect('index.php');