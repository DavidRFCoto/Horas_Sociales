<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'includes/conexion.php'; 
$miembros = obtenerMiembros(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SIGEF-Club | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card { border-radius: 15px; } 
        .table thead { background-color: #212529; color: white; }
    </style>
</head>
<body class="bg-light">

<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
    <div class="card shadow-sm border-0 mb-4 bg-white">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-6"><input type="text" id="inputBuscar" class="form-control" placeholder="🔍 Buscar por nombre..."></div>
                <div class="col-md-3">
                    <select id="selectEstado" class="form-select">
                        <option value="todos">👁️ Todos los Estados</option>
                        <option value="activo">🟢 Activo</option>
                        <option value="inactivo">🔴 Inactivo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="selectCategoria" class="form-select">
                        <option value="todos">📂 Todas las Categorías</option>
                        <option value="Aventureros">Aventureros</option>
                        <option value="Conquistadores">Conquistadores</option>
                        <option value="Guias Mayores">Guías Mayores</option>
                        <option value="Consejero">Consejero</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3"><h4 class="mb-0 text-success fw-bold">Gestión de Miembros</h4></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tablaMiembros">
                    <thead>
                        <tr><th>Nombre</th><th>Fecha Nac.</th><th>Categoría</th><th>Estado (Clic para cambiar)</th><th>Expediente</th><th class="text-center">Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($miembros)): foreach($miembros as $m): 
                            $estado = isset($m['estado']) ? strtolower($m['estado']) : 'activo';
                            $cat = htmlspecialchars($m['categoria'] ?? '');
                        ?>
                        <tr data-nombre="<?php echo strtolower(htmlspecialchars($m['nombre_completo'])); ?>" 
                            data-estado="<?php echo $estado; ?>" 
                            data-categoria="<?php echo $cat; ?>">
                            <td><?php echo htmlspecialchars($m['nombre_completo']); ?></td>
                            <td><?php echo htmlspecialchars($m['fecha_nacimiento']); ?></td>
                            <td><span class="badge bg-secondary"><?php echo $cat; ?></span></td>
                            
                            <td>
                                <a href="cambiar_estado.php?id=<?php echo $m['id']; ?>&estado=<?php echo $estado; ?>" 
                                   class="badge <?php echo ($estado == 'activo') ? 'bg-success' : 'bg-danger'; ?> text-decoration-none">
                                   <?php echo ucfirst($estado); ?>
                                </a>
                            </td>
                            
                            <td><?php echo ($estado == 'activo') ? '✅' : '⏳'; ?></td>
                            
                            <td class="text-center">
                                <a href="editar.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <a href="eliminar.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro?');"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="6" class="text-center py-5">No se encontraron registros.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function filtrar() {
        const busqueda = document.getElementById("inputBuscar").value.toLowerCase();
        const estado = document.getElementById("selectEstado").value;
        const categoria = document.getElementById("selectCategoria").value;
        
        document.querySelectorAll("#tablaMiembros tbody tr").forEach(fila => {
            const coincide = (fila.dataset.nombre.includes(busqueda)) && 
                           (estado === "todos" || fila.dataset.estado === estado) && 
                           (categoria === "todos" || fila.dataset.categoria === categoria);
            fila.style.display = coincide ? "" : "none";
        });
    }

    document.getElementById("inputBuscar").addEventListener("input", filtrar);
    document.getElementById("selectEstado").addEventListener("change", filtrar);
    document.getElementById("selectCategoria").addEventListener("change", filtrar);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>