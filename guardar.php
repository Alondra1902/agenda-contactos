<?php
session_start();
require_once 'config/db.php';

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ===== VALIDACIÓN EN SERVIDOR (Especificación 8) =====
$errores = [];
$datos   = [];

// Nombre
$nombre = trim($_POST['nombre'] ?? '');
if (empty($nombre)) {
    $errores['nombre'] = 'El nombre es obligatorio.';
} elseif (strlen($nombre) > 100) {
    $errores['nombre'] = 'El nombre no puede tener más de 100 caracteres.';
} else {
    $datos['nombre'] = $nombre;
}

// Apellido
$apellido = trim($_POST['apellido'] ?? '');
if (empty($apellido)) {
    $errores['apellido'] = 'El apellido es obligatorio.';
} else {
    $datos['apellido'] = $apellido;
}

// Teléfono (Especificación 8: validar que no esté vacío)
$telefono = trim($_POST['telefono'] ?? '');
if (empty($telefono)) {
    $errores['telefono'] = 'El teléfono es obligatorio.';
} elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {
    $errores['telefono'] = 'Formato de teléfono no válido (7-20 dígitos).';
} else {
    $datos['telefono'] = $telefono;
}

// Email (Especificación 8: validar formato)
$email = trim($_POST['email'] ?? '');
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores['email'] = 'El formato del email no es válido.';
} else {
    $datos['email'] = $email ?: null;
}

// Foto (obligatoria)
$nombre_foto = null;
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
    $errores['foto'] = 'La foto es obligatoria.';
} elseif ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    $errores['foto'] = 'Error al subir la foto. Intenta de nuevo.';
} else {
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipo_real = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    finfo_close($finfo);

    if (!in_array($tipo_real, $tipos_permitidos)) {
        $errores['foto'] = 'Solo se permiten imágenes JPG, PNG o GIF.';
    } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $errores['foto'] = 'La imagen no puede superar 2MB.';
    } else {
        $extension   = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombre_foto = uniqid('foto_', true) . '.' . strtolower($extension);
    }
}

$datos['direccion'] = trim($_POST['direccion'] ?? '') ?: null;
$datos['notas']     = trim($_POST['notas'] ?? '') ?: null;

// Si hay errores, regresar al formulario
if (!empty($errores)) {
    $_SESSION['form_errores'] = $errores;
    $_SESSION['form_datos']   = $datos;
    header('Location: crear.php');
    exit;
}

// ===== SUBIR FOTO =====
$ruta_foto = 'uploads/' . $nombre_foto;
if (!move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_foto)) {
    $_SESSION['form_errores'] = ['foto' => 'No se pudo guardar la foto.'];
    $_SESSION['form_datos']   = $datos;
    header('Location: crear.php');
    exit;
}

// ===== INSERT CON PDO Y SENTENCIAS PREPARADAS (Especificaciones 1, 2, 3) =====
try {
    $pdo = conectar();
    $sql = "INSERT INTO contactos (nombre, apellido, telefono, foto, email, direccion, notas)
            VALUES (:nombre, :apellido, :telefono, :foto, :email, :direccion, :notas)";

    $stmt = $pdo->prepare($sql);   // Especificación 2: prepare
    $stmt->execute([               // Especificación 2: execute
        ':nombre'    => $datos['nombre'],
        ':apellido'  => $datos['apellido'],
        ':telefono'  => $datos['telefono'],
        ':foto'      => $nombre_foto,
        ':email'     => $datos['email'],
        ':direccion' => $datos['direccion'],
        ':notas'     => $datos['notas'],
    ]);

    header('Location: index.php?msg=creado');
    exit;

} catch (PDOException $e) {
    error_log("Error al insertar contacto: " . $e->getMessage());
    // No mostrar error SQL al usuario (buena práctica de seguridad)
    if (!empty($nombre_foto) && file_exists($ruta_foto)) {
        unlink($ruta_foto);
    }
    $_SESSION['form_errores'] = ['general' => 'Error al guardar. Intenta de nuevo.'];
    $_SESSION['form_datos']   = $datos;
    header('Location: crear.php');
    exit;
}
?>
