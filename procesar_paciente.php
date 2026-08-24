<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/PacienteDAO.php';

$dao = new PacienteDAO($pdo);

$accion = $_REQUEST['accion'] ?? '';

// ---------------------------------------------------------
//  Crear o actualizar paciente
// ---------------------------------------------------------
if ($accion === 'guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombreMascota = trim($_POST['nombre_mascota'] ?? '');

    if ($nombreMascota === '') {
        header('Location: index.php?error=nombre_requerido');
        exit;
    }

    $datos = [
        ':nombre_mascota'     => $nombreMascota,
        ':especie'            => trim($_POST['especie'] ?? ''),
        ':raza'               => trim($_POST['raza'] ?? ''),
        ':peso'               => $_POST['peso'] !== '' ? (float) $_POST['peso'] : 0,
        ':nombre_propietario' => trim($_POST['nombre_propietario'] ?? ''),
        ':dni_propietario'    => trim($_POST['dni_propietario'] ?? ''),
        ':observaciones'      => trim($_POST['observaciones'] ?? ''),
    ];

    $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;

    try {
        if ($id > 0) {
            $dao->actualizar($id, $datos);
            header('Location: index.php?exito=actualizado');
        } else {
            $dao->crear($datos);
            header('Location: index.php?exito=creado');
        }
    } catch (PDOException $e) {
        header('Location: index.php?error=guardar');
    }

    exit;
}

// ---------------------------------------------------------
//  Eliminar paciente
// ---------------------------------------------------------
if ($accion === 'eliminar') {
    $id = (int) ($_REQUEST['id'] ?? 0);

    if ($id > 0) {
        try {
            $dao->eliminar($id);
            header('Location: index.php?exito=eliminado');
        } catch (PDOException $e) {
            header('Location: index.php?error=eliminar');
        }
    } else {
        header('Location: index.php');
    }

    exit;
}

// Si no coincide ninguna acción válida, regresa al panel
header('Location: index.php');
exit;
