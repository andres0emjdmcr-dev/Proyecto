<?php
header('Content-Type: application/json');

// -------------------------------------------------------------
// 1. CONFIGURACIÓN DE LA BASE DE DATOS
//    --- ¡IMPORTANTE! ---
//    Reemplaza 'username' y 'password' con tus credenciales.
// -------------------------------------------------------------
$servername = "localhost";
$username = "root";       // Reemplaza con el usuario de tu base de datos (ej. 'barber_admin')
$password = "";           // Reemplaza con la contraseña de tu base de datos
$dbname = "barberia";     // Nombre de la base de datos que creaste

// -------------------------------------------------------------
// 2. INTENTO DE CONEXIÓN Y MANEJO DE ERRORES
// -------------------------------------------------------------
try {
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Si la conexión falla, lanza una excepción
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // -------------------------------------------------------------
    // 3. OBTENCIÓN DE DATOS DE LAS TABLAS
    // -------------------------------------------------------------
    $data = [];

    // Obtener servicios
    $sql_servicios = "SELECT nombre, descripcion, precio FROM servicios";
    $result_servicios = $conn->query($sql_servicios);
    $data['services'] = $result_servicios->fetch_all(MYSQLI_ASSOC);

    // Obtener barberos
    $sql_barberos = "SELECT nombre, apellido FROM barberos";
    $result_barberos = $conn->query($sql_barberos);
    $data['barbers'] = $result_barberos->fetch_all(MYSQLI_ASSOC);

    // Obtener información de contacto (asume que solo hay una fila principal)
    $sql_contacto = "SELECT direccion, telefono, email, horario FROM informacion_contacto LIMIT 1";
    $result_contacto = $conn->query($sql_contacto);
    $data['contact'] = $result_contacto->fetch_assoc();

    // Obtener galería de fotos
    $sql_galeria = "SELECT url_imagen, descripcion FROM galeria";
    $result_galeria = $conn->query($sql_galeria);
    $data['gallery'] = $result_galeria->fetch_all(MYSQLI_ASSOC);
    
    // -------------------------------------------------------------
    // 4. DEVOLVER DATOS EN FORMATO JSON
    // -------------------------------------------------------------
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    // Si hay un error, devuelve un JSON con el mensaje de error
    $response = ['error' => $e->getMessage()];
    echo json_encode($response);
    
} finally {
    // Asegúrate de cerrar la conexión si se abrió
    if (isset($conn)) {
        $conn->close();
    }
}
?>