<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/menu.php';

// Validar ID
if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Especificación 5: Consulta individual con PDO y sentencias preparadas
$pdo  = conectar();
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$contacto = $stmt->fetch();

if (!$contacto) {
    header('Location: index.php');
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <h1>👁️ Detalle de Contacto</h1>
    </div>

    <div class="detalle-card">
        <!-- Foto (Especificación 9: htmlspecialchars en salida) -->
        <div class="detalle-foto">
            <?php if (!empty($contacto['foto']) && file_exists('uploads/' . $contacto['foto'])): ?>
                <img
                    src="uploads/<?php echo htmlspecialchars($contacto['foto']); ?>"
                    alt="Foto de <?php echo htmlspecialchars($contacto['nombre']); ?>"
                >
            <?php else: ?>
                <div class="placeholder-grande">
                    <?php echo strtoupper(substr($contacto['nombre'], 0, 1)); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="detalle-nombre">
            <?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?>
        </div>

        <ul class="detalle-info">
            <li>
                <span class="etiqueta">📞 Teléfono</span>
                <span><?php echo htmlspecialchars($contacto['telefono']); ?></span>
            </li>
            <?php if (!empty($contacto['email'])): ?>
            <li>
                <span class="etiqueta">✉️ Email</span>
                <span><?php echo htmlspecialchars($contacto['email']); ?></span>
            </li>
            <?php endif; ?>
            <?php if (!empty($contacto['direccion'])): ?>
            <li>
                <span class="etiqueta">📍 Dirección</span>
                <span><?php echo htmlspecialchars($contacto['direccion']); ?></span>
            </li>
            <?php endif; ?>
            <?php if (!empty($contacto['notas'])): ?>
            <li>
                <span class="etiqueta">📝 Notas</span>
                <span><?php echo htmlspecialchars($contacto['notas']); ?></span>
            </li>
            <?php endif; ?>
            <li>
                <span class="etiqueta">🗓️ Registro</span>
                <span><?php echo htmlspecialchars($contacto['created_at'] ?? '—'); ?></span>
            </li>
        </ul>

        <div class="form-actions" style="justify-content:center;margin-top:25px">
            <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-warning btn-lg">✏️ Editar</a>
            <a href="eliminar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-danger btn-lg">🗑️ Eliminar</a>
            <a href="index.php" class="btn btn-secondary btn-lg">← Volver</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
