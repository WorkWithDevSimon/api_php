

<?php

require ("config/conexion.php");//Bueno en esta parta lo que hago es inportar la
//conexion.php me comprendes simon.
 
// ------------------------------------------------------
// Esta línea le dice al cliente (Postman, navegador, app) 
// que la respuesta que enviamos será en formato JSON.
// Es muy importante para que el cliente interprete los datos correctamente.
header("Content-Type: application/json");
 
// ------------------------------------------------------
// Detectar el método HTTP que se está usando
// $_SERVER["REQUEST_METHOD"] devuelve "GET", "POST", "PUT" o "DELETE"
// según la petición que haga el cliente (Postman, navegador, app)
$method = $_SERVER["REQUEST_METHOD"];

// Usamos un switch para decidir qué acción tomar según el método
switch ($method) {

    // ----------------- CASO GET -----------------
    case "GET":
        // Si la petición es GET, queremos leer todos los usuarios
        // Ejecutamos una consulta SQL que trae id, rut y nombre de todos los usuarios
        $result = $conextion->query("SELECT id, rut, nombre FROM usuarios_ingresados");

        // Creamos un array vacío para guardar los resultados
        $usuarios = [];

        // Recorremos cada fila de la consulta
        while ($row = $result->fetch_assoc()) {
            // Agregamos cada usuario al array $usuarios
            $usuarios[] = $row;
        }

        // Devolvemos la lista de usuarios en formato JSON
        echo json_encode($usuarios);
        break;


    // ----------------- CASO POST -----------------
    case "POST":
        // Si la petición es POST, queremos crear un nuevo usuario

        // Leemos los datos enviados en el body de la petición (JSON)
        $data = json_decode(file_get_contents("php://input"), true);

        // Verificamos que lleguen los campos necesarios: rut, nombre y password
        if (isset($data["rut"], $data["nombre"], $data["password"])) {
            $rut = $data["rut"];
            $nombre = $data["nombre"];

            // Encriptamos la contraseña usando BCRYPT
            $password = password_hash($data["password"], PASSWORD_BCRYPT);

            // Preparamos la consulta para insertar el nuevo usuario
            $stmt = $conextion->prepare("INSERT INTO usuarios_ingresados (rut, nombre, password) VALUES (?, ?, ?)");
            
            // Vinculamos los parámetros con los valores recibidos
            $stmt->bind_param("sss", $rut, $nombre, $password);

            // Ejecutamos la consulta
            if ($stmt->execute()) {
                // Si se insertó correctamente, devolvemos un mensaje de éxito
                echo json_encode(["status" => "success", "message" => "Usuario creado"]);
            } else {
                // Si hubo error al insertar, devolvemos un mensaje de error
                echo json_encode(["status" => "error", "message" => "Error al insertar"]);
            }

            // Cerramos la sentencia preparada
            $stmt->close();
        } else {
            // Si faltan datos, avisamos al cliente
            echo json_encode(["status" => "error", "message" => "Datos incompletos"]);
        }
        break;


    // ----------------- CASO PUT -----------------
    case "PUT":
        // Si la petición es PUT, queremos actualizar un usuario existente

        // Leemos los datos enviados en el body de la petición (JSON)
        $data = json_decode(file_get_contents("php://input"), true);

        // Verificamos que lleguen los campos necesarios: id y nombre
        if (isset($data["id"], $data["nombre"])) {
            $id = $data["id"];
            $nombre = $data["nombre"];

            // Preparamos la consulta para actualizar el nombre del usuario con ese id
            $stmt = $conextion->prepare("UPDATE usuarios_ingresados SET nombre=? WHERE id=?");

            // Vinculamos los parámetros (nombre es string, id es integer)
            $stmt->bind_param("si", $nombre, $id);

            // Ejecutamos la consulta
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Usuario actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error al actualizar"]);
            }

            // Cerramos la sentencia preparada
            $stmt->close();
        } else {
            // Si faltan datos, avisamos al cliente
            echo json_encode(["status" => "error", "message" => "Datos incompletos"]);
        }
        break;


    // ----------------- CASO DELETE -----------------
    case "DELETE":
        // Si la petición es DELETE, queremos eliminar un usuario

        // Leemos los datos del body, en este caso se envían como id=1
        parse_str(file_get_contents("php://input"), $data);

        // Verificamos que llegue el id
        if (isset($data["id"])) {
            $id = $data["id"];

            // Preparamos la consulta para eliminar el usuario con ese id
            $stmt = $conextion->prepare("DELETE FROM usuarios_ingresados WHERE id=?");

            // Vinculamos el parámetro (id es integer)
            $stmt->bind_param("i", $id);

            // Ejecutamos la consulta
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Usuario eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Error al eliminar"]);
            }

            // Cerramos la sentencia preparada
            $stmt->close();
        } else {
            // Si no se envió el id, avisamos al cliente
            echo json_encode(["status" => "error", "message" => "Falta ID"]);
        }
        break;

    // ----------------- CASO POR DEFECTO -----------------
    default:
        // Si llega cualquier otro método HTTP no permitido
        http_response_code(405); // Código 405: Método no permitido
        echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}

?>