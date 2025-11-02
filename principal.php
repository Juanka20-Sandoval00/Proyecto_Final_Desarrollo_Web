<?php
require_once __DIR__ . '/db.php';
session_start();
$nombreUsuario = isset($_SESSION['nombre_usuario']) ? $_SESSION['nombre_usuario'] : 'Usuario';

/* ===== KPI: Ventas del MES (Orden+Factura_Orden_Mesa) ===== */
$sqlVentasMes = "
  SELECT IFNULL(SUM(f.Total_a_Pagar),0) AS ventas_mes
  FROM Factura_Orden_Mesa f
  JOIN Orden o ON o.ID_Orden=f.ID_Orden
  WHERE o.Estado='Pagada'
    AND MONTH(o.Fecha)=MONTH(CURDATE())
    AND YEAR(o.Fecha)=YEAR(CURDATE())
";
$ventasMesVal = 0.0;
if ($r = $conn->query($sqlVentasMes)) {
  $row = $r->fetch_assoc();
  $ventasMesVal = $row ? (float)$row['ventas_mes'] : 0.0;
}

/* ===== KPI: Ticket promedio (mes actual) ===== */
$sqlTicketProm = "
  SELECT IFNULL(SUM(f.Total_a_Pagar)/NULLIF(COUNT(DISTINCT o.ID_Orden),0),0) AS ticket_promedio
  FROM Factura_Orden_Mesa f
  JOIN Orden o ON o.ID_Orden=f.ID_Orden
  WHERE o.Estado='Pagada'
    AND MONTH(o.Fecha)=MONTH(CURDATE())
    AND YEAR(o.Fecha)=YEAR(CURDATE())
";
$ticketPromVal = 0.0;
if ($r = $conn->query($sqlTicketProm)) {
  $row = $r->fetch_assoc();
  $ticketPromVal = $row ? (float)$row['ticket_promedio'] : 0.0;
}

/* ===== KPI: % Bajo stock (Inventario) ===== */
$sqlPctStock = "
  SELECT (SUM(CASE WHEN Stock_Actual < Stock_Minimo THEN 1 ELSE 0 END) / NULLIF(COUNT(*),0)) * 100 AS pct_bajo_stock
  FROM Inventario
";
$pctBajoStockVal = 0.0;
if ($r = $conn->query($sqlPctStock)) {
  $row = $r->fetch_assoc();
  $pctBajoStockVal = $row && $row['pct_bajo_stock'] !== null ? (float)$row['pct_bajo_stock'] : 0.0;
}

/* ===== Cierre de caja de AYER (Caja) ===== */
$ayer = date('Y-m-d', strtotime('-1 day'));
$sqlCaja = "
  SELECT c.*, e.Nombre AS NombreEmpleado, e.Apellido AS ApellidoEmpleado
  FROM Caja c
  LEFT JOIN Empleado e ON e.ID_Empleado=c.Responsable
  WHERE c.Fecha=? LIMIT 1
";
$stmt = $conn->prepare($sqlCaja);
$stmt->bind_param("s", $ayer);
$stmt->execute();
$resCaja = $stmt->get_result();
$caja = $resCaja ? $resCaja->fetch_assoc() : null;
$stmt->close();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Inteligencia de Negocio</title>
<meta name="theme-color" content="#4E2A1A"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
  /* ====== PALETA BASE ====== */
  :root{
    --accent:#4E2A1A;
    --bg:#f8f8f8; --text:#2a2a2a;
    --card:#fff; --b:#e5e7eb; --r:12px;

    /* Sidebar */
    --sidebar-w:256px;
    --sidebar-bg:#2a1a13;     /* un poco más oscuro */
    --sidebar-bg2:#3a2317;    /* chocolate degradado */
    --sidebar-border:rgba(255,255,255,.08);
    --sidebar-hover:rgba(255,255,255,.10);
    --sidebar-active:rgba(255,255,255,.16);
  }

  html,body{height:100%}
  body{
    margin:0; background:var(--bg); color:var(--text);
    font-family:Outfit,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
  }

  /* ====== SIDEBAR (NUEVO ESTILO) ====== */
  .sidebar{
    position:fixed; inset:0 auto 0 0; width:var(--sidebar-w);
    background:linear-gradient(180deg,var(--sidebar-bg) 0%,var(--sidebar-bg2) 100%);
    color:#fff; display:flex; flex-direction:column;
    box-shadow:4px 0 16px rgba(0,0,0,.35); z-index:1000;
    border-right:1px solid rgba(0,0,0,.45);
  }
  .sidebar .brand{
    display:flex; align-items:center; gap:.75rem;
    padding:14px 16px; border-bottom:1px solid var(--sidebar-border);
    position:sticky; top:0; background:transparent; z-index:1;
  }
  .sidebar .brand-title{line-height:1}
  .sidebar .brand-title strong{display:block; font-size:1.05rem}
  .sidebar .brand-title small{opacity:.78; font-size:.8rem}

  .sidebar .menu{
    padding:10px; overflow:auto; height:calc(100vh - 64px);
    scrollbar-width:thin;
  }

  /* Item tipo pill + chip de icono */
  .menu-item{
    display:flex; align-items:center; gap:.75rem;
    text-decoration:none; color:#fff; padding:10px 12px; border-radius:12px;
    position:relative; transition:background .15s ease;
    outline:0;
  }
  .menu-item:hover{ background:var(--sidebar-hover); }

  .menu-item .mi-icon{
    width:30px; height:30px; border-radius:999px; display:grid; place-items:center;
    background:rgba(255,255,255,.10);
    flex:0 0 30px;
  }
  .menu-item .mi-icon img{ width:18px; height:18px; filter:brightness(0) invert(1); }
  .menu-item span{ font-weight:600; letter-spacing:.1px; }

  .menu-item.active{
    background:var(--sidebar-active);
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.06);
  }
  .menu-item.active::before{
    content:""; position:absolute; left:4px; top:8px; bottom:8px; width:3px;
    border-radius:2px; background:#fff;
  }
  .menu-item:focus-visible{ box-shadow:0 0 0 2px rgba(255,255,255,.35); }

  /* ====== CONTENIDO ====== */
  .wrap{ max-width:1400px; padding:24px; margin-left:var(--sidebar-w) }
  .card{background:var(--card);border:1px solid var(--b);border-radius:var(--r);box-shadow:0 10px 24px -6px rgba(0,0,0,.15);padding:16px 20px}
  .kpi-label{font-size:.85rem;color:#6b7280}
  .kpi-value{font-weight:600;font-size:1.5rem}
  .kpi-danger{color:#dc2626}

  /* ====== RESPONSIVE ====== */
  .hamburger{
    display:none; border:1px solid #e5e7eb; background:#fff; border-radius:10px;
    padding:8px 10px; line-height:0; box-shadow:0 2px 8px rgba(0,0,0,.06);
  }
  @media (max-width: 900px){
    :root{ --sidebar-w:232px; }
    .wrap{ padding:18px; }
  }
  @media (max-width: 640px){
    :root{ --sidebar-w:0px; }
    .sidebar{ transform:translateX(-100%); transition:transform .2s ease; }
    .sidebar.is-open{ transform:none; }
    .wrap{ margin-left:0; }
    .hamburger{ display:inline-flex; }
  }
</style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar" aria-label="Barra lateral de navegación">
    <div class="brand">
      <div class="brand-logo">
        <img src="IMG/logo.png" alt="Bonanza Tecpán"
             style="width:42px;height:42px;border-radius:9999px;object-fit:contain;background:#fff;padding:4px;">
      </div>
      <div class="brand-title">
        <strong>Bonanza</strong>
        <small>Tecpán</small>
      </div>
    </div>

    <nav class="menu">
      <a href="Pedidos.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Pedidos.png" alt=""></span><span>Pedidos</span>
      </a>
      <a href="Reservas.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Reservacion.png" alt=""></span><span>Reservas</span>
      </a>
      <a href="Carta_Platillo.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Carta_Platillo.png" alt=""></span><span>Carta / Platillo</span>
      </a>
      <a href="Inventario.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Inventario.png" alt=""></span><span>Inventario</span>
      </a>
      <a href="Cliente.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Cliente.png" alt=""></span><span>Clientes</span>
      </a>
      <a href="Caja.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_Caja.png" alt=""></span><span>Caja</span>
      </a>
      <a href="LogInEmpleados.php" class="menu-item">
        <span class="mi-icon"><img src="IMG/icono_CerrarSesion.png" alt=""></span><span>Cerrar Sesión</span>
      </a>
    </nav>
  </aside>

  <!-- MAIN -->
  <main class="wrap">
    <header class="mb-6 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <button class="hamburger" id="btnSidebar" aria-label="Abrir menú">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M3 6h18M3 12h18M3 18h18" stroke="#111827" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </button>
        <h1 class="text-2xl font-bold" style="color:var(--accent)">Inteligencia de Negocio</h1>
      </div>
      <div class="text-sm text-gray-600">Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?></div>
    </header>

    <!-- KPIs -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
      <div class="card">
        <div class="kpi-label">Ventas del mes</div>
        <div class="kpi-value">Q <?php echo number_format($ventasMesVal,2); ?></div>
      </div>
      <div class="card">
        <div class="kpi-label">Ticket promedio</div>
        <div class="kpi-value">Q <?php echo number_format($ticketPromVal,2); ?></div>
      </div>
      <div class="card">
        <div class="kpi-label">% Bajo stock</div>
        <div class="kpi-value kpi-danger"><?php echo number_format($pctBajoStockVal,2); ?>%</div>
      </div>
      <div class="card">
        <div class="kpi-label">Sucursal destacada (mes)</div>
        <div class="kpi-value">N/A</div>
      </div>
    </section>

    <!-- GRÁFICAS -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
      <div class="card">
        <div class="flex items-center justify-between mb-2">
          <h2 class="font-semibold" style="color:var(--accent)">Ventas por mes</h2>
          <span class="text-xs text-gray-500">Últimos 6 meses</span>
        </div>
        <canvas id="chartVentasMes" height="140"></canvas>
      </div>
      <div class="card">
        <div class="flex items-center justify-between mb-2">
          <h2 class="font-semibold" style="color:var(--accent)">Top 5 productos (últ. 30 días)</h2>
        </div>
        <canvas id="chartTopProductos" height="140"></canvas>
      </div>
      <div class="card lg:col-span-2">
        <div class="flex items-center justify-between mb-2">
          <h2 class="font-semibold" style="color:var(--accent)">Ventas por sucursal (últ. 30 días)</h2>
        </div>
        <canvas id="chartSucursal" height="140"></canvas>
      </div>
    </section>

    <!-- CIERRE CAJA AYER -->
    <section class="card mb-8">
      <h2 class="font-semibold mb-2" style="color:var(--accent)">Cierre de caja del día anterior (<?php echo htmlspecialchars($ayer); ?>)</h2>
      <?php if ($caja): ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
          <div><div class="text-gray-500">Monto Inicial</div><div class="font-semibold">Q <?php echo number_format($caja['Monto_Inicial'],2); ?></div></div>
          <div><div class="text-gray-500">Ingresos</div><div class="font-semibold text-green-600">Q <?php echo number_format($caja['Ingresos'],2); ?></div></div>
          <div><div class="text-gray-500">Egresos</div><div class="font-semibold text-red-600">Q <?php echo number_format($caja['Egresos'],2); ?></div></div>
          <div><div class="text-gray-500">Monto Final</div><div class="font-semibold">Q <?php echo number_format($caja['Monto_Final'],2); ?></div></div>
        </div>
        <div class="text-xs text-gray-500 mt-3">
          Responsable: <?php echo htmlspecialchars(($caja['NombreEmpleado']??'').' '.($caja['ApellidoEmpleado']??'')); ?>
        </div>
      <?php else: ?>
        <p class="text-sm text-gray-500 italic">No hay registro de caja para ayer.</p>
      <?php endif; ?>
    </section>
  </main>

  <script>
    // Marcar activo según la URL
    (function(){
      const here = location.pathname.split('/').pop() || 'principal.php';
      document.querySelectorAll('.menu-item').forEach(a=>{
        const href = (a.getAttribute('href')||'').split('/').pop();
        if(href === here) a.classList.add('active');
      });
    })();

    // Toggle sidebar en móvil
    (function(){
      const btn = document.getElementById('btnSidebar');
      const sb  = document.querySelector('.sidebar');
      if(btn && sb){ btn.addEventListener('click', ()=> sb.classList.toggle('is-open')); }
    })();

    // === GRÁFICAS (tus endpoints) ===
    async function loadBI() {
      try {
        const [ventasMes, topProd, sucursal] = await Promise.all([
          fetch('bi_ventasMes.php').then(r=>r.json()),
          fetch('bi_topProductos.php').then(r=>r.json()),
          fetch('bi_ventasSucursal.php').then(r=>r.json()),
        ]);

        new Chart(document.getElementById('chartVentasMes').getContext('2d'), {
          type: 'line',
          data: { labels: ventasMes.labels, datasets: [{ label:'Q Vendido', data: ventasMes.data, fill:true }] }
        });

        new Chart(document.getElementById('chartTopProductos').getContext('2d'), {
          type: 'bar',
          data: { labels: topProd.labels, datasets: [{ label:'Cantidad vendida', data: topProd.data }] },
          options: { indexAxis:'y' }
        });

        new Chart(document.getElementById('chartSucursal').getContext('2d'), {
          type: 'bar',
          data: { labels: sucursal.labels, datasets: [{ label:'Ventas (Q)', data: sucursal.data }] }
        });
      } catch (e) { console.warn('BI error:', e); }
    }
    loadBI();
  </script>
</body>
</html>
