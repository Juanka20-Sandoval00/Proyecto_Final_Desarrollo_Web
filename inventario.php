<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bonanza | Inventario</title>
  <meta name="theme-color" content="#4E2A1A" />

  <!-- Tailwind (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Iconos (Lucide) -->
  <script type="module">
    import { createIcons, Boxes, Plus, Search, Pencil, Trash2, Warehouse, Package, ScanLine, DollarSign, Truck, Download, Upload, Activity, Settings2, Filter, Printer, History, Layers, CheckCircle2, AlertTriangle } from "https://cdn.skypack.dev/lucide@0.451.0";
    window.lucideIcons = { createIcons, Boxes, Plus, Search, Pencil, Trash2, Warehouse, Package, ScanLine, DollarSign, Truck, Download, Upload, Activity, Settings2, Filter, Printer, History, Layers, CheckCircle2, AlertTriangle };
    window.addEventListener('DOMContentLoaded', () => createIcons());
  </script>

  <style>
    :root{
      --bonanza-1:#4E2A1A; --bonanza-2:#6B3B23; --bonanza-3:#8A4B2A; --bonanza-4:#C88A45; --bonanza-cream:#F7EFE7; --bonanza-ink:#1E1B16; --ring:#E6D3BE;
    }
    body{ background: radial-gradient(1200px 800px at 10% 0%, #F7EFE7 0%, #EFE6DC 40%, #E6D3BE 100%); }
    .hover-card{ transition: transform .15s ease, box-shadow .2s ease; }
    .hover-card:hover{ transform: translateY(-3px); box-shadow: 0 10px 30px rgba(78,42,26,.18); }
    .focus-bonanza:focus{ outline: none; box-shadow: 0 0 0 4px var(--ring); }
    ::-webkit-scrollbar{ width:10px; height:10px; }
    ::-webkit-scrollbar-thumb{ background: linear-gradient(180deg, var(--bonanza-3), var(--bonanza-1)); border-radius:999px; }
    ::-webkit-scrollbar-track{ background:#efe6dc; }
    .badge{ font-weight:600; border:1px solid rgba(0,0,0,.08); padding:.25rem .5rem; border-radius:999px; font-size: .75rem; }
    .badge-stocklow{ background:#FEF2F2; color:#7c1919; border-color:#F5C2C2; }
    .badge-stockok{ background:#E8F7EF; color:#256C3B; border-color:#BFE5CD; }
    .badge-categoria{ background:#FFF7E6; color:#7a5205; border-color:#E9D5A1; }
    .chip{ border:1px solid rgba(0,0,0,.06); padding:.25rem .5rem; border-radius:999px; background:white; }
    @media print{ #navbar, #acciones, #filtros, #btnsExport { display:none!important; } body { background:white; } }
  </style>
</head>
<body class="min-h-screen text-[var(--bonanza-ink)]">
  <!-- NAV -->
  <header id="navbar" class="sticky top-0 z-40 backdrop-blur supports-[backdrop-filter]:bg-white/70 bg-white/90 border-b border-[rgba(0,0,0,.06)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-3">
      <div class="h-10 w-10 rounded-xl bg-[var(--bonanza-1)] flex items-center justify-center text-white font-black">B</div>
      <div>
        <h1 class="text-lg font-extrabold tracking-tight">Bonanza — Inventario</h1>
        <p class="text-xs text-neutral-600 -mt-0.5">Catálogo, existencias, movimientos (Kardex)</p>
      </div>
      <div class="ml-auto flex items-center gap-2">
        <div class="relative">
          <input id="searchInput" type="search" placeholder="Buscar por código, nombre o categoría" class="focus-bonanza w-[240px] md:w-[420px] rounded-xl border border-neutral-300 bg-white/60 px-10 py-2 text-sm" />
          <i data-lucide="search" class="absolute left-3 top-2.5 h-5 w-5 text-neutral-500"></i>
        </div>
        <button id="btnNuevo" class="inline-flex items-center gap-2 rounded-xl bg-[var(--bonanza-1)] text-white px-4 py-2 text-sm font-semibold hover:opacity-95 active:scale-[.98]">
          <i data-lucide="plus" class="h-4 w-4"></i>
          Nuevo producto
        </button>
      </div>
    </div>
  </header>

  <!-- CONTENIDO -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- KPIs -->
    <section id="kpis" class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">SKUs</p>
        <p id="kpiSkus" class="text-2xl font-extrabold mt-1">0</p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Valor inventario</p>
        <p id="kpiValor" class="text-2xl font-extrabold mt-1">Q 0.00</p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Bajo stock</p>
        <p class="text-2xl font-extrabold mt-1"><span id="kpiBajo">0</span></p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Movimientos hoy</p>
        <p id="kpiMovs" class="text-2xl font-extrabold mt-1">0</p>
      </div>
    </section>

    <!-- Acciones rápidas -->
    <section id="acciones" class="grid grid-cols-2 md:grid-cols-6 gap-2 mb-6">
      <button id="btnIngreso" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="truck" class="h-5 w-5"></i> Ingreso</div>
        <p class="text-xs text-neutral-600 mt-1">Compra o ajuste +</p>
      </button>
      <button id="btnSalida" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="package" class="h-5 w-5"></i> Salida</div>
        <p class="text-xs text-neutral-600 mt-1">Consumo o merma</p>
      </button>
      <button id="btnAjuste" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="settings-2" class="h-5 w-5"></i> Ajuste</div>
        <p class="text-xs text-neutral-600 mt-1">Inventario físico</p>
      </button>
      <button id="btnImport" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="upload" class="h-5 w-5"></i> Importar CSV</div>
        <p class="text-xs text-neutral-600 mt-1">Carga masiva</p>
      </button>
      <button id="btnExport" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="download" class="h-5 w-5"></i> Exportar CSV</div>
        <p class="text-xs text-neutral-600 mt-1">Catálogo y existencias</p>
      </button>
      <button id="btnImprimir" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="printer" class="h-5 w-5"></i> Imprimir</div>
        <p class="text-xs text-neutral-600 mt-1">Resumen</p>
      </button>
    </section>

    <!-- Filtros -->
    <section id="filtros" class="flex flex-col md:flex-row gap-2 md:items-center md:justify-between mb-3">
      <div class="flex flex-wrap gap-2 items-center">
        <select id="fCategoria" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Todas las categorías</option>
        </select>
        <select id="fEstado" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Todos</option>
          <option value="activo">Activos</option>
          <option value="inactivo">Inactivos</option>
        </select>
        <select id="fStock" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Stock (todos)</option>
          <option value="bajo">Bajo stock</option>
          <option value="ok">Suficiente</option>
          <option value="cero">Sin existencias</option>
        </select>
        <select id="ordenarPor" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="nombre">Ordenar por Nombre</option>
          <option value="codigo">Ordenar por Código</option>
          <option value="stock">Ordenar por Stock</option>
          <option value="valor">Ordenar por Valor</option>
        </select>
      </div>
      <div class="flex gap-2 items-center text-xs">
        <span class="chip" id="chipTotal">Total: 0</span>
        <span class="chip" id="chipBajo">Bajo: 0</span>
        <span class="chip" id="chipCero">Cero: 0</span>
      </div>
    </section>

    <!-- Grid productos -->
    <section id="gridProductos" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Cards renderizadas por JS -->
    </section>

    <!-- Reporte imprimible -->
    <section id="printArea" class="hidden mt-8 bg-white p-6 border rounded-2xl">
      <h2 class="text-xl font-extrabold">Inventario — Resumen imprimible</h2>
      <div id="printResumen" class="text-sm text-neutral-700 mt-2"></div>
      <div id="printTabla" class="mt-4 overflow-x-auto"></div>
    </section>
  </main>

  <!-- Modal Producto -->
  <dialog id="dlgProducto" class="backdrop:bg-black/40 rounded-2xl w-full max-w-2xl p-0 border">
    <form id="frmProducto" method="dialog">
      <header class="px-5 pt-5">
        <h3 id="dlgProdTitulo" class="text-lg font-extrabold">Nuevo producto</h3>
        <p class="text-xs text-neutral-600 -mt-0.5">Completa los datos base</p>
      </header>
      <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div>
          <label class="text-xs font-semibold">Código</label>
          <input id="pCodigo" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: ALI-0001" />
        </div>
        <div>
          <label class="text-xs font-semibold">Nombre</label>
          <input id="pNombre" required class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Café molido 500g" />
        </div>
        <div>
          <label class="text-xs font-semibold">Categoría</label>
          <input id="pCategoria" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Alimentos y Bebidas" />
        </div>
        <div>
          <label class="text-xs font-semibold">Unidad</label>
          <select id="pUnidad" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
            <option value="und">Unidad (und)</option>
            <option value="kg">Kilogramo (kg)</option>
            <option value="lb">Libra (lb)</option>
            <option value="lt">Litro (lt)</option>
            <option value="paq">Paquete (paq)</option>
            <option value="pz">Pieza (pz)</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold">Costo (Q)</label>
          <input id="pCosto" type="number" min="0" step="0.01" value="0" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Precio (Q)</label>
          <input id="pPrecio" type="number" min="0" step="0.01" value="0" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Stock actual</label>
          <input id="pStock" type="number" min="0" step="0.0001" value="0" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Stock mínimo</label>
          <input id="pMin" type="number" min="0" step="0.0001" value="0" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Ubicación</label>
          <input id="pUbicacion" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Bodega A / Estante 2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Estado</label>
          <select id="pEstado" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
            <option value="activo" selected>Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label class="text-xs font-semibold">Notas</label>
          <textarea id="pNotas" rows="2" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Proveedor, caducidad, lote, etc."></textarea>
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgProducto').close()">Cancelar</button>
        <button class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Guardar</button>
      </footer>
    </form>
  </dialog>

  <!-- Modal Movimiento (Kardex) -->
  <dialog id="dlgMov" class="backdrop:bg-black/40 rounded-2xl w-full max-w-xl p-0 border">
    <form id="frmMov" method="dialog">
      <header class="px-5 pt-5">
        <h3 id="dlgMovTitulo" class="text-lg font-extrabold">Nuevo movimiento</h3>
        <p class="text-xs text-neutral-600 -mt-0.5">Afecta existencias y crea registro Kardex</p>
      </header>
      <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div>
          <label class="text-xs font-semibold">Producto</label>
          <select id="mProducto" class="focus-bonanza w-full rounded-xl border px-3 py-2"></select>
        </div>
        <div>
          <label class="text-xs font-semibold">Tipo</label>
          <select id="mTipo" class="focus-bonanza w-full rounded-xl border px-3 py-2">
            <option value="ingreso">Ingreso</option>
            <option value="salida">Salida</option>
            <option value="ajuste+">Ajuste +</option>
            <option value="ajuste-">Ajuste −</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold">Cantidad</label>
          <input id="mCantidad" type="number" step="0.0001" min="0.0001" value="1" class="focus-bonanza w-full rounded-xl border px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Costo (opcional)</label>
          <input id="mCosto" type="number" step="0.01" min="0" value="0" class="focus-bonanza w-full rounded-xl border px-3 py-2" />
        </div>
        <div class="md:col-span-2">
          <label class="text-xs font-semibold">Concepto / Referencia</label>
          <input id="mConcepto" class="focus-bonanza w-full rounded-xl border px-3 py-2" placeholder="OC-123, Merma cocina, etc." />
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgMov').close()">Cancelar</button>
        <button class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Guardar</button>
      </footer>
    </form>
  </dialog>

  <!-- Template Card Producto -->
  <template id="tplCard">
    <article class="hover-card rounded-2xl p-4 bg-white/90 border flex flex-col">
      <div class="flex items-start gap-3">
        <div class="shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center text-white font-extrabold text-lg"></div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <h4 class="font-extrabold truncate max-w-[220px]"></h4>
            <span class="badge categoria"></span>
            <span class="badge stock"></span>
          </div>
          <div class="flex flex-wrap items-center gap-3 mt-1 text-sm text-neutral-700">
            <span class="inline-flex items-center gap-1"><i data-lucide="scan-line" class="h-4 w-4"></i><span class="codigo"></span></span>
            <span class="inline-flex items-center gap-1"><i data-lucide="warehouse" class="h-4 w-4"></i><span class="ubicacion"></span></span>
          </div>
        </div>
        <div class="ml-auto">
          <button class="btnMenu p-1 rounded-lg hover:bg-neutral-100"><i data-lucide="history" class="h-5 w-5"></i></button>
        </div>
      </div>
      <div class="mt-3 flex items-center justify-between text-sm">
        <div class="flex items-center gap-2 text-neutral-800">
          <i data-lucide="layers" class="h-4 w-4"></i>
          <span class="cantidad font-semibold"></span> <span class="unidad text-neutral-600"></span>
          <span class="ml-2">·</span>
          <i data-lucide="dollar-sign" class="h-4 w-4"></i>
          <span class="precio font-semibold"></span>
        </div>
        <div class="acciones hidden md:flex items-center gap-1">
          <button class="btnAjuste text-xs rounded-lg px-2 py-1 border">Movimiento</button>
          <button class="btnEditar text-xs rounded-lg px-2 py-1 border">Editar</button>
          <button class="btnEliminar text-xs rounded-lg px-2 py-1 border">Eliminar</button>
        </div>
      </div>
    </article>
  </template>

  <script>
    // ====== Storage ======
    const KEY='bonanzaInventario';
    const read = ()=> JSON.parse(localStorage.getItem(KEY)||'[]');
    const write = (d)=> localStorage.setItem(KEY, JSON.stringify(d));
    const nowISO = ()=> new Date().toISOString();

    // ====== Estado ======
    let productos = read();
    if (!productos.length){
      productos = [
        {id:crypto.randomUUID(), codigo:'ALI-0001', nombre:'Café molido 500g', categoria:'Alimentos y Bebidas', unidad:'paq', costo:28.50, precio:42.00, stock:24, min:6, ubicacion:'Bodega A / Est. 1', estado:'activo', notas:'Lote 1025 cad. 2026-05-01', createdAt:nowISO(), updatedAt:nowISO(), movs:[]},
        {id:crypto.randomUUID(), codigo:'COC-0003', nombre:'Cuchillo chef 8"', categoria:'Cocina', unidad:'pz', costo:95.00, precio:150.00, stock:4, min:3, ubicacion:'Cocina / Cajón 2', estado:'activo', notas:'Acero inoxidable', createdAt:nowISO(), updatedAt:nowISO(), movs:[]},
        {id:crypto.randomUUID(), codigo:'LIM-0010', nombre:'Detergente multiusos 1L', categoria:'Limpieza', unidad:'lt', costo:12.75, precio:22.00, stock:0, min:5, ubicacion:'Bodega B / Est. 3', estado:'activo', notas:'', createdAt:nowISO(), updatedAt:nowISO(), movs:[]},
        {id:crypto.randomUUID(), codigo:'BEB-0021', nombre:'Jugo de naranja 330ml', categoria:'Alimentos y Bebidas', unidad:'und', costo:3.50, precio:8.00, stock:120, min:40, ubicacion:'Cámara 1 / Rep. 4', estado:'activo', notas:'', createdAt:nowISO(), updatedAt:nowISO(), movs:[]},
        {id:crypto.randomUUID(), codigo:'INS-0007', nombre:'Guantes nitrilo (caja 100)', categoria:'Insumos', unidad:'caja', costo:45.00, precio:80.00, stock:8, min:4, ubicacion:'Bodega C / Est. 2', estado:'activo', notas:'Talla M', createdAt:nowISO(), updatedAt:nowISO(), movs:[]}
      ];
      write(productos);
    }

    // ====== DOM refs ======
    const grid = document.getElementById('gridProductos');
    const tpl = document.getElementById('tplCard');
    const searchInput = document.getElementById('searchInput');
    const fCategoria = document.getElementById('fCategoria');
    const fEstado = document.getElementById('fEstado');
    const fStock = document.getElementById('fStock');
    const ordenarPor = document.getElementById('ordenarPor');

    const kpiSkus = document.getElementById('kpiSkus');
    const kpiValor = document.getElementById('kpiValor');
    const kpiBajo = document.getElementById('kpiBajo');
    const kpiMovs = document.getElementById('kpiMovs');

    const chipTotal = document.getElementById('chipTotal');
    const chipBajo = document.getElementById('chipBajo');
    const chipCero = document.getElementById('chipCero');

    const btnNuevo = document.getElementById('btnNuevo');
    const btnIngreso = document.getElementById('btnIngreso');
    const btnSalida = document.getElementById('btnSalida');
    const btnAjuste = document.getElementById('btnAjuste');
    const btnImport = document.getElementById('btnImport');
    const btnExport = document.getElementById('btnExport');
    const btnImprimir = document.getElementById('btnImprimir');

    const dlgProducto = document.getElementById('dlgProducto');
    const frmProducto = document.getElementById('frmProducto');
    const dlgProdTitulo = document.getElementById('dlgProdTitulo');
    const pCodigo = document.getElementById('pCodigo');
    const pNombre = document.getElementById('pNombre');
    const pCategoria = document.getElementById('pCategoria');
    const pUnidad = document.getElementById('pUnidad');
    const pCosto = document.getElementById('pCosto');
    const pPrecio = document.getElementById('pPrecio');
    const pStock = document.getElementById('pStock');
    const pMin = document.getElementById('pMin');
    const pUbicacion = document.getElementById('pUbicacion');
    const pEstado = document.getElementById('pEstado');
    const pNotas = document.getElementById('pNotas');

    const dlgMov = document.getElementById('dlgMov');
    const frmMov = document.getElementById('frmMov');
    const dlgMovTitulo = document.getElementById('dlgMovTitulo');
    const mProducto = document.getElementById('mProducto');
    const mTipo = document.getElementById('mTipo');
    const mCantidad = document.getElementById('mCantidad');
    const mCosto = document.getElementById('mCosto');
    const mConcepto = document.getElementById('mConcepto');

    let editId = null;

    // ====== Utils ======
    const qtz = (n) => `Q ${Number(n||0).toLocaleString('es-GT',{minimumFractionDigits:2, maximumFractionDigits:2})}`;
    const toast = (title, icon='success') => Swal.fire({ toast:true, position:'top-end', timer:2200, showConfirmButton:false, icon, title });
    const confirm = (title, text) => Swal.fire({ icon:'warning', title, text, showCancelButton:true, confirmButtonText:'Sí, continuar', cancelButtonText:'Cancelar', confirmButtonColor:'#4E2A1A' });

    const avatarColor = (seed)=>{ const colors=['#4E2A1A','#6B3B23','#8A4B2A','#C88A45']; let h=0; for(let i=0;i<seed.length;i++) h=(h*31+seed.charCodeAt(i))&0xffffffff; return colors[Math.abs(h)%colors.length]; };
    const formatDate = (iso)=> new Date(iso).toLocaleString('es-GT');

    const stockBadge = (p)=>{
      if (p.stock<=0) return {cls:'badge badge-stocklow', text:'Sin stock', icon:'alert-triangle'};
      if (p.stock<=p.min) return {cls:'badge badge-stocklow', text:'Bajo stock', icon:'alert-triangle'};
      return {cls:'badge badge-stockok', text:'OK', icon:'check-circle-2'};
    };

    function refreshCategorias(){
      const cats = Array.from(new Set(productos.map(p=>p.categoria).filter(Boolean))).sort();
      fCategoria.innerHTML = '<option value="">Todas las categorías</option>' + cats.map(c=>`<option>${c}</option>`).join('');
    }

    function fillProductoSelect(){
      mProducto.innerHTML = productos.filter(p=>p.estado==='activo').map(p=>`<option value="${p.id}">${p.codigo||''} ${p.nombre}</option>`).join('');
    }

    // ====== Render ======
    function render(){
      // KPIs
      kpiSkus.textContent = productos.length;
      const valor = productos.reduce((a,p)=> a + Number(p.costo||0)*Number(p.stock||0), 0);
      kpiValor.textContent = qtz(valor);
      const bajo = productos.filter(p=> p.stock<=p.min).length;
      const cero = productos.filter(p=> p.stock<=0).length;
      kpiBajo.textContent = bajo;
      chipTotal.textContent = 'Total: '+productos.length; chipBajo.textContent = 'Bajo: '+bajo; chipCero.textContent = 'Cero: '+cero;

      // Movimientos de hoy
      const hoy = new Date(); hoy.setHours(0,0,0,0);
      const movsHoy = productos.flatMap(p=> p.movs||[]).filter(m=> new Date(m.createdAt)>=hoy).length;
      kpiMovs.textContent = movsHoy;

      // filtros/búsqueda
      let items = [...productos];
      const q = searchInput.value.trim().toLowerCase();
      if (q) items = items.filter(p => (p.nombre||'').toLowerCase().includes(q) || (p.codigo||'').toLowerCase().includes(q) || (p.categoria||'').toLowerCase().includes(q));
      if (fCategoria.value) items = items.filter(p => p.categoria===fCategoria.value);
      if (fEstado.value) items = items.filter(p => p.estado===fEstado.value);
      if (fStock.value==='bajo') items = items.filter(p => p.stock>0 && p.stock<=p.min);
      if (fStock.value==='ok') items = items.filter(p => p.stock>p.min);
      if (fStock.value==='cero') items = items.filter(p => p.stock<=0);

      switch (ordenarPor.value){
        case 'codigo': items.sort((a,b)=> (a.codigo||'').localeCompare(b.codigo||'', 'es')); break;
        case 'stock': items.sort((a,b)=> b.stock-a.stock); break;
        case 'valor': items.sort((a,b)=> (b.costo*b.stock)-(a.costo*a.stock)); break;
        default: items.sort((a,b)=> a.nombre.localeCompare(b.nombre,'es')); break;
      }

      // pintar
      grid.innerHTML='';
      const frag = document.createDocumentFragment();
      for (const p of items){
        const node = tpl.content.cloneNode(true);
        const card = node.querySelector('article');
        const av = node.querySelector('div.w-12');
        av.style.background = avatarColor(p.nombre);
        av.textContent = (p.nombre.split(' ').map(x=>x[0]).slice(0,2).join('')||'PR').toUpperCase();
        node.querySelector('h4').textContent = p.nombre;
        const bc = node.querySelector('.categoria'); bc.className='badge categoria badge-categoria'; bc.textContent = p.categoria||'—';
        const sb = stockBadge(p); const bs = node.querySelector('.stock'); bs.className = sb.cls; bs.textContent = sb.text;
        node.querySelector('.codigo').textContent = p.codigo||'—';
        node.querySelector('.ubicacion').textContent = p.ubicacion||'—';
        node.querySelector('.cantidad').textContent = (p.stock??0);
        node.querySelector('.unidad').textContent = p.unidad||'und';
        node.querySelector('.precio').textContent = qtz(p.precio||0);

        // Acciones
        node.querySelector('.btnEditar').addEventListener('click', ()=> editarProducto(p.id));
        node.querySelector('.btnEliminar').addEventListener('click', ()=> eliminarProducto(p.id));
        node.querySelector('.btnAjuste').addEventListener('click', ()=> abrirMov(null, p.id));
        node.querySelector('.btnMenu').addEventListener('click', ()=> verHistorial(p.id));

        frag.appendChild(node);
      }
      grid.appendChild(frag);

      refreshCategorias();
      fillProductoSelect();
    }

    // ====== CRUD Producto ======
    function limpiarForm(){ frmProducto.reset(); pUnidad.value='und'; pEstado.value='activo'; pCosto.value=0; pPrecio.value=0; pStock.value=0; pMin.value=0; }

    function abrirNuevo(){ editId=null; limpiarForm(); dlgProdTitulo.textContent='Nuevo producto'; dlgProducto.showModal(); setTimeout(()=> pNombre.focus(), 0); }

    function editarProducto(id){
      const p = productos.find(x=>x.id===id); if(!p) return;
      editId=id; dlgProdTitulo.textContent='Editar producto';
      pCodigo.value=p.codigo||''; pNombre.value=p.nombre||''; pCategoria.value=p.categoria||''; pUnidad.value=p.unidad||'und';
      pCosto.value=p.costo||0; pPrecio.value=p.precio||0; pStock.value=p.stock||0; pMin.value=p.min||0; pUbicacion.value=p.ubicacion||'';
      pEstado.value=p.estado||'activo'; pNotas.value=p.notas||'';
      dlgProducto.showModal();
    }

    async function eliminarProducto(id){
      const r = await confirm('Eliminar producto','Esta acción no se puede deshacer.'); if(!r.isConfirmed) return;
      productos = productos.filter(p=>p.id!==id); write(productos); toast('Producto eliminado'); render();
    }

    frmProducto.addEventListener('submit',(e)=>{
      e.preventDefault();
      const data = {
        codigo: pCodigo.value.trim(), nombre: pNombre.value.trim(), categoria: pCategoria.value.trim(), unidad: pUnidad.value,
        costo: Number(pCosto.value)||0, precio: Number(pPrecio.value)||0, stock: Number(pStock.value)||0, min: Number(pMin.value)||0,
        ubicacion: pUbicacion.value.trim(), estado: pEstado.value, notas: pNotas.value.trim()
      };
      if(!data.nombre){ toast('El nombre es obligatorio','error'); return; }
      if(editId){ const p = productos.find(x=>x.id===editId); if(!p) return; Object.assign(p, data, {updatedAt:nowISO()}); toast('Producto actualizado'); }
      else { productos.push({ id:crypto.randomUUID(), ...data, createdAt:nowISO(), updatedAt:nowISO(), movs:[] }); toast('Producto creado'); }
      write(productos); dlgProducto.close(); render();
    });

    // ====== Movimientos (Kardex) ======
    function abrirMov(tipoPreset, preselectId){
      dlgMovTitulo.textContent='Nuevo movimiento';
      fillProductoSelect();
      mProducto.value = preselectId || (mProducto.options[0]?.value||'');
      mTipo.value = tipoPreset || 'ingreso'; mCantidad.value = 1; mCosto.value = 0; mConcepto.value='';
      dlgMov.showModal(); setTimeout(()=> mCantidad.focus(), 0);
    }

    btnIngreso.addEventListener('click', ()=> abrirMov('ingreso'));
    btnSalida.addEventListener('click', ()=> abrirMov('salida'));
    btnAjuste.addEventListener('click', ()=> abrirMov('ajuste+'));

    function aplicarMovimiento(p, mov){
      const q = Number(mov.cantidad);
      switch(mov.tipo){
        case 'ingreso': p.stock += q; if (mov.costo>0) p.costo = Number(mov.costo); break;
        case 'salida': p.stock -= q; break;
        case 'ajuste+': p.stock += q; break;
        case 'ajuste-': p.stock -= q; break;
      }
      if (p.stock<0) p.stock=0; // evitar negativos en esta demo
    }

    frmMov.addEventListener('submit',(e)=>{
      e.preventDefault();
      const p = productos.find(x=>x.id===mProducto.value); if(!p) return;
      const mov = { id:crypto.randomUUID(), tipo:mTipo.value, cantidad:Number(mCantidad.value)||0, costo:Number(mCosto.value)||0, concepto:mConcepto.value.trim(), createdAt:nowISO() };
      if (mov.cantidad<=0) { toast('Cantidad inválida','error'); return; }
      aplicarMovimiento(p, mov); p.updatedAt=nowISO(); p.movs.push(mov); write(productos); dlgMov.close(); toast('Movimiento registrado'); render();
    });

    function verHistorial(id){
      const p = productos.find(x=>x.id===id); if(!p) return;
      const rows = (p.movs||[]).slice().reverse().map(m=>`<tr><td>${formatDate(m.createdAt)}</td><td>${m.tipo}</td><td class='text-right'>${m.cantidad}</td><td class='text-right'>${qtz(m.costo||0)}</td><td>${m.concepto||'—'}</td></tr>`).join('');
      Swal.fire({ width:680, title: p.nombre, html:`<div style='text-align:left;font-size:13px'>
        <p><b>Código:</b> ${p.codigo||'—'} · <b>Categoría:</b> ${p.categoria||'—'} · <b>Stock:</b> ${p.stock} ${p.unidad||''}</p>
        <p><b>Costo:</b> ${qtz(p.costo||0)} · <b>Precio:</b> ${qtz(p.precio||0)} · <b>Ubicación:</b> ${p.ubicacion||'—'}</p>
        <div class='overflow-x-auto mt-2'><table class='min-w-full'>
          <thead><tr><th style='text-align:left'>Fecha</th><th style='text-align:left'>Tipo</th><th style='text-align:right'>Cant.</th><th style='text-align:right'>Costo</th><th style='text-align:left'>Concepto</th></tr></thead>
          <tbody>${rows||'<tr><td colspan=5>No hay movimientos</td></tr>'}</tbody>
        </table></div>
      </div>`, confirmButtonText:'Cerrar', confirmButtonColor:'#4E2A1A' });
    }

    // ====== Import / Export / Print ======
    function exportCSV(){
      const headers = ['id','codigo','nombre','categoria','unidad','costo','precio','stock','min','ubicacion','estado','notas','createdAt','updatedAt'];
      const rows = productos.map(p=> headers.map(h => (p[h] ?? '').toString().replaceAll('"','""')));
      const csv = [headers.join(','), ...rows.map(r => r.map(v=>`"${v}`+`"`).join(','))].join('\n');
      const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'}); const url = URL.createObjectURL(blob);
      const a = document.createElement('a'); a.href=url; a.download='inventario_bonanza.csv'; a.click(); URL.revokeObjectURL(url); toast('CSV exportado');
    }

    async function importCSV(){
      const { value:file } = await Swal.fire({ title:'Importar CSV', input:'file', inputAttributes:{ accept:'.csv' }, confirmButtonText:'Cargar', showCancelButton:true, confirmButtonColor:'#4E2A1A' });
      if(!file) return; const text = await file.text();
      const lines = text.split(/\r?\n/).filter(x=>x.trim().length);
      const headers = lines.shift().split(',').map(h=>h.replaceAll('"','').trim());
      for (const line of lines){
        const cols = line.match(/((?:\"[^\"]*\")|[^,])+/g)?.map(x=> x.replaceAll(/^\"|\"$/g,'').replaceAll('""','"')) || [];
        const obj = {}; headers.forEach((h,i)=> obj[h]=cols[i]);
        // Mapear y normalizar
        const p = {
          id: obj.id || crypto.randomUUID(), codigo: obj.codigo||'', nombre: obj.nombre||'', categoria: obj.categoria||'', unidad: obj.unidad||'und',
          costo: Number(obj.costo)||0, precio: Number(obj.precio)||0, stock: Number(obj.stock)||0, min: Number(obj.min)||0,
          ubicacion: obj.ubicacion||'', estado: obj.estado||'activo', notas: obj.notas||'', createdAt: obj.createdAt||nowISO(), updatedAt: nowISO(), movs: []
        };
        const exists = productos.find(x=>x.id===p.id || (p.codigo && x.codigo===p.codigo));
        if (exists) Object.assign(exists, p); else productos.push(p);
      }
      write(productos); toast('Importación completada'); render();
    }

    function imprimir(){
      const resumen = document.getElementById('printResumen');
      const tabla = document.getElementById('printTabla');
      const valor = productos.reduce((a,p)=> a + Number(p.costo||0)*Number(p.stock||0), 0);
      const bajo = productos.filter(p=> p.stock<=p.min && p.stock>0).length;
      const cero = productos.filter(p=> p.stock<=0).length;
      resumen.innerHTML = `
        <p>Fecha: <b>${new Date().toLocaleString('es-GT')}</b></p>
        <p>SKUs: <b>${productos.length}</b> · Valor: <b>${qtz(valor)}</b> · Bajo: <b>${bajo}</b> · Sin stock: <b>${cero}</b></p>`;
      const rows = productos.slice().sort((a,b)=> a.categoria.localeCompare(b.categoria,'es') || a.nombre.localeCompare(b.nombre,'es'))
        .map(p=>`<tr><td>${p.categoria||'—'}</td><td>${p.codigo||'—'}</td><td>${p.nombre}</td><td style='text-align:right'>${p.stock}</td><td>${p.unidad||''}</td><td style='text-align:right'>${qtz(p.costo)}</td><td style='text-align:right'>${qtz(p.precio)}</td><td>${p.ubicacion||'—'}</td></tr>`).join('');
      tabla.innerHTML = `<div class='overflow-x-auto'><table class='min-w-full text-sm'><thead><tr><th>Categoría</th><th>Código</th><th>Producto</th><th>Stock</th><th>Und</th><th>Costo</th><th>Precio</th><th>Ubicación</th></tr></thead><tbody>${rows}</tbody></table></div>`;
      document.getElementById('printArea').classList.remove('hidden');
      window.print();
    }

    // ====== Eventos ======
    btnNuevo.addEventListener('click', abrirNuevo);
    btnIngreso.addEventListener('click', ()=> abrirMov('ingreso'));
    btnSalida.addEventListener('click', ()=> abrirMov('salida'));
    btnAjuste.addEventListener('click', ()=> abrirMov('ajuste+'));
    btnExport.addEventListener('click', exportCSV);
    btnImport.addEventListener('click', importCSV);
    btnImprimir.addEventListener('click', imprimir);

    ;[searchInput, fCategoria, fEstado, fStock, ordenarPor].forEach(el=> el.addEventListener('input', render));

    document.addEventListener('keydown',(e)=>{
      if (e.key==='n' && (e.ctrlKey||e.metaKey)){ e.preventDefault(); abrirNuevo(); }
      if (e.key==='/' && !e.ctrlKey && !e.metaKey){ e.preventDefault(); searchInput.focus(); }
    });

    // Primera carga
    render();
  </script>
</body>
</html>
