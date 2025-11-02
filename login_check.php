<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';  // $conn = new mysqli(...)

$usuario = isset($_POST['usuario'])  ? trim($_POST['usuario'])  : '';
$pass    = isset($_POST['password']) ? $_POST['password']       : '';

if ($usuario === '' || $pass === '') {
  echo json_encode(['ok'=>false,'msg'=>'Faltan datos.']); exit;
}
if (strlen($pass) < 6) {
  echo json_encode(['ok'=>false,'msg'=>'Contraseña muy corta.']); exit;
}

/* Solo permiten ingresar usuarios que EXISTEN en Empleado
   y que tienen Password_Hash configurado */
$sql = "
  SELECT ID_Empleado, Nombre, Apellido
  FROM Empleado
  WHERE Estado = 1
    AND (Usuario = ? OR Email = ?)
    AND Password_Hash = SHA2(?, 256)
  LIMIT 1
";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $usuario, $usuario, $pass);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$row) {
  echo json_encode(['ok'=>false,'msg'=>'Usuario o contraseña inválidos.']); exit;
}

// Autenticado
session_start();
$_SESSION['id_usuario']    = (int)$row['ID_Empleado'];
$_SESSION['nombre_usuario'] = $row['Nombre'];

echo json_encode(['ok'=>true,'nombre'=>$row['Nombre']]);
