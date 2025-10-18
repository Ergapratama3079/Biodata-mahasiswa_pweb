<?php
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/MahasiswaController.php';

$action = $_GET['action'] ?? 'loginForm';
$controller = null;

if (in_array($action, ['loginForm','loginAction','logout'])) {
    $controller = new UserController();
} else {
    $controller = new MahasiswaController();
}

switch($action) {
    case 'loginForm': $controller->loginForm(); break;
    case 'loginAction': $controller->loginAction(); break;
    case 'logout': $controller->logout(); break;
    case 'formMahasiswa': $controller->createForm(); break;
    case 'storeMahasiswa': $controller->storeAction(); break;
    case 'showMahasiswa': $controller->showAction(); break;
    default: echo "404 Not Found"; break;
}
?>
