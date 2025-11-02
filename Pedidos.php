<?php /*
  Bonanza Tecpán — Pedidos
  IMPORTANTE: La sección de MESAS y su JS se respetan para no romper su funcionamiento.
  - Puedes pegar este archivo como Pedidos.php
  - Deja tu CSS en CSS/style_Pedidos.css (puedes reemplazarlo con el que ya tienes o mantener el actual)
  - Los pedidos ahora se gestionan en el lado del cliente con localStorage para DEMO.
  - Función window.agregarPedido(...) compatible para recibir pedidos desde Carta_Platillo.php
*/ ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Bonanza Tecpán — Gestión de Pedidos</title>

  <link rel="stylesheet" href="./CSS/style_Pedidos.css">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Fuente -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    /* Pequeños extras para esta versión */
    .kpi-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:12px}
    .kpi{background:#fff;border:1px solid #e0e0e0;border-radius:10px;box-shadow:var(--shadow-card);padding:12px}
    .kpi .kpi-h{font-size:12px;color:#666}
    .kpi .kpi-v{font-size:18px;font-weight:700;color:var(--accent)}
    .btn-primary{background:var(--accent);color:#fff;border:none;border-radius:8px;padding:8px 12px;font-size:13px;cursor:pointer}
    .btn-primary:hover{background:var(--accent-hover)}
    .status-dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:6px}
    .dot-pend{background:#d9534f}.dot-prep{background:#f0ad4e}.dot-listo{background:#28a745}
    .row-actions{display:flex;gap:6px}
    .row-actions .btn-mini{padding:6px 8px}
    .pill{display:inline-flex;align-items:center;gap:6px;border:1px solid #e0e0e0;border-radius:999px;padding:6px 10px;background:#fff;font-size:12px}
    .pill b{font-weight:700;color:var(--accent)}
    .right-col .card .btn-strip{display:flex;gap:8px;flex-wrap:wrap}
  </style>
</head>
<body>
<div class="layout">
  <!-- ========== BARRA LATERAL ========== -->
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-logo">
        <img src="IMG/logo.png" alt="Bonanza Tecpán" style="width:42px;height:42px;border-radius:9999px;object-fit:contain;background-color:#fff;padding:4px;">
      </div>
      <div class="brand-title">
        <strong>Bonanza</strong>
        <small>Tecpán</small>
      </div>
    </div>

    <nav class="menu">
      <a href="Pedidos.php" class="menu-item active"><img src="IMG/icono_Pedidos.png" style="width:24px;height:24px;" alt="Pedidos"><span>Pedidos</span></a>
      <a href="Reservas.php" class="menu-item"><img src="IMG/icono_Reservacion.png" style="width:24px;height:24px;" alt="Reservas"><span>Reservas</span></a>
      <a href="Carta_Platillo.php" class="menu-item"><img src="IMG/icono_Carta_Platillo.png" style="width:24px;height:24px;" alt="Carta / Platillo"><span>Carta / Platillo</span></a>
      <a href="Inventario.php" class="menu-item"><img src="IMG/icono_Inventario.png" style="width:24px;height:24px;" alt="Inventario"><span>Inventario</span></a>
      <a href="Cliente.php" class="menu-item"><img src="IMG/icono_Cliente.png" style="width:24px;height:24px;" alt="Clientes"><span>Clientes</span></a>
      <a href="Caja.php" class="menu-item"><img src="IMG/icono_Caja.png" style="width:24px;height:24px;" alt="Caja"><span>Caja</span></a>
      <a href="LogInEmpleados.php" class="menu-item"><img src="IMG/icono_CerrarSesion.png" style="width:24px;height:24px;" alt="Cerrar Sesión"><span>Cerrar Sesión</span></a>
    </nav>
  </aside>
  <!-- ========== FIN BARRA LATERAL ========== -->

  <!-- ================================================================== -->
  <!-- COLUMNA DERECHA PRINCIPAL (MAIN DEL DASHBOARD DE PEDIDOS) -->
  <!-- ================================================================== -->
  <main class="main">
    <!-- ======= HEADER SUPERIOR ======= -->
    <header class="top-header">
      <div class="header-info">
        <h1 class="page-title">Sistema de Gestión de Pedidos</h1>
        <p class="page-sub">Gestiona todos los pedidos del restaurante en tiempo real</p>
        <div class="status-inline"><span class="badge-online-inline"></span><span class="status-text-inline">Sistema Activo</span></div>
      </div>
      <div class="header-meta">
        <div class="date-today"><?php echo date("d \\d\\e F, Y"); ?></div>
        <div class="time-now" id="horaActual"><?php echo date("H:i:s"); ?></div>
      </div>
    </header>

    <!-- KPIs -->
    <div class="kpi-row">
      <div class="kpi"><div class="kpi-h">Pedidos activos</div><div id="kpiActivos" class="kpi-v">0</div></div>
      <div class="kpi"><div class="kpi-h">Pendientes</div><div id="kpiPend" class="kpi-v">0</div></div>
      <div class="kpi"><div class="kpi-h">En preparación</div><div id="kpiPrep" class="kpi-v">0</div></div>
      <div class="kpi"><div class="kpi-h">Listos</div><div id="kpiListo" class="kpi-v">0</div></div>
    </div>

    <section class="content-grid">
      <!-- BLOQUE MESAS (SE MANTIENE) -->
      <section class="left-col card-group">
        <!-- Tarjeta con grid de mesas -->
        <div class="card">
          <div class="card-header">
            <h2 class="card-title">Distribución de Mesas</h2>
            <div class="legend">
              <span><span class="dot dot-disponible"></span>Disponible</span>
              <span><span class="dot dot-ocupada"></span>Ocupada</span>
              <span><span class="dot dot-reservada"></span>Reservada</span>
            </div>
          </div>
          <div class="mesas-grid" id="mesasGrid">
            <?php for ($i=1; $i<=20; $i++): ?>
              <button class="mesa-card disponible" data-mesa="<?php echo $i;?>" data-personas="<?php echo rand(2,6);?>" data-estado="Disponible">
                <div class="mesa-info">
                  <div class="mesa-nombre">Mesa <?php echo $i;?></div>
                  <div class="mesa-personas"><?php echo rand(2,6);?> personas</div>
                  <div class="mesa-estado-text">Disponible</div>
                  <div class="mesa-pedido-id">Pedido #<?php echo str_pad($i,3,"0",STR_PAD_LEFT);?></div>
                </div>
              </button>
            <?php endfor; ?>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h2 class="card-title">Acciones Rápidas</h2></div>
          <div class="acciones-stack">
            <button class="btn btn-nuevo" id="btnAgregarMesa"><span class="icon">＋</span>Agregar Mesa</button>
            <button class="btn btn-primary" id="btnNuevoPedido">Nuevo Pedido (Ctrl+N)</button>
          </div>
        </div>
      </section>

      <!-- BLOQUE PEDIDOS ACTIVOS (RENOVADO) -->
      <section class="center-col">
        <div class="card stretch">
          <div class="card-header between">
            <div class="pill"><span class="status-dot dot-pend"></span>Pendientes: <b id="pillPend">0</b></div>
            <div class="pill"><span class="status-dot dot-prep"></span>En preparación: <b id="pillPrep">0</b></div>
            <div class="pill"><span class="status-dot dot-listo"></span>Listos: <b id="pillListo">0</b></div>
            <div class="row-gap-8">
              <button class="btn-line" id="btnFiltros">⚙ Filtros</button>
              <button class="btn-line" id="btnExportar">⬇ Exportar</button>
            </div>
          </div>

          <div class="filters-row">
            <label class="filter-field"><span class="filter-label">Estado</span>
              <select id="fEstado"><option value="">Todos</option><option value="Pendiente">Pendiente</option><option value="En preparación">En preparación</option><option value="Listo">Listo</option></select>
            </label>
            <label class="filter-field"><span class="filter-label">Mesero</span>
              <select id="fMesero"><option value="">Todos</option></select>
            </label>
            <label class="filter-field"><span class="filter-label">Tipo</span>
              <select id="fTipo"><option value="">Todos</option><option>Consumo en Mesa</option><option>Para Llevar</option></select>
            </label>
            <label class="filter-field search-field"><span class="filter-label">Búsqueda</span>
              <div class="search-wrap"><span class="search-icon">🔍</span><input id="fQuery" type="text" placeholder="Buscar pedido..."/></div>
            </label>
          </div>

          <div class="tabla-wrap">
            <table class="tabla-pedidos">
              <thead>
                <tr>
                  <th><input id="chkAll" type="checkbox"/></th>
                  <th>#</th>
                  <th>Mesa</th>
                  <th>Artículos</th>
                  <th>Estado</th>
                  <th>Tiempo</th>
                  <th>Mesero</th>
                  <th>Total</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody id="tbodyPedidos"><!-- filas generadas por JS --></tbody>
            </table>
          </div>

          <div class="bulk-actions">
            <div class="bulk-left"><span id="countSeleccionados">0 pedidos seleccionados</span></div>
            <div class="bulk-right">
              <button class="btn-mini yellow" id="bulkPrep">Marcar en preparación</button>
              <button class="btn-mini green" id="bulkListo">Marcar listo</button>
            </div>
          </div>
        </div>
      </section>

      <!-- BLOQUE DETALLE DE PEDIDO (mejorado) -->
      <aside class="right-col">
        <div class="card stretch" id="detallePedidoCard">
          <div class="detalle-placeholder" id="detalleVacio">
            <div class="icono-detalle">🧾</div>
            <h2>Selecciona un Pedido</h2>
            <p>Haz clic en cualquier pedido de la lista para ver sus detalles</p>
          </div>

          <div class="detalle-content hidden" id="detalleLleno">
            <div class="detalle-head">
              <div>
                <div class="detalle-id">Pedido #<span id="detId"></span></div>
                <div class="detalle-mesa" id="detMesa"></div>
              </div>
              <div class="detalle-total" id="detTotal"></div>
            </div>

            <div class="detalle-info">
              <div><strong>Mesero:</strong> <span id="detMesero"></span></div>
              <div><strong>Estado:</strong> <span id="detEstado"></span></div>
              <div><strong>Hora:</strong> <span id="detHora"></span></div>
              <div><strong>Tiempo:</strong> <span id="detTiempo"></span></div>
              <div><strong>Tipo:</strong> <span id="detTipo"></span></div>
              <div><strong>Notas:</strong> <span id="detNotas"></span></div>
            </div>

            <div class="detalle-items">
              <h3>Artículos</h3>
              <ul id="detItems"></ul>
            </div>

            <div class="btn-strip">
              <button class="btn-mini yellow" id="btnDetPrep">Marcar en preparación</button>
              <button class="btn-mini green" id="btnDetListo">Marcar listo</button>
              <button class="btn-mini gray" id="btnDetEliminar">Eliminar</button>
            </div>
          </div>
        </div>
      </aside>
    </section>
  </main>
</div>

<!-- MODAL: Cambiar estado de mesa (SE MANTIENE) -->
<div class="modal-overlay hidden" id="modalMesa">
  <div class="modal-card">
    <h2>Cambiar estado de la mesa <span id="modalMesaNum"></span></h2>
    <p>Selecciona el estado actual:</p>
    <div class="modal-opciones">
      <button class="modal-opcion opcion-disponible" data-estado="Disponible">Disponible</button>
      <button class="modal-opcion opcion-ocupada" data-estado="Ocupada">Ocupada</button>
      <button class="modal-opcion opcion-reservada" data-estado="Reservada">Reservada</button>
    </div>
    <div class="modal-actions"><button class="btn-mini gray" id="btnCerrarModalMesa">Cerrar</button></div>
  </div>
</div>

<!-- MODAL PEDIDO (nuevo / editar mínimo) -->
<div class="modal-overlay hidden" id="modalPedido">
  <div class="modal-card" style="max-width:520px">
    <h2 id="mpTitulo">Nuevo pedido</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:14px">
      <label> Mesa
        <input id="mpMesa" placeholder="Mesa 1" style="border:1px solid #ccc;border-radius:6px;padding:8px"/>
      </label>
      <label> Mesero
        <input id="mpMesero" placeholder="Nombre" style="border:1px solid #ccc;border-radius:6px;padding:8px"/>
      </label>
      <label style="grid-column:1/3"> Artículos (separados por coma)
        <input id="mpArticulos" placeholder="Ej: Paella x2, Sangría x2" style="border:1px solid #ccc;border-radius:6px;padding:8px"/>
      </label>
      <label> Tipo
        <select id="mpTipo" style="border:1px solid #ccc;border-radius:6px;padding:8px">
          <option>Consumo en Mesa</option>
          <option>Para Llevar</option>
        </select>
      </label>
      <label> Total (Q)
        <input id="mpTotal" type="number" step="0.01" min="0" value="0" style="border:1px solid #ccc;border-radius:6px;padding:8px"/>
      </label>
      <label style="grid-column:1/3"> Notas
        <input id="mpNotas" placeholder="Observaciones" style="border:1px solid #ccc;border-radius:6px;padding:8px"/>
      </label>
    </div>
    <div class="modal-actions" style="justify-content:flex-end;gap:8px;margin-top:10px">
      <button class="btn-mini gray" id="mpCancelar">Cancelar</button>
      <button class="btn-mini green" id="mpGuardar">Guardar</button>
    </div>
  </div>
</div>

<script>
// =====================================
//  RELOJ EN VIVO (horaActual)
// =====================================
setInterval(()=>{
  const el=document.getElementById('horaActual');
  if(!el) return;
  const n=new Date();
  el.textContent=`${String(n.getHours()).padStart(2,'0')}:${String(n.getMinutes()).padStart(2,'0')}:${String(n.getSeconds()).padStart(2,'0')}`;
},1000);

// =====================================
//  Estado (localStorage DEMO)
// =====================================
const K='bonanzaPedidos';
const read = ()=> JSON.parse(localStorage.getItem(K)||'[]');
const write= (d)=> localStorage.setItem(K, JSON.stringify(d));
let pedidos = read();

// =====================================
//  Utilidades
// =====================================
const $  = (s,sc)=> (sc||document).querySelector(s);
const $$ = (s,sc)=> Array.from((sc||document).querySelectorAll(s));
const timeStr = (d)=> new Date(d).toLocaleTimeString('es-GT',{hour:'2-digit',minute:'2-digit'});
const humanize = (d)=>{
  const ms=Date.now()-new Date(d).getTime();
  const m=Math.max(0,Math.floor(ms/60000));
  if(m<1)  return 'recién creado';
  if(m===1) return 'hace 1 min';
  return `hace ${m} min`;
};
const badge = (estado)=>{
  let cls='badge-pend';
  if(estado==='En preparación') cls='badge-prep';
  if(estado==='Listo')          cls='badge-listo';
  return `<span class="badge ${cls}">${estado}</span>`;
};

// =====================================
//  Render tabla + KPIs + filtros
// =====================================
const tbody   = document.getElementById('tbodyPedidos');
const chkAll  = document.getElementById('chkAll');
const countSel= document.getElementById('countSeleccionados');
const fEstado = document.getElementById('fEstado');
const fMesero = document.getElementById('fMesero');
const fTipo   = document.getElementById('fTipo');
const fQuery  = document.getElementById('fQuery');

function refreshMeseros(){
  const set = new Set(pedidos.map(p=>p.mesero).filter(Boolean));
  const cur = fMesero.value;
  fMesero.innerHTML = '<option value="">Todos</option>' +
    Array.from(set).sort().map(m=>`<option>${m}</option>`).join('');
  fMesero.value = cur||'';
}

function applyFilters(list){
  let items=[...list];
  if(fEstado.value) items=items.filter(p=>p.estado===fEstado.value);
  if(fMesero.value) items=items.filter(p=>p.mesero===fMesero.value);
  if(fTipo.value)   items=items.filter(p=>p.tipo===fTipo.value);
  if(fQuery.value.trim()){
    const q=fQuery.value.trim().toLowerCase();
    items=items.filter(p=>
      (p.mesa||'').toLowerCase().includes(q) ||
      (p.articulos||'').toLowerCase().includes(q) ||
      (p.mesero||'').toLowerCase().includes(q) ||
      (p.id||'').toLowerCase().includes(q)
    );
  }
  return items;
}

function updateKPIs(){
  const activos = pedidos.length;
  const pend = pedidos.filter(p=>p.estado==='Pendiente').length;
  const prep = pedidos.filter(p=>p.estado==='En preparación').length;
  const listo= pedidos.filter(p=>p.estado==='Listo').length;
  $('#kpiActivos').textContent = activos;
  $('#kpiPend').textContent = pend;  $('#pillPend').textContent = pend;
  $('#kpiPrep').textContent = prep;  $('#pillPrep').textContent = prep;
  $('#kpiListo').textContent = listo;$('#pillListo').textContent = listo;
}

function rowHTML(p){
  return `<tr class="fila-pedido" data-id="${p.id}">
    <td><input type="checkbox"/></td>
    <td>#${p.id}</td>
    <td>${p.mesa||'—'}</td>
    <td>${p.articulos||'—'}</td>
    <td>${badge(p.estado)}</td>
    <td><div class="hora-t">${timeStr(p.creadoAt)}</div><div class="subt">${humanize(p.creadoAt)}</div></td>
    <td><div class="mesero-nombre">${p.mesero||'—'}</div></td>
    <td class="total-cell">Q${Number(p.total||0).toFixed(2)}</td>
    <td class="acciones-cell">
      <div class="row-actions">
        <button class="btn-mini yellow act-prep" title="Marcar en preparación">Prep</button>
        <button class="btn-mini green act-listo" title="Marcar listo">Listo</button>
        <button class="btn-mini gray act-del" title="Eliminar">✖</button>
      </div>
    </td>
  </tr>`;
}

function render(){
  refreshMeseros();
  updateKPIs();
  const items = applyFilters(pedidos).sort((a,b)=> new Date(b.creadoAt)-new Date(a.creadoAt));
  tbody.innerHTML = items.map(rowHTML).join('');
  wireRows();
}

function wireRows(){
  $$('.fila-pedido').forEach(tr=>{
    tr.addEventListener('click',(e)=>{
      if(e.target.closest('.row-actions') || e.target.tagName==='INPUT') return;
      const id = tr.dataset.id;
      const p  = pedidos.find(x=>x.id===id);
      if(!p) return;
      mostrarDetalle(p);
    });
    tr.querySelector('.act-prep').addEventListener('click',(e)=>{ e.stopPropagation(); cambiarEstado(tr.dataset.id,'En preparación'); });
    tr.querySelector('.act-listo').addEventListener('click',(e)=>{ e.stopPropagation(); cambiarEstado(tr.dataset.id,'Listo'); });
    tr.querySelector('.act-del').addEventListener('click',(e)=>{ e.stopPropagation(); eliminarPedido(tr.dataset.id); });
    tr.querySelector('input[type=checkbox]').addEventListener('change', actualizarSeleccionados);
  });
}

function actualizarSeleccionados(){
  const n = $$('.fila-pedido input[type=checkbox]:checked').length;
  countSel.textContent = `${n} pedidos seleccionados`;
}

chkAll.addEventListener('change',()=>{
  const on = chkAll.checked;
  $$('.fila-pedido input[type=checkbox]').forEach(c=> c.checked=on);
  actualizarSeleccionados();
});

// Bulk actions
$('#bulkPrep').addEventListener('click',()=>{
  const ids=selectedIds();
  if(!ids.length) return;
  ids.forEach(id=> cambiarEstado(id,'En preparación',true));
  write(pedidos); render();
  Swal.fire({toast:true,position:'top-end',timer:2000,showConfirmButton:false,icon:'success',title:'Actualizado'});
});
$('#bulkListo').addEventListener('click',()=>{
  const ids=selectedIds();
  if(!ids.length) return;
  ids.forEach(id=> cambiarEstado(id,'Listo',true));
  write(pedidos); render();
  Swal.fire({toast:true,position:'top-end',timer:2000,showConfirmButton:false,icon:'success',title:'Actualizado'});
});
function selectedIds(){ return $$('.fila-pedido input[type=checkbox]:checked').map(c=> c.closest('tr').dataset.id); }

// Cambiar estado / Eliminar / Detalle
function cambiarEstado(id, estado, silent){
  const p=pedidos.find(x=>x.id===id);
  if(!p) return;
  p.estado=estado;
  p.updatedAt=new Date().toISOString();
  write(pedidos);
  if(!silent){ render(); mostrarDetalle(p); }
}
async function eliminarPedido(id){
  const r=await Swal.fire({title:'¿Eliminar pedido?',text:'Esta acción no se puede deshacer',icon:'warning',showCancelButton:true,confirmButtonText:'Sí, eliminar',cancelButtonText:'Cancelar'});
  if(!r.isConfirmed) return;
  pedidos = pedidos.filter(x=>x.id!==id);
  write(pedidos); render(); limpiarDetalle();
}

// Detalle
const detVacio  = document.getElementById('detalleVacio');
const detLleno  = document.getElementById('detalleLleno');
const detId     = document.getElementById('detId');
const detMesa   = document.getElementById('detMesa');
const detTotal  = document.getElementById('detTotal');
const detMesero = document.getElementById('detMesero');
const detEstado = document.getElementById('detEstado');
const detHora   = document.getElementById('detHora');
const detTiempo = document.getElementById('detTiempo');
const detItems  = document.getElementById('detItems');
const detTipo   = document.getElementById('detTipo');
const detNotas  = document.getElementById('detNotas');

function mostrarDetalle(p){
  detId.textContent    = p.id;
  detMesa.textContent  = p.mesa||'—';
  detTotal.textContent = `Q${Number(p.total||0).toFixed(2)}`;
  detMesero.textContent= p.mesero||'—';
  detEstado.textContent= p.estado;
  detHora.textContent  = timeStr(p.creadoAt);
  detTiempo.textContent= humanize(p.creadoAt);
  detTipo.textContent  = p.tipo||'—';
  detNotas.textContent = p.notas||'—';
  detItems.innerHTML   = '';
  (p.articulos||'').split(',').map(s=>s.trim()).filter(Boolean).forEach(a=>{
    const li=document.createElement('li'); li.textContent=a; detItems.appendChild(li);
  });
  detVacio.classList.add('hidden'); detLleno.classList.remove('hidden');
}
function limpiarDetalle(){ detVacio.classList.remove('hidden'); detLleno.classList.add('hidden'); }

// Acciones desde panel detalle
$('#btnDetPrep').addEventListener('click',()=>{ const id=detId.textContent; if(!id) return; cambiarEstado(id,'En preparación'); });
$('#btnDetListo').addEventListener('click',()=>{ const id=detId.textContent; if(!id) return; cambiarEstado(id,'Listo'); });
$('#btnDetEliminar').addEventListener('click',()=>{ const id=detId.textContent; if(!id) return; eliminarPedido(id); });

// Nuevo Pedido (modal)
const mp = {
  wrap: $('#modalPedido'),
  titulo: $('#mpTitulo'),
  mesa: $('#mpMesa'),
  mesero: $('#mpMesero'),
  articulos: $('#mpArticulos'),
  tipo: $('#mpTipo'),
  total: $('#mpTotal'),
  notas: $('#mpNotas'),
  cancelar: $('#mpCancelar'),
  guardar: $('#mpGuardar')
};
$('#btnNuevoPedido').addEventListener('click', ()=> abrirModalPedido());
function abrirModalPedido(pref={}){
  mp.titulo.textContent='Nuevo pedido';
  mp.mesa.value   = pref.mesa||'';
  mp.mesero.value = '';
  mp.articulos.value='';
  mp.tipo.value   = 'Consumo en Mesa';
  mp.total.value  = '0';
  mp.notas.value  = '';
  mp.wrap.classList.remove('hidden');
  document.body.style.overflow='hidden';
  mp.mesa.focus();
}
function cerrarModalPedido(){
  mp.wrap.classList.add('hidden');
  document.body.style.overflow='';
}
mp.cancelar.addEventListener('click', cerrarModalPedido);
mp.wrap.addEventListener('click', (ev)=>{ if(ev.target===mp.wrap) cerrarModalPedido(); });
mp.guardar.addEventListener('click', ()=>{
  const id = String((pedidos.reduce((max,x)=> Math.max(max, parseInt(x.id,10)||0),0)+1)).padStart(3,'0');
  const mesa     = mp.mesa.value.trim()||'Mesa —';
  const mesero   = mp.mesero.value.trim()||'—';
  const articulos= mp.articulos.value.trim();
  const tipo     = mp.tipo.value;
  const total    = Number(mp.total.value||0);
  const notas    = mp.notas.value.trim();
  if(!articulos){ Swal.fire({icon:'error',title:'Artículos requeridos'}); return; }
  const now = new Date().toISOString();
  const pedido = { id, mesa, articulos, estado:'Pendiente', creadoAt: now, mesero, total, tipo, notas };
  pedidos.unshift(pedido); write(pedidos); render(); mostrarDetalle(pedido); cerrarModalPedido();
  Swal.fire({toast:true,position:'top-end',timer:2000,showConfirmButton:false,icon:'success',title:'Pedido agregado'});
});

// Export CSV
$('#btnExportar').addEventListener('click', ()=>{
  const items = applyFilters(pedidos);
  const headers=['id','mesa','articulos','estado','creadoAt','mesero','total','tipo','notas'];
  const rows = items.map(p=> headers.map(h=> (p[h]??'').toString().replaceAll('"','""')));
  const csv  = [headers.join(','), ...rows.map(r=> r.map(v=>`"${v}"`).join(','))].join('\n');
  const blob = new Blob([csv],{type:'text/csv;charset=utf-8;'});
  const url  = URL.createObjectURL(blob);
  const a    = document.createElement('a');
  a.href=url; a.download='pedidos_bonanza.csv'; a.click(); URL.revokeObjectURL(url);
});

// Filtros en vivo
[fEstado,fMesero,fTipo,fQuery].forEach(el=> el.addEventListener('input', render));

// Atajos
document.addEventListener('keydown',(e)=>{
  if((e.ctrlKey||e.metaKey) && e.key.toLowerCase()==='n'){ e.preventDefault(); abrirModalPedido(); }
});

// =====================================
//  MESAS (se mantiene el comportamiento base)
// =====================================
const mesasGrid = document.getElementById('mesasGrid');
const modal = document.getElementById('modalMesa');
const modalMesaNum = document.getElementById('modalMesaNum');
const btnCerrarModal = document.getElementById('btnCerrarModalMesa');
let mesaSeleccionadaBtn=null;

function abrirModalMesa(btnMesa){
  mesaSeleccionadaBtn=btnMesa;
  modalMesaNum.textContent='Mesa '+btnMesa.dataset.mesa;
  modal.classList.remove('hidden');
  document.body.style.overflow='hidden';
}
function cerrarModalMesa(){
  modal.classList.add('hidden');
  document.body.style.overflow='';
}
function eliminarMesaConfirm(mesaBtn){
  const mesaNum=mesaBtn.dataset.mesa||'???';
  Swal.fire({title:`¿Eliminar Mesa ${mesaNum}?`, text:'Esta acción no se puede deshacer.', icon:'warning', showCancelButton:true, confirmButtonText:'Sí, eliminar', cancelButtonText:'Cancelar'}).then(r=>{
    if(r.isConfirmed) mesaBtn.remove();
  });
}
function wireMesaEvents(mesaBtn){
  mesaBtn.addEventListener('click',(e)=>{
    if(e.target.classList.contains('mesa-delete-btn')) return;
    abrirModalMesa(mesaBtn);
  });
  const delBtn=mesaBtn.querySelector('.mesa-delete-btn');
  if(delBtn){
    delBtn.addEventListener('click',(e)=>{ e.stopPropagation(); eliminarMesaConfirm(mesaBtn); });
  }
}
$$('.mesa-card').forEach(wireMesaEvents);
btnCerrarModal.addEventListener('click', cerrarModalMesa);
modal.addEventListener('click', (ev)=>{ if(ev.target===modal) cerrarModalMesa(); });

// Cambiar visualmente y dataset cuando eligen estado en el modal
$$('.modal-opcion').forEach(op=>{
  op.addEventListener('click', ()=>{
    const est=op.dataset.estado;
    if(!mesaSeleccionadaBtn) return;
    mesaSeleccionadaBtn.classList.remove('disponible','ocupada','reservada');
    if(est==='Disponible') mesaSeleccionadaBtn.classList.add('disponible');
    if(est==='Ocupada')    mesaSeleccionadaBtn.classList.add('ocupada');
    if(est==='Reservada')  mesaSeleccionadaBtn.classList.add('reservada');
    mesaSeleccionadaBtn.querySelector('.mesa-estado-text').textContent=est;
    mesaSeleccionadaBtn.dataset.estado=est;
    // Persistimos a storage (bloque sync más abajo también lo hace)
    setTimeout(actualizarStoragePorDOM,0);
    cerrarModalMesa();
  });
});

const btnAgregarMesa=document.getElementById('btnAgregarMesa');
function getSiguienteNumeroMesa(){
  let maxNum=0;
  $$('.mesa-card').forEach(m=>{
    const n=parseInt(m.dataset.mesa,10);
    if(n>maxNum) maxNum=n;
  });
  return maxNum+1;
}
function crearMesaHTML(numMesa){
  const personas=Math.floor(Math.random()*5)+2;
  const pedidoId=String(numMesa).padStart(3,'0');
  const btn=document.createElement('button');
  btn.className='mesa-card disponible';
  btn.dataset.mesa=numMesa;
  btn.dataset.personas=personas;
  btn.dataset.estado='Disponible';
  btn.innerHTML=`<div class="mesa-info">
    <div class="mesa-top-row">
      <div class="mesa-nombre">Mesa ${numMesa}</div>
      <button class="mesa-delete-btn" title="Eliminar mesa">✖</button>
    </div>
    <div class="mesa-personas">${personas} personas</div>
    <div class="mesa-estado-text">Disponible</div>
    <div class="mesa-pedido-id">Pedido #${pedidoId}</div>
  </div>`;
  return btn;
}
btnAgregarMesa.addEventListener('click', ()=>{
  Swal.fire({title:'¿Agregar una nueva mesa?', icon:'question', showCancelButton:true, confirmButtonText:'Sí', cancelButtonText:'No'})
  .then((r)=>{
    if(r.isConfirmed){
      const nuevoNum=getSiguienteNumeroMesa();
      const nuevaMesa=crearMesaHTML(nuevoNum);
      mesasGrid.appendChild(nuevaMesa);
      wireMesaEvents(nuevaMesa);
      setTimeout(actualizarStoragePorDOM,0);
    }
  });
});

// =====================================
//  API pública para Carta_Platillo.php
// =====================================
window.agregarPedido = function(pedido){
  // pedido = { id?, mesa, articulos, estado?, mesero, total, tipo?, notas? }
  const id = pedido.id || String((pedidos.reduce((max,x)=> Math.max(max, parseInt(x.id,10)||0),0)+1)).padStart(3,'0');
  const now = new Date().toISOString();
  const p = {
    id,
    mesa: pedido.mesa||'Mesa —',
    articulos: pedido.articulos||'',
    estado: pedido.estado||'Pendiente',
    creadoAt: now,
    mesero: pedido.mesero||'—',
    total: Number(pedido.total||0),
    tipo: pedido.tipo||'Consumo en Mesa',
    notas: pedido.notas||''
  };
  pedidos.unshift(p); write(pedidos); render(); mostrarDetalle(p);
  Swal.fire({toast:true,position:'top-end',timer:2000,showConfirmButton:false,icon:'success',title:`Pedido #${p.id} agregado`});
};

// =====================================
//  SINCRONIZACIÓN DE MESAS con Reservas (localStorage)
// =====================================
const MK = 'bonanzaMesas';
function mesasRead(){
  try{ return JSON.parse(localStorage.getItem(MK) || '[]'); }
  catch { return []; }
}
function mesasWrite(arr){
  localStorage.setItem(MK, JSON.stringify(arr));
}

// Cargar estados guardados al entrar a Pedidos
function aplicarEstadoMesasDesdeStorage(){
  const data = mesasRead();
  // Si no hay registro aún, inicializar desde el DOM actual
  if(!data.length){
    const arr = $$('.mesa-card').map(btn=>({
      numero: parseInt(btn.dataset.mesa,10),
      estado: (btn.dataset.estado || 'Disponible')
    }));
    mesasWrite(arr);
    return;
  }
  // Aplicar storage -> DOM
  $$('.mesa-card').forEach(btn=>{
    const n = parseInt(btn.dataset.mesa,10);
    const m = data.find(x=> x.numero===n);
    if(!m) return;
    btn.classList.remove('disponible','ocupada','reservada');
    if(m.estado==='Disponible') btn.classList.add('disponible');
    if(m.estado==='Ocupada')    btn.classList.add('ocupada');
    if(m.estado==='Reservada')  btn.classList.add('reservada');
    btn.dataset.estado = m.estado;
    const t = btn.querySelector('.mesa-estado-text');
    if(t) t.textContent = m.estado;
  });
}

// Guardar DOM -> storage
function actualizarStoragePorDOM(){
  const arr = $$('.mesa-card').map(btn=>({
    numero: parseInt(btn.dataset.mesa,10),
    estado: btn.dataset.estado || 'Disponible'
  }));
  mesasWrite(arr);
}

// Reaplicar periódicamente (si cambia desde Reservas)
setInterval(aplicarEstadoMesasDesdeStorage, 15000);

// FIRST RENDER
aplicarEstadoMesasDesdeStorage(); // sincroniza al cargar
render();
</script>

</body>
</html>
