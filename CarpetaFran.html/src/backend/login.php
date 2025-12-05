<?php
session_start();
include 'conexion.php';

$usuario = $_POST['usuario'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';

if(empty($usuario) || empty($contrasena)){
    echo json_encode(['status'=>'error','msg'=>'Usuario o contraseña vacíos']);
    exit;
}

// Buscar usuario en la base de datos
$stmt = $conn->prepare("SELECT contrasena, rol FROM usuarios WHERE usuario=?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo json_encode(['status'=>'error','msg'=>'Usuario no encontrado']);
    exit;
}

$row = $result->fetch_assoc();

// Comprobación simple (si en DB usas hash, cambiar a password_verify)
if($contrasena === $row['contrasena']){
    $_SESSION['rol'] = $row['rol'];
    echo json_encode(['status'=>'ok','rol'=>$row['rol']]);
}else{
    echo json_encode(['status'=>'error','msg'=>'Contraseña incorrecta']);
}
?>
