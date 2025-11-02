<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$sql = "
SELECT p.Nombre AS Nombre, SUM(dv.Cantidad) cant
FROM Detalle_Venta dv
JOIN Venta v    ON v.ID_Venta=dv.ID_Venta
JOIN Producto p ON p.ID_Producto=dv.ID_Producto
WHERE v.Fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
GROUP BY p.ID_Producto
ORDER BY cant DESC
LIMIT 5
";
$labels=[]; $data=[];
if ($r = $conn->query($sql)) {
  while ($row = $r->fetch_assoc()) { $labels[] = $row['Nombre']; $data[] = (float)$row['cant']; }
}
echo json_encode(['labels'=>$labels,'data'=>$data]);
