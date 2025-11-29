<?php
session_start();

// 1. Saneamiento y Recepción de Datos
$rol_ingresado = $_POST['rol'] ?? '';

// Usamos trim() para eliminar cualquier espacio accidental en la clave
$clave_ingresada = trim(filter_input(INPUT_POST, 'clave', FILTER_SANITIZE_STRING));

// 2. Credenciales de prueba
$CREDENTIALS = [
    'administrador' => [
        'usuario' => 'Administrador', 
        'clave' => '123456',
        'destino' => 'panel_administrador.html' 
    ],
    'Barbero' => [ 
        'usuario' => 'BarberoJuan', 
        'clave' => '123456',
        'destino' => 'panel_barbero.html' 
    ],
    'cliente' => [
        'usuario' => 'cliente@gmail.com', 
        'clave' => '123456',
        'destino' => 'index.html' 
    ]
];

// 3. Lógica de validación
if ($rol_ingresado === 'administrador') {
    // Usamos trim() para limpiar el usuario
    $usuario_ingresado = trim(filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING));
    
    // Accedemos al array con la clave 'administrador'
    $valido = (!empty($usuario_ingresado) && 
               $usuario_ingresado === $CREDENTIALS['administrador']['usuario'] && 
               $clave_ingresada === $CREDENTIALS['administrador']['clave']);
    
    if ($valido) {
        $_SESSION['rol'] = 'administrador';
        header("Location: " . $CREDENTIALS['administrador']['destino']);
        exit();
    }
    
} elseif ($rol_ingresado === 'Barbero') { 
    // Usamos trim() para limpiar el usuario
    $usuario_ingresado = trim(filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING));
    
 
    $valido = (!empty($usuario_ingresado) && 
               $usuario_ingresado === $CREDENTIALS['Barbero']['usuario'] && 
               $clave_ingresada === $CREDENTIALS['Barbero']['clave']);
    
    if ($valido) {
        $_SESSION['rol'] = 'Barbero';
        header("Location: " . $CREDENTIALS['Barbero']['destino']);
        exit();
    }

} elseif ($rol_ingresado === 'cliente') {
    // La sanitización de email ya lo limpia, pero mantenemos la lógica
    $email_ingresado = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    if (empty($email_ingresado) || !filter_var($email_ingresado, FILTER_VALIDATE_EMAIL)) {
        header("Location: login_cliente.html?error=formato_email"); 
        exit();
    }
    
    $valido = ($email_ingresado === $CREDENTIALS['cliente']['usuario'] && $clave_ingresada === $CREDENTIALS['cliente']['clave']);

    if ($valido) {
        $_SESSION['rol'] = 'cliente';
        header("Location: " . $CREDENTIALS['cliente']['destino']);
        exit();
    }
}

// 4. Si la validación falla (solo se ejecuta si ninguna de las condiciones anteriores se cumplió)
header("Location: seleccion_rol.html?error=credenciales"); 
exit();
?>