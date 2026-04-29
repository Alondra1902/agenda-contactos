<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// ===== VALIDACIÓN EN SERVIDOR =====
$errores = [];
$datos   = [];

$nombre = trim($_POST['nombre'] ?? '');
if (empty($nombre)) {
    $errores['nombre'] = 'El nombre es obligatorio.';
} else {
    $datos['nombre'] = $nombre;
}

$apellido = trim($_POST['apellido'] ?? '');
if (empty($apellido)) {
    $errores['apellido'] = 'El apellido es obligatorio.';
} else {
    $datos['apellido'] = $apellido;
}

$telefono = trim($_POST['telefono'] ?? '');
if (empty($telefono)) {
    $errores['telefono'] = 'El teléfono es obligatorio.';
} elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {
    $errores['telefono'] = 'Formato de teléfono no válido.';
} else {
    $datos['telefono'] = $telefono;
}

$email = trim($_POST['email'] ?? '');
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores['email'] = 'El formato del email no es válido.';
} else {
    $datos['email'] = $email ?: null;
}

$datos['direccion'] = trim($_POST['direccion'] ?? '') ?: null;
$datos['notas']     = trim($_POST['notas'] ?? '') ?: null;

// Cargar contacto actual para foto
$pdo  = conectar();
$stmt = $pdo->prepare("SELECT foto FROM contactos WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$actual = $stmt->fetch();

if (!$actual) {
    header('Location: index.php');
    exit;
}

// Foto nueva (opcional en edición)
$nombre_foto_nueva = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $tipo_real = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    finfo_close($finfo);

    if (!in_array($tipo_real, $tipos_permitidos)) {
        $errores['foto'] = 'Solo se permiten imágenes JPG, PNG o GIF.';
    } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $errores['foto'] = 'La imagen no puede superar 2MB.';
    } else {
        $extension       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombre_foto_nueva = uniqid('foto_', true) . '.' . strtolower($extension);
    }
}

if (!empty($errores)) {
    $_SESSION['form_errores'] = $errores;
    $_SESSION['form_datos']   = array_merge($datos, ['foto' => $actual['foto']]);
    header("Location: editar.php?id=$id");
    exit;
}

// Subir foto nueva si existe
$foto_final = $actual['foto'];
if ($nombre_foto_nueva) {
    if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nombre_foto_nueva)) {
        // Eliminar foto anterior
        if (!empty($actual['foto']) && file_exists('uploads/' . $actual['foto'])) {
            unlink('uploads/' . $actual['foto']);
        }
        $foto_final = $nombre_foto_nueva;
    }
}

// ===== UPDATE CON PDO Y SENTENCIAS PREPARADAS (Especificaciones 2 y 6) =====
try {
    $sql = "UPDATE contactos
            SET nombre    = :nombre,
                apellido  = :apellido,
                telefono  = :telefono,
                foto      = :foto,
                email     = :email,
                direccion = :direccion,
                notas     = :notas
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'    => $datos['nombre'],
        ':apellido'  => $datos['apellido'],
        ':telefono'  => $datos['telefono'],
        ':foto'      => $foto_final,
        ':email'     => $datos['email'],
        ':direccion' => $datos['direccion'],
        ':notas'     => $datos['notas'],
        ':id'        => $id,
    ]);

    header('Location: index.php?msg=editado');
    exit;

} catch (PDOException $e) {
    error_log("Error al actualizar contacto: " . $e->getMessage());
    $_SESSION['form_errores'] = ['general' => 'Error al actualizar. Intenta de nuevo.'];
    header("Location: editar.php?id=$id");
    exit;
}
?>
