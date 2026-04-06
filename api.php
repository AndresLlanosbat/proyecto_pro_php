<?php  

include 'conexion.php'; // 🔌 Incluye la conexión a la base de datos

header("Content-Type: application/json"); // 📦 Indica que la respuesta será en formato JSON
header("Access-Control-Allow-Origin: *"); // 🌐 Permite acceso desde frontend (CORS)
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE"); // 🔄 Métodos permitidos
header("Access-Control-Allow-Headers: Content-Type"); // 📩 Permite headers JSON

$method = $_SERVER['REQUEST_METHOD']; // 📥 Obtiene el tipo de petición (GET, POST, PUT, DELETE)

try { // 🛡️ Manejo de errores global

switch($method){ // 🔄 Evalúa qué tipo de operación se va a ejecutar

// 🔍 GET → CONSULTAR DATOS
case 'GET':
    $stmt = $conn->query("SELECT * FROM productos"); // 📊 Consulta todos los productos
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC); // 📥 Obtiene los datos

    if($data){
        echo json_encode($data); // 📤 Devuelve los datos en formato JSON
    } else {
        echo json_encode(["msg"=>"No hay productos"]); // ⚠️ Mensaje si está vacío
    }
break;


// ➕ POST → CREAR NUEVO PRODUCTO
case 'POST':
    $data = json_decode(file_get_contents("php://input"), true); // 📥 Recibe datos JSON del cliente

    $sql = "INSERT INTO productos(nombre,precio,stock) VALUES(:n,:p,:s)"; // 📝 Consulta SQL con parámetros

    $stmt = $conn->prepare($sql); // 🔒 Prepara la consulta (seguridad contra SQL Injection)

    $stmt->execute([
        ':n'=>$data['nombre'], // 📌 Asigna nombre
        ':p'=>$data['precio'], // 📌 Asigna precio
        ':s'=>$data['stock']   // 📌 Asigna stock
    ]);

    echo json_encode(["msg"=>"creado"]); // 📤 Respuesta de éxito
break;


// ✏️ PUT → ACTUALIZAR PRODUCTO
case 'PUT':
    $data = json_decode(file_get_contents("php://input"), true); // 📥 Recibe datos JSON

    $sql = "UPDATE productos SET nombre=:n,precio=:p,stock=:s WHERE id=:id"; // 📝 Consulta UPDATE

    $stmt = $conn->prepare($sql); // 🔒 Prepara la consulta

    $stmt->execute([
        ':n'=>$data['nombre'], // 📌 Nuevo nombre
        ':p'=>$data['precio'], // 📌 Nuevo precio
        ':s'=>$data['stock'],  // 📌 Nuevo stock
        ':id'=>$data['id']     // 🎯 ID del producto a actualizar
    ]);

    echo json_encode(["msg"=>"actualizado"]); // 📤 Respuesta de éxito
break;


// ❌ DELETE → ELIMINAR PRODUCTO
case 'DELETE':
    parse_str($_SERVER['QUERY_STRING'], $p); // 📥 Obtiene el id desde la URL (?id=1)

    $stmt = $conn->prepare("DELETE FROM productos WHERE id=:id"); // 🗑️ Consulta DELETE

    $stmt->execute([':id'=>$p['id']]); // 🎯 Ejecuta eliminación

    echo json_encode(["msg"=>"eliminado"]); // 📤 Respuesta de éxito
break;

default:
    echo json_encode(["msg"=>"Método no permitido"]); // ⚠️ Control de errores
break;

}

} catch(Exception $e){
    echo json_encode([
        "error" => "Error en el servidor",
        "detalle" => $e->getMessage()
    ]); // 🚨 Manejo de errores
}

?>