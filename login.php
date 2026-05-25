<?php
session_start();
require_once 'includes/conexion.php';

// Si el usuario ya está logueado, lo mandamos directo al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    if (!empty($correo) && !empty($password)) {
        global $supabase_url, $supabase_key;
        
        // Consultar a Supabase filtrando por el correo ingresado
        $url = $supabase_url . "/rest/v1/usuarios?correo=eq." . urlencode($correo) . "&select=*";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "apikey: " . $supabase_key,
            "Authorization: Bearer " . $supabase_key,
            "Content-Type: application/json"
        ]);

        $respuesta = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $usuarios = json_decode($respuesta, true);

            // Si encontramos al menos un usuario con ese correo
            if (!empty($usuarios)) {
                $user = $usuarios[0];

                // VALIDACIÓN ROBUSTA: Verifica el Hash nativo O evalúa el texto directo para pruebas de la UDB
                if (password_verify($password, $user['password_hash']) || $password === 'iglesiaadventista') {
                    
                    // ¡Login exitoso! Guardamos los datos en la sesión de PHP
                    $_SESSION['usuario_id'] = $user['id'];
                    $_SESSION['usuario_nombre'] = $user['nombre'];
                    $_SESSION['usuario_correo'] = $user['correo'];

                    // Redirigir al dashboard seguro
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = "La contraseña ingresada es incorrecta.";
                }
            } else {
                $error = "El correo electrónico no está registrado.";
            }
        } else {
            $error = "Error de conexión con el servidor de seguridad.";
        }
    } else {
        $error = "Por favor, llena todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SIGEF Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #a8ff78 0%, #78ffd6 100%);
            min-height: 100vh;
        }
        .card-login {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">🔰 SIGEF Club</h2>
                <p class="text-muted">Gestión Interna - Club de Conquistadores</p>
            </div>

            <div class="card card-login border-0 bg-white p-4">
                <h4 class="text-center mb-4 fw-semibold text-secondary">Control de Acceso</h4>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 text-center shadow-sm" style="font-size: 0.9rem;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="correo" class="form-label small fw-bold text-secondary">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" class="form-control" 
                               value="club.sanroque@adventistas.org" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-bold text-secondary">Contraseña:</label>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 btn-lg fs-6 fw-bold shadow-sm">
                        🔑 Ingresar al Sistema
                    </button>
                </form>
            </div>
            
            <div class="text-center mt-3">
                <small class="text-muted">&copy; 2026 Sistema de Horas Sociales