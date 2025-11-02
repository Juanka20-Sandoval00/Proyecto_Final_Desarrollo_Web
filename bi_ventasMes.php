<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$sql = "
SELECT DATE_FORMAT(o.Fecha, '%Y-%m') ym,
       DATE_FORMAT(o.Fecha, '%b %Y') label,
       SUM(f.Total_a_Pagar) total
FROM Factura_Orden_Mesa f
JOIN Orden o ON o.ID_Orden=f.ID_Orden
WHERE o.Estado='Pagada'
  AND o.Fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
GROUP BY ym, label
ORDER BY ym ASC
";
$raw = [];
if ($r = $conn->query($sql)) {
  while ($row = $r->fetch_assoc()) $raw[$row['ym']] = (float)$row['total'];
}

$labels=[]; $data=[];
for ($i=5; $i>=0; $i--) {
  $ym = date('Y-m', strtotime("-$i months"));
  $labels[] = date('M Y', strtotime("-$i months"));
  $data[]   = isset($raw[$ym]) ? $raw[$ym] : 0.0;
}
echo json_encode(['labels'=>$labels,'data'=>$data]);
