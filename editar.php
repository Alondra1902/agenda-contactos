<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/menu.php';

// Validar ID
if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Cargar contacto actual
$pdo  = conectar();
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();

if (!$contacto) {
    header('Location: index.php');
    exit;
}

// Recuperar errores de validación si los hay
$errores = $_SESSION['form_errores'] ?? [];
$datos   = $_SESSION['form_datos']   ?? $contacto;
unset($_SESSION['form_errores'], $_SESSION['form_datos']);
?>

<div class="container">
    <div class="page-header">
        <h1>✏️ Editar Contacto</h1>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alerta alerta-error" style="max-width:650px;margin:0 auto 20px;">
            ⚠️ Por favor corrige los errores indicados.
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="actualizar.php" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?php echo (int)$contacto['id']; ?>">

            <div class="form-group">
                <label>Nombre <span class="requerido">*</span></label>
                <input
                    type="text"
                    name="nombre"
                    value="<?php echo htmlspecialchars($datos['nombre']); ?>"
                    required
                    maxlength="100"
                    class="<?php echo isset($errores['nombre']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['nombre'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['nombre']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Apellido <span class="requerido">*</span></label>
                <input
                    type="text"
                    name="apellido"
                    value="<?php echo htmlspecialchars($datos['apellido']); ?>"
                    required
                    maxlength="100"
                    class="<?php echo isset($errores['apellido']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['apellido'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['apellido']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Teléfono <span class="requerido">*</span></label>
                <input
                    type="tel"
                    name="telefono"
                    value="<?php echo htmlspecialchars($datos['telefono']); ?>"
                    required
                    maxlength="20"
                    pattern="[0-9+\-\s()]{7,20}"
                    class="<?php echo isset($errores['telefono']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['telefono'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['telefono']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Foto <small>(deja vacío para conservar la actual)</small></label>
                <?php if (!empty($contacto['foto']) && file_exists('uploads/' . $contacto['foto'])): ?>
                    <div style="margin-bottom:10px">
                        <img
                            src="uploads/<?php echo htmlspecialchars($contacto['foto']); ?>"
                            alt="Foto actual"
                            style="width:70px;height:70px;border-radius:50%;object-fit:cover;border:2px solid #667eea"
                        >
                        <small style="display:block;color:#888;margin-top:4px">Foto actual</small>
                    </div>
                <?php endif; ?>
                <input
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png,image/gif"
                    class="<?php echo isset($errores['foto']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['foto'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['foto']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Email <small>(opcional)</small></label>
                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($datos['email'] ?? ''); ?>"
                    maxlength="150"
                    class="<?php echo isset($errores['email']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['email'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['email']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Dirección <small>(opcional)</small></label>
                <input
                    type="text"
                    name="direccion"
                    value="<?php echo htmlspecialchars($datos['direccion'] ?? ''); ?>"
                    maxlength="250"
                >
            </div>

            <div class="form-group">
                <label>Notas <small>(opcional)</small></label>
                <textarea name="notas"><?php echo htmlspecialchars($datos['notas'] ?? ''); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-warning btn-lg">💾 Actualizar</button>
                <a href="ver.php?id=<?php echo $contacto['id']; ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
