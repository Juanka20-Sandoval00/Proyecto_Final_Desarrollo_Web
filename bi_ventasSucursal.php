<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$sql = "
SELECT COALESCE(s.Nombre,'General') AS Sucursal, SUM(f.Total_a_Pagar) total
FROM Factura_Orden_Mesa f
JOIN Orden o   ON o.ID_Orden=f.ID_Orden
LEFT JOIN Sucursal s ON s.ID_Sucursal=o.ID_Sucursal
WHERE o.Estado='Pagada'
  AND o.Fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
GROUP BY s.ID_Sucursal
ORDER BY total DESC
";
$labels=[]; $data=[];
if ($r = $conn->query($sql)) {
  while ($row = $r->fetch_assoc()) { $labels[] = $row['Sucursal']; $data[] = (float)$row['total']; }
}
if (!$labels) { $labels=['Sin datos (30 días)']; $data=[0]; }
echo json_encode(['labels'=>$labels,'data'=>$data]);
