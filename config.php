<?php
session_start();
/*
$host = 'localhost';
$user = 'root';      // Para acceso local usando xampp
$pass = '';          // en modo desarrollo local
$db = 'tienda_materiales';
*/

$host = 'localhost';
$user = 'u704230607_franko_mo';      // Para acceso en hostinger
$pass = '4/QsT0L=/+t*';          // en modo de producción online
$db = 'u704230607_tienda';


$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Funciones de ayuda
function isLogged() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return (isset($_SESSION['user_rol']) && $_SESSION['user_rol'] == 1); // 1 = admin
}

function requireLogin() {
    if (!isLogged()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../index.php');
        exit;
    }
}

function requireCliente() {
    requireLogin();
    if ($_SESSION['user_rol'] != 2) {
        header('Location: ../index.php');
        exit;
    }
}


// ============================================
// Funciones para carrito en base de datos
// ============================================

/**
 * Obtiene el identificador del carrito actual (usuario_id o session_id)
 */
function getCarritoId() {
    if (isLogged()) {
        return ['tipo' => 'usuario', 'id' => $_SESSION['user_id']];
    } else {
        // Iniciar sesión si no existe
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['temp_cart_id'])) {
            $_SESSION['temp_cart_id'] = session_id();
        }
        return ['tipo' => 'session', 'id' => session_id()];
    }
}

/**
 * Agrega un producto al carrito
 */
function carritoAgregar($producto_id, $cantidad = 1) {
    global $conn;
    $carrito = getCarritoId();
    
    // Verificar si el producto ya está en el carrito
    if ($carrito['tipo'] == 'usuario') {
        $stmt = $conn->prepare("SELECT id, cantidad FROM carrito WHERE usuario_id = ? AND producto_id = ?");
        $stmt->bind_param("is", $carrito['id'], $producto_id);
    } else {
        $stmt = $conn->prepare("SELECT id, cantidad FROM carrito WHERE session_id = ? AND producto_id = ?");
        $stmt->bind_param("ss", $carrito['id'], $producto_id);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Actualizar cantidad
        $nueva_cantidad = $row['cantidad'] + $cantidad;
        $update = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE id = ?");
        $update->bind_param("ii", $nueva_cantidad, $row['id']);
        $update->execute();
    } else {
        // Insertar nuevo
        if ($carrito['tipo'] == 'usuario') {
            $insert = $conn->prepare("INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES (?, ?, ?)");
            $insert->bind_param("isi", $carrito['id'], $producto_id, $cantidad);
        } else {
            $insert = $conn->prepare("INSERT INTO carrito (session_id, producto_id, cantidad) VALUES (?, ?, ?)");
            $insert->bind_param("ssi", $carrito['id'], $producto_id, $cantidad);
        }
        $insert->execute();
    }
}

/**
 * Obtiene los items del carrito actual
 */
function carritoObtener() {
    global $conn;
    $carrito = getCarritoId();
    $items = [];
    
    if ($carrito['tipo'] == 'usuario') {
        $stmt = $conn->prepare("
            SELECT c.*, p.descripcion, p.precio, p.imagen 
            FROM carrito c 
            JOIN productos p ON c.producto_id = p.id_producto 
            WHERE c.usuario_id = ?
        ");
        $stmt->bind_param("i", $carrito['id']);
    } else {
        $stmt = $conn->prepare("
            SELECT c.*, p.descripcion, p.precio, p.imagen 
            FROM carrito c 
            JOIN productos p ON c.producto_id = p.id_producto 
            WHERE c.session_id = ?
        ");
        $stmt->bind_param("s", $carrito['id']);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $items[$row['producto_id']] = [
            'id' => $row['producto_id'],
            'name' => $row['descripcion'],
            'price' => $row['precio'],
            'quantity' => $row['cantidad'],
            'image' => $row['imagen']
        ];
    }
    return $items;
}

/**
 * Actualiza la cantidad de un producto en el carrito
 */
function carritoActualizar($producto_id, $cantidad) {
    global $conn;
    $carrito = getCarritoId();
    
    if ($cantidad <= 0) {
        carritoEliminar($producto_id);
        return;
    }
    
    if ($carrito['tipo'] == 'usuario') {
        $stmt = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE usuario_id = ? AND producto_id = ?");
        $stmt->bind_param("iis", $cantidad, $carrito['id'], $producto_id);
    } else {
        $stmt = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE session_id = ? AND producto_id = ?");
        $stmt->bind_param("iss", $cantidad, $carrito['id'], $producto_id);
    }
    $stmt->execute();
}

/**
 * Elimina un producto del carrito
 */
function carritoEliminar($producto_id) {
    global $conn;
    $carrito = getCarritoId();
    
    if ($carrito['tipo'] == 'usuario') {
        $stmt = $conn->prepare("DELETE FROM carrito WHERE usuario_id = ? AND producto_id = ?");
        $stmt->bind_param("is", $carrito['id'], $producto_id);
    } else {
        $stmt = $conn->prepare("DELETE FROM carrito WHERE session_id = ? AND producto_id = ?");
        $stmt->bind_param("ss", $carrito['id'], $producto_id);
    }
    $stmt->execute();
}

/**
 * Vacía el carrito actual
 */
function carritoVaciar() {
    global $conn;
    $carrito = getCarritoId();
    
    if ($carrito['tipo'] == 'usuario') {
        $stmt = $conn->prepare("DELETE FROM carrito WHERE usuario_id = ?");
        $stmt->bind_param("i", $carrito['id']);
    } else {
        $stmt = $conn->prepare("DELETE FROM carrito WHERE session_id = ?");
        $stmt->bind_param("s", $carrito['id']);
    }
    $stmt->execute();
}

/**
 * Obtiene el número de items en el carrito
 */
function carritoCount() {
    $items = carritoObtener();
    return count($items);
}

/**
 * Migra el carrito de sesión a usuario al iniciar sesión
 */
function carritoMigrarSesionAUsuario($usuario_id) {
    global $conn;
    $session_id = session_id();
    
    // Obtener items de sesión
    $stmt = $conn->prepare("SELECT * FROM carrito WHERE session_id = ?");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        // Verificar si el usuario ya tiene ese producto
        $check = $conn->prepare("SELECT id, cantidad FROM carrito WHERE usuario_id = ? AND producto_id = ?");
        $check->bind_param("is", $usuario_id, $row['producto_id']);
        $check->execute();
        $check_res = $check->get_result();
        
        if ($user_row = $check_res->fetch_assoc()) {
            // Sumar cantidades
            $nueva_cantidad = $user_row['cantidad'] + $row['cantidad'];
            $update = $conn->prepare("UPDATE carrito SET cantidad = ? WHERE id = ?");
            $update->bind_param("ii", $nueva_cantidad, $user_row['id']);
            $update->execute();
        } else {
            // Insertar en usuario
            $insert = $conn->prepare("INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES (?, ?, ?)");
            $insert->bind_param("isi", $usuario_id, $row['producto_id'], $row['cantidad']);
            $insert->execute();
        }
    }
    
    // Eliminar carrito de sesión
    $stmt = $conn->prepare("DELETE FROM carrito WHERE session_id = ?");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
}


?>