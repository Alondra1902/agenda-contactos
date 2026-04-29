<?php
session_start();
require_once 'config/db.php';

// Validar ID
if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id  = (int)$_GET['id'];
$pdo = conectar();

// Cargar contacto para mostrar su nombre en la confirmación
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();

if (!$contacto) {
    header('Location: index.php');
    exit;
}

// ===== PROCESAR ELIMINACIÓN (POST) — Especificaciones 2 y 7 =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    try {
        // Eliminar registro con PDO y sentencias preparadas
        $stmt = $pdo->prepare("DELETE FROM contactos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        // Eliminar foto del servidor
        if (!empty($contacto['foto']) && file_exists('uploads/' . $contacto['foto'])) {
            unlink('uploads/' . $contacto['foto']);
        }

        header('Location: index.php?msg=eliminado');
        exit;

    } catch (PDOException $e) {
        error_log("Error al eliminar: " . $e->getMessage());
        $error = "No se pudo eliminar el contacto. Intenta de nuevo.";
    }
}

require_once 'includes/header.php';
require_once 'includes/menu.php';
?>

<div class="container">
    <div class="page-header">
        <h1>🗑️ Eliminar Contacto</h1>
    </div>

    <div class="confirmar-card">
        <div class="icono-alerta">⚠️</div>
        <h2>¿Eliminar este contacto?</h2>
        <p>
            Estás a punto de eliminar a
            <strong><?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?></strong>.
            <br>Esta acción <strong>no se puede deshacer</strong>.
        </p>

        <?php if (!empty($error)): ?>
            <div class="alerta alerta-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Confirmación usando POST (buena práctica de seguridad) -->
        <form method="POST" action="eliminar.php?id=<?php echo $id; ?>">
            <div class="form-actions" style="justify-content:center">
                <button type="submit" name="confirmar" value="1" class="btn btn-danger btn-lg">
                    🗑️ Sí, eliminar
                </button>
                <a href="ver.php?id=<?php echo $id; ?>" class="btn btn-secondary btn-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
