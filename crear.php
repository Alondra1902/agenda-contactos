<?php
require_once 'includes/header.php';
require_once 'includes/menu.php';

// Recuperar datos previos si hubo error de validación
$datos = $_SESSION['form_datos'] ?? [];
$errores = $_SESSION['form_errores'] ?? [];
unset($_SESSION['form_datos'], $_SESSION['form_errores']);

session_start();
$datos   = $_SESSION['form_datos']   ?? [];
$errores = $_SESSION['form_errores'] ?? [];
unset($_SESSION['form_datos'], $_SESSION['form_errores']);
?>

<div class="container">
    <div class="page-header">
        <h1>➕ Nuevo Contacto</h1>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alerta alerta-error" style="max-width:650px;margin:0 auto 20px;">
            ⚠️ Por favor corrige los errores indicados.
        </div>
    <?php endif; ?>

    <div class="card">
        <!-- Validación HTML5 (Especificación 8) -->
        <form method="POST" action="guardar.php" enctype="multipart/form-data" novalidate>

            <div class="form-group">
                <label>Nombre <span class="requerido">*</span></label>
                <input
                    type="text"
                    name="nombre"
                    value="<?php echo htmlspecialchars($datos['nombre'] ?? ''); ?>"
                    required
                    maxlength="100"
                    placeholder="Ej: Juan"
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
                    value="<?php echo htmlspecialchars($datos['apellido'] ?? ''); ?>"
                    required
                    maxlength="100"
                    placeholder="Ej: García"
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
                    value="<?php echo htmlspecialchars($datos['telefono'] ?? ''); ?>"
                    required
                    maxlength="20"
                    placeholder="Ej: 9611234567"
                    pattern="[0-9+\-\s()]{7,20}"
                    class="<?php echo isset($errores['telefono']) ? 'input-error' : ''; ?>"
                >
                <?php if (isset($errores['telefono'])): ?>
                    <span class="error-field"><?php echo htmlspecialchars($errores['telefono']); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Foto <span class="requerido">*</span> <small>(JPG, PNG, GIF — máx. 2MB)</small></label>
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
                    placeholder="Ej: juan@correo.com"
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
                    placeholder="Ej: Av. Principal #123"
                >
            </div>

            <div class="form-group">
                <label>Notas <small>(opcional)</small></label>
                <textarea name="notas" placeholder="Notas adicionales..."><?php echo htmlspecialchars($datos['notas'] ?? ''); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success btn-lg">💾 Guardar Contacto</button>
                <a href="index.php" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>

        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
