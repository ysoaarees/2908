<?php
include_once 'config.php';
include_once 'controller/ControlePessoa.php';

$controller = new ControlePessoa($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->cadastrar();
} else {
    $controller->listar();
}
?>
