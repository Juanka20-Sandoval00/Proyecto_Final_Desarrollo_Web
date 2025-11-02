<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bonanza | Caja</title>
  <meta name="theme-color" content="#4E2A1A" />

  <!-- Tailwind (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Iconos (Lucide) -->
  <script type="module">
    import { createIcons, Wallet, Banknote, ArrowDownCircle, ArrowUpCircle, FileText, Plus, Calculator, Printer, History, Upload, Lock, Unlock, Search } from "https://cdn.skypack.dev/lucide@0.451.0";
    window.lucideIcons = { createIcons, Wallet, Banknote, ArrowDownCircle, ArrowUpCircle, FileText, Plus, Calculator, Printer, History, Upload, Lock, Unlock, Search };
    window.addEventListener('DOMContentLoaded', () => createIcons());
  </script>

  <style>
    :root {
      --bonanza-1:#4E2A1A; /* brown oscuro */
      --bonanza-2:#6B3B23; /* brown medio */
      --bonanza-3:#8A4B2A; /* brown claro */
      --bonanza-4:#C88A45; /* acento dorado */
      --bonanza-cream:#F7EFE7; /* crema */
      --bonanza-ink:#1E1B16; /* texto oscuro */
      --ring:#E6D3BE;
    }
    body { background: radial-gradient(1200px 800px at 10% 0%, #F7EFE7 0%, #EFE6DC 40%, #E6D3BE 100%); }
    .hover-card { transition: transform .15s ease, box-shadow .2s ease; }
    .hover-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(78,42,26,.18); }
    .focus-bonanza:focus { outline: none; box-shadow: 0 0 0 4px var(--ring); }
    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, var(--bonanza-3), var(--bonanza-1)); border-radius: 999px; }
    ::-webkit-scrollbar-track { background: #efe6dc; }
    /* Print styles for Corte */
    @media print {
      #navbar, #acciones, #filtros, #tablaMovs th:nth-child(6), #btnsExport { display:none !important; }
      #cortePrint { display:block !important; }
      body { background:white; }
    }
  </style>
</head>
<body class="min-h-screen text-[var(--bonanza-ink)]">
  <!-- NAV -->
  <header id="navbar" class="sticky top-0 z-40 backdrop-blur supports-[backdrop-filter]:bg-white/70 bg-white/90 border-b border-[rgba(0,0,0,.06)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-3">
      <div class="h-10 w-10 rounded-xl bg-[var(--bonanza-1)] flex items-center justify-center text-white font-black">B</div>
      <div>
        <h1 class="text-lg font-extrabold tracking-tight">Bonanza — Caja</h1>
        <p class="text-xs text-neutral-600 -mt-0.5">Control de apertura, movimientos y cierre</p>
      </div>
      <div class="ml-auto flex items-center gap-2">
        <div class="relative">
          <input id="searchInput" type="search" placeholder="Buscar concepto o usuario" class="focus-bonanza w-[220px] md:w-[360px] rounded-xl border border-neutral-300 bg-white/60 px-10 py-2 text-sm" />
          <i data-lucide="search" class="absolute left-3 top-2.5 h-5 w-5 text-neutral-500"></i>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENIDO -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- KPIs -->
    <section id="kpis" class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Efectivo en caja</p>
        <p id="kpiEfectivo" class="text-2xl font-extrabold mt-1">Q 0.00</p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Ingresos / Egresos (efectivo)</p>
        <p class="text-2xl font-extrabold mt-1"><span id="kpiIng">Q 0.00</span> / <span id="kpiEgr">Q 0.00</span></p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Esperado vs Contado</p>
        <p class="text-2xl font-extrabold mt-1"><span id="kpiEsperado">Q 0.00</span> · <span id="kpiDiferencia" class="text-neutral-700">Δ Q 0.00</span></p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border">
        <p class="text-xs text-neutral-600">Estado</p>
        <p id="kpiEstado" class="text-2xl font-extrabold mt-1">Cerrada</p>
      </div>
    </section>

    <!-- Acciones rápidas -->
    <section id="acciones" class="grid grid-cols-2 md:grid-cols-5 gap-2 mb-6">
      <button id="btnApertura" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="unlock" class="h-5 w-5"></i> Abrir caja</div>
        <p class="text-xs text-neutral-600 mt-1">Definir saldo inicial y responsable</p>
      </button>
      <button id="btnIngreso" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="arrow-down-circle" class="h-5 w-5"></i> Ingreso</div>
        <p class="text-xs text-neutral-600 mt-1">Registrar efectivo / otros</p>
      </button>
      <button id="btnEgreso" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="arrow-up-circle" class="h-5 w-5"></i> Egreso</div>
        <p class="text-xs text-neutral-600 mt-1">Pagos menores, caja chica</p>
      </button>
      <button id="btnVentaRapida" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="banknote" class="h-5 w-5"></i> Venta rápida</div>
        <p class="text-xs text-neutral-600 mt-1">Solo para demo (efectivo)</p>
      </button>
      <button id="btnCierre" class="rounded-2xl p-4 bg-white border hover-card text-left">
        <div class="flex items-center gap-2 font-semibold"><i data-lucide="lock" class="h-5 w-5"></i> Cerrar caja</div>
        <p class="text-xs text-neutral-600 mt-1">Conteo y Corte Z</p>
      </button>
    </section>

    <!-- Filtros y export -->
    <section id="filtros" class="flex flex-col md:flex-row gap-2 md:items-center md:justify-between mb-3">
      <div class="flex gap-2">
        <input id="fDesde" type="date" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm" />
        <input id="fHasta" type="date" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm" />
        <select id="fTipo" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Todos</option>
          <option value="ingreso">Ingreso</option>
          <option value="egreso">Egreso</option>
          <option value="venta">Venta</option>
        </select>
        <select id="fMetodo" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Método</option>
          <option>efectivo</option>
          <option>tarjeta</option>
          <option>transferencia</option>
        </select>
      </div>
      <div id="btnsExport" class="flex gap-2">
        <button id="btnExport" class="rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm hover-card flex items-center gap-2"><i data-lucide="upload" class="h-4 w-4"></i> Exportar CSV</button>
        <button id="btnImprimirCorte" class="rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm hover-card flex items-center gap-2"><i data-lucide="printer" class="h-4 w-4"></i> Imprimir Corte</button>
      </div>
    </section>

    <!-- Tabla de movimientos -->
    <section class="rounded-2xl overflow-hidden border bg-white/90">
      <table id="tablaMovs" class="min-w-full text-sm">
        <thead class="bg-[var(--bonanza-1)] text-white">
          <tr>
            <th class="px-3 py-2 text-left">Fecha</th>
            <th class="px-3 py-2 text-left">Tipo</th>
            <th class="px-3 py-2 text-left">Método</th>
            <th class="px-3 py-2 text-left">Concepto</th>
            <th class="px-3 py-2 text-right">Monto</th>
            <th class="px-3 py-2 text-center">Acciones</th>
          </tr>
        </thead>
        <tbody id="tbodyMovs" class="divide-y"></tbody>
      </table>
    </section>

    <!-- Corte imprimible -->
    <section id="cortePrint" class="hidden mt-8 bg-white p-6 border rounded-2xl">
      <h2 class="text-xl font-extrabold">Corte de Caja — Bonanza</h2>
      <p class="text-sm text-neutral-600" id="corteMeta">—</p>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
        <div class="p-4 border rounded-xl">
          <h3 class="font-bold mb-1">Resumen</h3>
          <div id="corteResumen" class="text-sm space-y-1"></div>
        </div>
        <div class="p-4 border rounded-xl md:col-span-2">
          <h3 class="font-bold mb-1">Movimientos</h3>
          <div id="corteMovs" class="text-sm"></div>
        </div>
      </div>
    </section>
  </main>

  <!-- Dialogs -->
  <dialog id="dlgApertura" class="backdrop:bg-black/40 rounded-2xl w-full max-w-md p-0 border">
    <form id="frmApertura" method="dialog">
      <header class="px-5 pt-5">
        <h3 class="text-lg font-extrabold">Apertura de caja</h3>
        <p class="text-xs text-neutral-600 -mt-0.5">Define saldo inicial y responsable</p>
      </header>
      <div class="p-5 grid gap-3">
        <div>
          <label class="text-xs font-semibold">Responsable</label>
          <input id="apResponsable" required class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Ana López" />
        </div>
        <div>
          <label class="text-xs font-semibold">Saldo inicial (efectivo)</label>
          <input id="apSaldo" type="number" min="0" step="0.01" required class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Notas</label>
          <textarea id="apNotas" rows="2" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Observaciones"></textarea>
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgApertura').close()">Cancelar</button>
        <button class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Abrir</button>
      </footer>
    </form>
  </dialog>

  <dialog id="dlgMov" class="backdrop:bg-black/40 rounded-2xl w-full max-w-md p-0 border">
    <form id="frmMov" method="dialog">
      <header class="px-5 pt-5">
        <h3 id="dlgMovTitulo" class="text-lg font-extrabold">Nuevo movimiento</h3>
      </header>
      <div class="p-5 grid gap-3">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="text-xs font-semibold">Tipo</label>
            <select id="mvTipo" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
              <option value="ingreso">Ingreso</option>
              <option value="egreso">Egreso</option>
              <option value="venta">Venta</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold">Método</label>
            <select id="mvMetodo" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
              <option>efectivo</option>
              <option>tarjeta</option>
              <option>transferencia</option>
            </select>
          </div>
        </div>
        <div>
          <label class="text-xs font-semibold">Monto (Q)</label>
          <input id="mvMonto" type="number" min="0" step="0.01" required class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Concepto</label>
          <input id="mvConcepto" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Venta mesa 4 / Pago proveedor" />
        </div>
        <div>
          <label class="text-xs font-semibold">Notas</label>
          <textarea id="mvNotas" rows="2" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2"></textarea>
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgMov').close()">Cancelar</button>
        <button class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Guardar</button>
      </footer>
    </form>
  </dialog>

  <dialog id="dlgCierre" class="backdrop:bg-black/40 rounded-2xl w-full max-w-2xl p-0 border">
    <form id="frmCierre" method="dialog">
      <header class="px-5 pt-5">
        <h3 class="text-lg font-extrabold">Cierre de caja — Conteo de denominaciones</h3>
        <p class="text-xs text-neutral-600 -mt-0.5">Ingresa cantidades por denominación (GTQ)</p>
      </header>
      <div class="p-5 grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
        <!-- Denominaciones -->
        <div><label class="block text-xs font-semibold">Q 200</label><input data-den="200" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 100</label><input data-den="100" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 50</label><input data-den="50" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 20</label><input data-den="20" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 10</label><input data-den="10" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 5</label><input data-den="5" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 1</label><input data-den="1" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 0.50</label><input data-den="0.5" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 0.25</label><input data-den="0.25" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 0.10</label><input data-den="0.1" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div><label class="block text-xs font-semibold">Q 0.05</label><input data-den="0.05" type="number" min="0" step="1" class="den focus-bonanza w-full rounded-xl border px-3 py-2" value="0"></div>
        <div class="md:col-span-2">
          <label class="text-xs font-semibold">Contado por</label>
          <input id="czUsuario" class="focus-bonanza w-full rounded-xl border px-3 py-2" placeholder="Nombre del cajero" />
        </div>
        <div class="md:col-span-2">
          <label class="text-xs font-semibold">Notas</label>
          <input id="czNotas" class="focus-bonanza w-full rounded-xl border px-3 py-2" placeholder="Observaciones" />
        </div>
        <div class="md:col-span-4 flex items-center justify-end gap-4 font-bold text-base">
          <span>Contado: <span id="czContado">Q 0.00</span></span>
          <span>Esperado: <span id="czEsperado">Q 0.00</span></span>
          <span>Diferencia: <span id="czDiferencia">Q 0.00</span></span>
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgCierre').close()">Cancelar</button>
        <button class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Cerrar caja</button>
      </footer>
    </form>
  </dialog>

  <script>
    // ====== Storage ======
    const K = 'bonanzaCaja';
    const read = () => JSON.parse(localStorage.getItem(K) || 'null');
    const write = (d) => localStorage.setItem(K, JSON.stringify(d));
    const nowISO = () => new Date().toISOString();

    // ====== Estado ======
    let caja = read();
    if (!caja) {
      caja = { sesiones: [], actual: null, cortes: [] };
      write(caja);
    }

    // ====== DOM refs ======
    const kpiEfectivo = document.getElementById('kpiEfectivo');
    const kpiIng = document.getElementById('kpiIng');
    const kpiEgr = document.getElementById('kpiEgr');
    const kpiEsperado = document.getElementById('kpiEsperado');
    const kpiDiferencia = document.getElementById('kpiDiferencia');
    const kpiEstado = document.getElementById('kpiEstado');

    const btnApertura = document.getElementById('btnApertura');
    const btnIngreso = document.getElementById('btnIngreso');
    const btnEgreso = document.getElementById('btnEgreso');
    const btnVentaRapida = document.getElementById('btnVentaRapida');
    const btnCierre = document.getElementById('btnCierre');

    const dlgApertura = document.getElementById('dlgApertura');
    const frmApertura = document.getElementById('frmApertura');
    const apResponsable = document.getElementById('apResponsable');
    const apSaldo = document.getElementById('apSaldo');
    const apNotas = document.getElementById('apNotas');

    const dlgMov = document.getElementById('dlgMov');
    const frmMov = document.getElementById('frmMov');
    const dlgMovTitulo = document.getElementById('dlgMovTitulo');
    const mvTipo = document.getElementById('mvTipo');
    const mvMetodo = document.getElementById('mvMetodo');
    const mvMonto = document.getElementById('mvMonto');
    const mvConcepto = document.getElementById('mvConcepto');
    const mvNotas = document.getElementById('mvNotas');

    const dlgCierre = document.getElementById('dlgCierre');
    const frmCierre = document.getElementById('frmCierre');
    const czContado = document.getElementById('czContado');
    const czEsperado = document.getElementById('czEsperado');
    const czDiferencia = document.getElementById('czDiferencia');

    const tbody = document.getElementById('tbodyMovs');

    const fDesde = document.getElementById('fDesde');
    const fHasta = document.getElementById('fHasta');
    const fTipo = document.getElementById('fTipo');
    const fMetodo = document.getElementById('fMetodo');
    const searchInput = document.getElementById('searchInput');

    // ====== Helpers ======
    const qtz = (n) => `Q ${Number(n||0).toLocaleString('es-GT', { minimumFractionDigits:2, maximumFractionDigits:2 })}`;
    const toast = (title, icon='success') => Swal.fire({ toast:true, position:'top-end', timer:2200, showConfirmButton:false, icon, title });
    const confirm = (title, text) => Swal.fire({ icon:'warning', title, text, showCancelButton:true, confirmButtonText:'Sí, continuar', cancelButtonText:'Cancelar', confirmButtonColor:'#4E2A1A' });

    const efectivoEsperado = (s) => {
      const inc = s.movs.filter(m=>['ingreso','venta'].includes(m.tipo) && m.metodo==='efectivo').reduce((a,b)=>a+Number(b.monto),0);
      const egr = s.movs.filter(m=> m.tipo==='egreso' && m.metodo==='efectivo').reduce((a,b)=>a+Number(b.monto),0);
      return Number(s.saldoInicial) + inc - egr;
    };

    const totalesPeriodo = (movs) => ({
      ingresoEf: movs.filter(m=>m.tipo==='ingreso' && m.metodo==='efectivo').reduce((a,b)=>a+Number(b.monto),0),
      egresoEf: movs.filter(m=>m.tipo==='egreso' && m.metodo==='efectivo').reduce((a,b)=>a+Number(b.monto),0),
      ventaEf: movs.filter(m=>m.tipo==='venta' && m.metodo==='efectivo').reduce((a,b)=>a+Number(b.monto),0),
      tarjeta: movs.filter(m=>m.metodo==='tarjeta').reduce((a,b)=>a+Number(b.monto),0),
      transferencia: movs.filter(m=>m.metodo==='transferencia').reduce((a,b)=>a+Number(b.monto),0),
    });

    function render() {
      const s = caja.actual ? caja.sesiones.find(x=>x.id===caja.actual) : null;
      const abierta = !!s && !s.cerradaAt;
      kpiEstado.textContent = abierta ? 'Abierta' : 'Cerrada';

      let esperado = 0, ingEf=0, egrEf=0;
      if (abierta) {
        esperado = efectivoEsperado(s);
        const t = totalesPeriodo(s.movs);
        ingEf = t.ingresoEf + t.ventaEf; egrEf = t.egresoEf;
      }
      kpiEsperado.textContent = qtz(esperado);
      kpiEfectivo.textContent = qtz(esperado);
      kpiIng.textContent = qtz(ingEf);
      kpiEgr.textContent = qtz(egrEf);
      kpiDiferencia.textContent = 'Δ Q 0.00';

      // render tabla
      pintarTabla();

      // botones habilitados/inhabilitados
      btnIngreso.disabled = btnEgreso.disabled = btnVentaRapida.disabled = btnCierre.disabled = !abierta;
      btnApertura.disabled = abierta;
      [btnIngreso, btnEgreso, btnVentaRapida, btnCierre, btnApertura].forEach(b=> b.classList.toggle('opacity-50', b.disabled));

      // Rango de fechas por defecto
      const today = new Date();
      if (!fDesde.value) fDesde.valueAsDate = new Date(today.getFullYear(), today.getMonth(), 1);
      if (!fHasta.value) fHasta.valueAsDate = today;
    }

    function pintarTabla() {
      const s = caja.actual ? caja.sesiones.find(x=>x.id===caja.actual) : null;
      const movs = s ? [...s.movs] : [];
      // filtros
      const q = searchInput.value.trim().toLowerCase();
      const d1 = fDesde.value ? new Date(fDesde.value) : null;
      const d2 = fHasta.value ? new Date(fHasta.value+"T23:59:59") : null;
      let items = movs.filter(m => (!d1 || new Date(m.createdAt)>=d1) && (!d2 || new Date(m.createdAt)<=d2));
      if (fTipo.value) items = items.filter(m=>m.tipo===fTipo.value);
      if (fMetodo.value) items = items.filter(m=>m.metodo===fMetodo.value);
      if (q) items = items.filter(m => (m.concepto||'').toLowerCase().includes(q) || (m.usuario||'').toLowerCase().includes(q));

      tbody.innerHTML = '';
      items.sort((a,b)=> new Date(b.createdAt) - new Date(a.createdAt));
      for (const m of items) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class='px-3 py-2'>${new Date(m.createdAt).toLocaleString('es-GT')}</td>
          <td class='px-3 py-2'>${m.tipo}</td>
          <td class='px-3 py-2 capitalize'>${m.metodo}</td>
          <td class='px-3 py-2'>${m.concepto||'—'}</td>
          <td class='px-3 py-2 text-right ${m.tipo==='egreso'?'text-red-700':''}'>${qtz(m.monto)}</td>
          <td class='px-3 py-2 text-center'>
            <button class='text-xs rounded-lg px-2 py-1 border' data-id='${m.id}'>Eliminar</button>
          </td>`;
        tr.querySelector('button').addEventListener('click', ()=> eliminarMov(m.id));
        tbody.appendChild(tr);
      }
    }

    // ====== Apertura ======
    btnApertura.addEventListener('click', ()=> {
      dlgApertura.showModal();
      setTimeout(()=> apResponsable.focus(), 0);
    });

    frmApertura.addEventListener('submit', (e)=>{
      e.preventDefault();
      const saldo = Number(apSaldo.value||0);
      if (saldo<0) return toast('Saldo inválido','error');
      const s = {
        id: crypto.randomUUID(), responsable: apResponsable.value.trim()||'—', notas: apNotas.value.trim()||'',
        saldoInicial: saldo, abiertoAt: nowISO(), cerradaAt: null, movs: []
      };
      caja.sesiones.push(s); caja.actual = s.id; write(caja);
      dlgApertura.close(); toast('Caja abierta'); render();
    });

    // ====== Movimientos ======
    function abrirMov(tipoPreset) {
      mvTipo.value = tipoPreset || 'ingreso';
      mvMetodo.value = 'efectivo';
      mvMonto.value = '';
      mvConcepto.value = '';
      mvNotas.value = '';
      dlgMovTitulo.textContent = 'Nuevo ' + (tipoPreset||'movimiento');
      dlgMov.showModal();
      setTimeout(()=> mvMonto.focus(), 0);
    }

    btnIngreso.addEventListener('click', ()=> abrirMov('ingreso'));
    btnEgreso.addEventListener('click', ()=> abrirMov('egreso'));
    btnVentaRapida.addEventListener('click', ()=> {
      mvTipo.value = 'venta'; mvMetodo.value = 'efectivo'; mvConcepto.value = 'Venta rápida demo'; mvNotas.value = '';
      dlgMovTitulo.textContent = 'Venta rápida (demo)'; dlgMov.showModal(); setTimeout(()=> mvMonto.focus(), 0);
    });

    frmMov.addEventListener('submit', (e)=>{
      e.preventDefault();
      const s = caja.sesiones.find(x=>x.id===caja.actual); if (!s) return;
      const mov = {
        id: crypto.randomUUID(), tipo: mvTipo.value, metodo: mvMetodo.value, monto: Number(mvMonto.value||0),
        concepto: mvConcepto.value.trim(), notas: mvNotas.value.trim(), usuario: s.responsable, createdAt: nowISO()
      };
      if (mov.monto<=0) return toast('Monto inválido','error');
      s.movs.push(mov); write(caja); dlgMov.close(); toast('Movimiento agregado'); render();
    });

    async function eliminarMov(id) {
      const s = caja.sesiones.find(x=>x.id===caja.actual); if (!s) return;
      const r = await confirm('Eliminar movimiento','Esta acción no se puede deshacer.');
      if (!r.isConfirmed) return;
      s.movs = s.movs.filter(m=>m.id!==id); write(caja); toast('Eliminado'); render();
    }

    // ====== Cierre ======
    btnCierre.addEventListener('click', ()=> {
      const s = caja.sesiones.find(x=>x.id===caja.actual); if (!s) return;
      // Reset denominaciones
      dlgCierre.querySelectorAll('.den').forEach(i=> i.value = 0);
      actualizarConteo();
      dlgCierre.showModal();
    });

    function actualizarConteo(){
      const s = caja.sesiones.find(x=>x.id===caja.actual); if (!s) return;
      const esperado = efectivoEsperado(s);
      czEsperado.textContent = qtz(esperado);
      const total = Array.from(dlgCierre.querySelectorAll('.den')).reduce((acc, el)=> acc + (Number(el.dataset.den) * Number(el.value||0)), 0);
      czContado.textContent = qtz(total);
      czDiferencia.textContent = qtz(total - esperado);
    }

    dlgCierre.querySelectorAll('.den').forEach(i=> i.addEventListener('input', actualizarConteo));

    frmCierre.addEventListener('submit', (e)=>{
      e.preventDefault();
      const s = caja.sesiones.find(x=>x.id===caja.actual); if (!s) return;
      const esperado = efectivoEsperado(s);
      const contado = Array.from(dlgCierre.querySelectorAll('.den')).reduce((acc, el)=> acc + (Number(el.dataset.den) * Number(el.value||0)), 0);
      const denos = Array.from(dlgCierre.querySelectorAll('.den')).map(el=>({den: Number(el.dataset.den), cant: Number(el.value||0)}));
      const corte = {
        id: crypto.randomUUID(), sesionId: s.id, usuario: document.getElementById('czUsuario').value.trim()||s.responsable,
        notas: document.getElementById('czNotas').value.trim(), esperado, contado, diferencia: contado - esperado,
        creadoAt: nowISO(), resumen: totalesPeriodo(s.movs), movs: [...s.movs], saldoInicial: s.saldoInicial
      };
      s.cerradaAt = nowISO(); caja.cortes.push(corte); caja.actual = null; write(caja);
      dlgCierre.close(); toast('Caja cerrada'); render(); prepararImpresion(corte);
    });

    // ====== Export / Print ======
    function exportCSV() {
      const s = caja.actual ? caja.sesiones.find(x=>x.id===caja.actual) : null; if (!s) return toast('No hay sesión abierta','error');
      const headers = ['fecha','tipo','metodo','concepto','monto','usuario'];
      const rows = s.movs.map(m => [m.createdAt, m.tipo, m.metodo, (m.concepto||'').replaceAll('"','""'), m.monto, m.usuario]);
      const csv = [headers.join(','), ...rows.map(r => r.map(v=>`"${v}"`).join(','))].join('\n');
      const blob = new Blob([csv], { type:'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob); const a = document.createElement('a');
      a.href = url; a.download = 'caja_bonanza_movimientos.csv'; a.click(); URL.revokeObjectURL(url);
      toast('CSV exportado');
    }

    function prepararImpresion(c) {
      const meta = document.getElementById('corteMeta');
      const res = document.getElementById('corteResumen');
      const movs = document.getElementById('corteMovs');
      meta.textContent = `Sesión: ${c.sesionId} — Usuario: ${c.usuario} — Fecha: ${new Date(c.creadoAt).toLocaleString('es-GT')}`;
      res.innerHTML = `
        <p>Saldo inicial: <b>${qtz(c.saldoInicial)}</b></p>
        <p>Ingresos efectivo: <b>${qtz(c.resumen.ingresoEf + c.resumen.ventaEf)}</b></p>
        <p>Egresos efectivo: <b>${qtz(c.resumen.egresoEf)}</b></p>
        <p>Esperado: <b>${qtz(c.esperado)}</b></p>
        <p>Contado: <b>${qtz(c.contado)}</b></p>
        <p>Diferencia: <b>${qtz(c.diferencia)}</b></p>`;
      movs.innerHTML = `<div class='overflow-x-auto'><table class='min-w-full'>
        <thead><tr><th class='text-left'>Fecha</th><th class='text-left'>Tipo</th><th class='text-left'>Método</th><th class='text-left'>Concepto</th><th class='text-right'>Monto</th></tr></thead>
        <tbody>${c.movs.map(m=>`<tr><td>${new Date(m.createdAt).toLocaleString('es-GT')}</td><td>${m.tipo}</td><td>${m.metodo}</td><td>${m.concepto||'—'}</td><td class='text-right'>${qtz(m.monto)}</td></tr>`).join('')}</tbody>
      </table></div>`;
      document.getElementById('cortePrint').classList.remove('hidden');
    }

    document.getElementById('btnExport').addEventListener('click', exportCSV);
    document.getElementById('btnImprimirCorte').addEventListener('click', ()=> window.print());

    // ====== Buscador/Filtros ======
    [fDesde, fHasta, fTipo, fMetodo].forEach(el=> el.addEventListener('input', pintarTabla));
    searchInput.addEventListener('input', pintarTabla);

    // ====== Atajos ======
    document.addEventListener('keydown', (e)=>{
      if (e.key==='a' && (e.ctrlKey||e.metaKey)) { e.preventDefault(); btnApertura.click(); }
      if (e.key==='i' && (e.ctrlKey||e.metaKey)) { e.preventDefault(); btnIngreso.click(); }
      if (e.key==='e' && (e.ctrlKey||e.metaKey)) { e.preventDefault(); btnEgreso.click(); }
      if (e.key==='z' && (e.ctrlKey||e.metaKey)) { e.preventDefault(); btnCierre.click(); }
      if (e.key==='/' && !e.ctrlKey && !e.metaKey) { e.preventDefault(); searchInput.focus(); }
    });

    // ====== Seed de demo si no hay sesiones ======
    if (!caja.actual && caja.sesiones.length===0) {
      const s = { id: crypto.randomUUID(), responsable: 'Demo', notas: '', saldoInicial: 500, abiertoAt: nowISO(), cerradaAt: null, movs: [] };
      s.movs.push({ id: crypto.randomUUID(), tipo:'venta', metodo:'efectivo', monto: 120.50, concepto:'Venta mesa 1', notas:'', usuario:'Demo', createdAt: nowISO() });
      s.movs.push({ id: crypto.randomUUID(), tipo:'ingreso', metodo:'transferencia', monto: 300.00, concepto:'Propinas tarjeta', notas:'', usuario:'Demo', createdAt: nowISO() });
      s.movs.push({ id: crypto.randomUUID(), tipo:'egreso', metodo:'efectivo', monto: 50.00, concepto:'Compra hielo', notas:'', usuario:'Demo', createdAt: nowISO() });
      caja.sesiones.push(s); caja.actual = s.id; write(caja);
    }

    // Primera carga
    render();
  </script>
</body>
</html>
