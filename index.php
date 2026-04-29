<?php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/menu.php';

$pdo = conectar();

// Búsqueda de contactos (Especificación 10)
$busqueda = '';
$params = [];

if (!empty($_GET['buscar'])) {
    $busqueda = trim($_GET['buscar']);
    $sql = "SELECT * FROM contactos 
            WHERE nombre LIKE :b OR apellido LIKE :b2 OR telefono LIKE :b3 OR email LIKE :b4
            ORDER BY nombre ASC";
    $params = [
        ':b'  => "%$busqueda%",
        ':b2' => "%$busqueda%",
        ':b3' => "%$busqueda%",
        ':b4' => "%$busqueda%",
    ];
} else {
    $sql = "SELECT * FROM contactos ORDER BY nombre ASC";
}

// Especificación 1 y 4: Consulta usando PDO con sentencias preparadas
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contactos = $stmt->fetchAll();
$total = count($contactos);
?>

<div class="container">
    <div class="page-header">
        <h1>📋 Listado de Contactos <span class="badge-total"><?php echo $total; ?></span></h1>
    </div>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="alerta alerta-exito">
            <?php
            $msgs = [
                'creado'    => '✅ Contacto creado exitosamente.',
                'editado'   => '✅ Contacto actualizado exitosamente.',
                'eliminado' => '🗑️ Contacto eliminado correctamente.',
            ];
            $msg = htmlspecialchars($_GET['msg']);
            echo $msgs[$msg] ?? '';
            ?>
        </div>
    <?php endif; ?>

    <!-- Buscador (Especificación 10) -->
    <form method="GET" action="index.php" class="search-bar">
        <input
            type="text"
            name="buscar"
            placeholder="🔍 Buscar por nombre, apellido, teléfono o email..."
            value="<?php echo htmlspecialchars($busqueda); ?>"
        >
        <button type="submit" class="btn btn-primary">Buscar</button>
        <?php if ($busqueda): ?>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        <?php endif; ?>
        <a href="crear.php" class="btn btn-success">➕ Nuevo</a>
    </form>

    <div class="tabla-wrapper">
        <?php if ($total > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contactos as $c): ?>
                <tr>
                    <td data-label="Foto">
                        <?php if (!empty($c['foto']) && file_exists('uploads/' . $c['foto'])): ?>
                            <img
                                src="uploads/<?php echo htmlspecialchars($c['foto']); ?>"
                                alt="Foto de <?php echo htmlspecialchars($c['nombre']); ?>"
                                class="foto-contacto"
                            >
                        <?php else: ?>
                            <div class="foto-placeholder">
                                <?php echo strtoupper(substr($c['nombre'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td data-label="Nombre">
                        <strong><?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?></strong>
                    </td>
                    <td data-label="Teléfono">
                        <?php echo htmlspecialchars($c['telefono']); ?>
                    </td>
                    <td data-label="Email">
                        <?php echo !empty($c['email']) ? htmlspecialchars($c['email']) : '<em style="color:#aaa">—</em>'; ?>
                    </td>
                    <td data-label="Acciones">
                        <div class="acciones">
                            <a href="ver.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-primary">👁️ Ver</a>
                            <a href="editar.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-warning">✏️ Editar</a>
                            <a href="eliminar.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-danger">🗑️ Eliminar</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="vacio">
            <div class="icono">📭</div>
            <p><?php echo $busqueda ? 'No se encontraron resultados para "' . htmlspecialchars($busqueda) . '".' : 'No hay contactos registrados aún.'; ?></p>
            <?php if (!$busqueda): ?>
                <a href="crear.php" class="btn btn-primary btn-lg" style="margin-top:15px">➕ Agregar primer contacto</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
