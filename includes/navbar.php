<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🔰 SIGEF-CLUB</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="asistencia.php">Asistencias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Nuevo Registro</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 text-white">
                    👤 <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Admin'); ?>
                </span>
                <a href="cerrar_sesion.php" class="btn btn-outline-light btn-sm">Salir</a>
            </div>
        </div>
    </div>
</nav>