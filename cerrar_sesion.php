<?php
session_start();

// 1. Limpiar todas las variables de sesión de la memoria
$_SESSION = array();

// 2. Destruir la cookie de sesión en el navegador (Evita que quede basura en XAMPP)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destruir la sesión finalmente en el servidor
session_destroy();

// 4. Redirigir al inicio de sesión limpio
header("Location: login.php");
exit;
?>