<?php
// 1. Configuración de seguridad y arranque [4, 5]
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1); 
session_start();

$mensaje = "";

// 2. Lógica de Autenticación [6, 7]
if (isset($_POST['login'])) {
    $usuario = $_POST['user'];
    $password = $_POST['pass'];

    // Simulación de base de datos para el ejemplo
    if ($usuario === 'admin' && $password === 'admin123') {
        establecerSesion(1, 'Administrador', 'admin');
    } elseif ($usuario === 'juan' && $password === 'user123') {
        establecerSesion(105, 'Juan Pérez', 'usuario');
    } else {
        $mensaje = "Credenciales incorrectas.";
    }
}

// Función para inicializar la sesión de forma segura [1, 8]
function establecerSesion($id, $nombre, $rol) {
    // IMPORTANTE: Regenerar ID al elevar privilegios o autenticar [1, 2]
    session_regenerate_id(true); 

    $_SESSION['id'] = $id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['rol'] = $rol; // Guardamos la entidad/rol
    $_SESSION['ultimo_acceso'] = time(); // Para control de inactividad [9, 10]
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT']; // Huella digital [8]
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// 3. Lógica de Cierre de Sesión [11-13]
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Sistema de Roles PHP</title></head>
<body>
    <h1>Portal de Acceso</h1>
    
    <?php if (!isset($_SESSION['rol'])): ?>
        <!-- Formulario de Login -->
        <p style="color:red;"><?php echo $mensaje; ?></p>
        <form method="POST">
            <input type="text" name="user" placeholder="Usuario" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            <button type="submit" name="login">Entrar</button>
        </form>

    <?php else: ?>
        <!-- Contenido diferenciado según la ENTIDAD (Rol) [14, 15] -->
        <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></p>
        
        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <div style="background: #f0f0f0; border: 1px solid red; padding: 10px;">
                <h3>Panel de Administrador</h3>
                <p>Tienes acceso total para gestionar usuarios y bases de datos.</p>
            </div>
        <?php else: ?>
            <div style="background: #e0f0ff; border: 1px solid blue; padding: 10px;">
                <h3>Área de Usuario</h3>
                <p>Puedes ver tu perfil y tus documentos personales.</p>
            </div>
        <?php endif; ?>

        <br><a href="?logout">Cerrar Sesión Segura</a>
    <?php endif; ?>
</body>
</html>
