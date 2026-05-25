<?php
include 'includes/conexion.php';

if (isset($_GET['id'])) {
    $resultado = eliminarMiembro($_GET['id']);
    if ($resultado) {
        header("Location: dashboard.php?mensaje=eliminado");
    } else {
        header("Location: dashboard.php?mensaje=error");
    }
} else {
    header("Location: dashboard.php");
}
exit();
?>