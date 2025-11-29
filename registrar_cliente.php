<?php
// ¡IMPORTANTE! Este es un script de EJEMPLO con sanitización y validación.
// En una aplicación real, NUNCA debes guardar contraseñas sin hashearlas (usando password_hash()).

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitización de Datos (Limpieza)
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $telefono = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_NUMBER_INT);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $clave = filter_input(INPUT_POST, 'clave', FILTER_SANITIZE_STRING);
    $confirmar_clave = filter_input(INPUT_POST, 'confirmar_clave', FILTER_SANITIZE_STRING);

    // 2. Validación de Campos Obligatorios y Formato
    if (empty($nombre) || empty($telefono) || empty($email) || empty($clave) || empty($confirmar_clave)) {
        header("Location: registro_cliente.html?error=campos_vacios");
        exit();
    }
    
    // Validación de Formato de Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: registro_cliente.html?error=formato_email");
        exit();
    }

    // Validación de Longitud de Clave (ejemplo)
    if (strlen($clave) < 6) {
        header("Location: registro_cliente.html?error=clave_corta");
        exit();
    }

    // 3. Verificación de Contraseñas
    if ($clave !== $confirmar_clave) {
        header("Location: registro_cliente.html?error=passwords_no_coinciden");
        exit();
    }
    
    // 4. LÓGICA DE REGISTRO (Conexión a DB)
    
    /* * AQUÍ iría el código para:
    * 1. Conectar a MySQL (usando PDO o MySQLi).
    * 2. Verificar que el email no exista ya en la base de datos.
    * 3. Hashear la clave: $clave_hasheada = password_hash($clave, PASSWORD_DEFAULT);
    * 4. Insertar los datos limpios y hasheados en la base de datos.
    */
    
    // 5. Redirección Exitosa
    header("Location: login_cliente.html?registro=exitoso");
    exit();

} else {
    // Si se accede a este archivo sin enviar el formulario POST
    header("Location: registro_cliente.html");
    exit();
}
?>