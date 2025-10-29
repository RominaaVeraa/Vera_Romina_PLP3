<?php
// Define respuesta JSON
header('Content-Type: application/json');
require_once __DIR__.'/../includes/rmv_conexion.php';
$pdo = rmv_get_pdo(); // Obtiene conexión PDO

// Si es POST: guarda nueva partida
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nombre = trim($_POST['nombre'] ?? 'Anónimo'); // Sanitiza nombre
  $puntaje= (int)($_POST['puntaje'] ?? 0); // Convierte a int
  $dur    = (int)($_POST['duracion'] ?? 0);
  $cat    = $_POST['categoria'] ?? 'MIX';
  $dif    = $_POST['dificultad'] ?? 'facil';

  // INSERT con prepared statements (previene SQL injection)
  $sql="INSERT INTO rmv_partidas (rmv_nombre, rmv_puntaje, rmv_duracion_seg, rmv_categoria, rmv_dificultad) VALUES (?,?,?,?,?)";
  $stmt=$pdo->prepare($sql);
  $stmt->execute([$nombre,$puntaje,$dur,$cat,$dif]);
}

// Obtiene Top 10 ordenado por puntaje DESC y tiempo ASC
$top=$pdo->query("SELECT rmv_nombre as nombre, rmv_puntaje as puntaje, rmv_duracion_seg as duracion_seg, rmv_creado_en as creado_en FROM rmv_partidas ORDER BY rmv_puntaje DESC, rmv_duracion_seg ASC LIMIT 10")->fetchAll();

echo json_encode(['ok'=>true,'top'=>$top], JSON_UNESCAPED_UNICODE);