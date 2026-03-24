<?php

// Endpoint GET - usuarios.php (lista usuarios)
// GET http://localhost/api/usuarios.php

require_once "config.php";

$sql = "SELECT usuario, nombres, apellidos, celular FROM usuario";
$stmt = $db->conn->query($sql);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
