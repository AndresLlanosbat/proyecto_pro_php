<?php 

$host = "localhost"; // 🌐 Servidor
$db = "tienda";      // 🗄️ Base de datos
$user = "root";      // 👤 Usuario
$pass = "";          // 🔑 Contraseña

$conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass); // 🔌 Intenta conectar

// ⚠️ Verifica si la conexión existe
if ($conn) {
    // ✅ Conexión exitosa
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configura errores
} else {
    // ❌ Error en la conexión
    die("Error de conexión");
}

?>
