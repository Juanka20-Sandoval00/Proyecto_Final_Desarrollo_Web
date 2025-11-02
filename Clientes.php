<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bonanza | Clientes</title>
  <meta name="theme-color" content="#4E2A1A" />

  <!-- Tailwind (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Iconos (Lucide) -->
  <script type="module">
    import { createIcons, Home, Users, Search, Plus, MoreVertical, ChevronDown, Phone, Mail, Star, Crown, Pencil, Eye, UserX, Trash2, Save, Upload } from "https://cdn.skypack.dev/lucide@0.451.0";
    window.lucideIcons = { createIcons, Home, Users, Search, Plus, MoreVertical, ChevronDown, Phone, Mail, Star, Crown, Pencil, Eye, UserX, Trash2, Save, Upload };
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
    /* Scrollbar sutil a juego */
    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-thumb { background: linear-gradient(180deg, var(--bonanza-3), var(--bonanza-1)); border-radius: 999px; }
    ::-webkit-scrollbar-track { background: #efe6dc; }

    /* Card hover */
    .hover-card { transition: transform .15s ease, box-shadow .2s ease; }
    .hover-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(78,42,26,.18); }

    /* Badge estilos */
    .badge { font-weight:600; border:1px solid rgba(0,0,0,.08); padding:.25rem .5rem; border-radius:999px; }
    .badge-oro { background:#FFF7E6; color:#7a5205; border-color:#E9D5A1; }
    .badge-plata { background:#F4F6F9; color:#5b6673; border-color:#CBD5E1; }
    .badge-bronce { background:#FFF1E8; color:#7a3f17; border-color:#EBC4AC; }
    .badge-activo { background:#E8F7EF; color:#256C3B; border-color:#BFE5CD; }
    .badge-inactivo { background:#FEF2F2; color:#8A1C1C; border-color:#F5C2C2; }

    /* Floating Action Button */
    .fab { position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: 50; }

    /* Inputs ring color */
    .focus-bonanza:focus { outline: none; box-shadow: 0 0 0 4px var(--ring); }
  </style>
</head>
<body class="min-h-screen bg-[radial-gradient(1200px_800px_at_10%_0%,#F7EFE7_0%,#EFE6DC_40%,#E6D3BE_100%)] text-[var(--bonanza-ink)]">
  <!-- NAV -->
  <header class="sticky top-0 z-40 backdrop-blur supports-[backdrop-filter]:bg-white/70 bg-white/90 border-b border-[rgba(0,0,0,.06)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center gap-3">
      <div class="h-10 w-10 rounded-xl bg-[var(--bonanza-1)] flex items-center justify-center text-white font-black">B</div>
      <div>
        <h1 class="text-lg font-extrabold tracking-tight">Bonanza — Clientes</h1>
        <p class="text-xs text-neutral-600 -mt-0.5">Apartado de gestión, fidelización y contacto</p>
      </div>
      <div class="ml-auto flex items-center gap-2">
        <div class="relative">
          <input id="searchInput" type="search" placeholder="Buscar por nombre, correo o teléfono" class="focus-bonanza w-[280px] md:w-[420px] rounded-xl border border-neutral-300 bg-white/60 px-10 py-2 text-sm" />
          <i data-lucide="search" class="absolute left-3 top-2.5 h-5 w-5 text-neutral-500"></i>
        </div>
        <button id="btnNuevo" class="inline-flex items-center gap-2 rounded-xl bg-[var(--bonanza-1)] text-white px-4 py-2 text-sm font-semibold hover:opacity-95 active:scale-[.98]">
          <i data-lucide="plus" class="h-4 w-4"></i>
          Nuevo cliente
        </button>
      </div>
    </div>
  </header>

  <!-- CONTENIDO -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- KPIs -->
    <section id="kpis" class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <div class="hover-card rounded-2xl p-4 bg-white/80 border border-[rgba(0,0,0,.06)]">
        <p class="text-xs text-neutral-600">Clientes totales</p>
        <p id="kpiTotal" class="text-2xl font-extrabold mt-1">0</p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border border-[rgba(0,0,0,.06)]">
        <p class="text-xs text-neutral-600">Activos</p>
        <p id="kpiActivos" class="text-2xl font-extrabold mt-1">0</p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border border-[rgba(0,0,0,.06)]">
        <p class="text-xs text-neutral-600">Niveles Oro / Plata / Bronce</p>
        <p class="text-2xl font-extrabold mt-1"><span id="kpiOro">0</span> / <span id="kpiPlata">0</span> / <span id="kpiBronce">0</span></p>
      </div>
      <div class="hover-card rounded-2xl p-4 bg-white/80 border border-[rgba(0,0,0,.06)]">
        <p class="text-xs text-neutral-600">Última actualización</p>
        <p id="kpiUpdated" class="text-2xl font-extrabold mt-1">—</p>
      </div>
    </section>

    <!-- Controles -->
    <section class="flex flex-col md:flex-row gap-2 md:items-center md:justify-between mb-4">
      <div class="flex gap-2">
        <select id="filtroEstado" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Todos los estados</option>
          <option value="activo">Activos</option>
          <option value="inactivo">Inactivos</option>
        </select>
        <select id="filtroNivel" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="">Todos los niveles</option>
          <option value="oro">Oro</option>
          <option value="plata">Plata</option>
          <option value="bronce">Bronce</option>
        </select>
      </div>
      <div class="flex gap-2">
        <select id="ordenarPor" class="focus-bonanza rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm">
          <option value="nombre">Ordenar por Nombre</option>
          <option value="puntos">Ordenar por Puntos</option>
          <option value="reciente">Más reciente</option>
        </select>
        <button id="btnExport" class="rounded-xl border border-neutral-300 bg-white/80 px-3 py-2 text-sm hover-card flex items-center gap-2">
          <i data-lucide="upload" class="h-4 w-4"></i> Exportar CSV
        </button>
      </div>
    </section>

    <!-- Grid clientes -->
    <section id="gridClientes" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Tarjetas renderizadas por JS -->
    </section>
  </main>

  <!-- FAB -->
  <button id="fabNuevo" class="fab inline-flex items-center gap-2 rounded-full shadow-lg px-4 py-3 bg-[var(--bonanza-4)] text-[var(--bonanza-ink)] font-semibold hover:opacity-95">
    <i data-lucide="plus" class="h-4 w-4"></i> Nuevo cliente
  </button>

  <!-- Modal: Cliente -->
  <dialog id="dlgCliente" class="backdrop:bg-black/40 rounded-2xl w-full max-w-xl p-0 border border-[rgba(0,0,0,.08)]">
    <form id="frmCliente" method="dialog">
      <header class="px-5 pt-5">
        <h3 id="dlgTitulo" class="text-lg font-extrabold">Nuevo cliente</h3>
        <p class="text-xs text-neutral-600 -mt-0.5">Completa los datos para guardar</p>
      </header>
      <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="sm:col-span-2">
          <label class="text-xs font-semibold">Nombre completo</label>
          <input id="inpNombre" required class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: Ana López" />
        </div>
        <div>
          <label class="text-xs font-semibold">Teléfono</label>
          <input id="inpTelefono" type="tel" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Ej: 5555-5555" />
        </div>
        <div>
          <label class="text-xs font-semibold">Correo</label>
          <input id="inpCorreo" type="email" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="correo@dominio.com" />
        </div>
        <div>
          <label class="text-xs font-semibold">Nivel</label>
          <select id="selNivel" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
            <option value="oro">Oro</option>
            <option value="plata">Plata</option>
            <option value="bronce" selected>Bronce</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold">Puntos</label>
          <input id="inpPuntos" type="number" min="0" step="1" value="0" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" />
        </div>
        <div>
          <label class="text-xs font-semibold">Estado</label>
          <select id="selEstado" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2">
            <option value="activo" selected>Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
        </div>
        <div class="sm:col-span-2">
          <label class="text-xs font-semibold">Notas</label>
          <textarea id="inpNotas" rows="3" class="focus-bonanza w-full rounded-xl border border-neutral-300 bg-white/80 px-3 py-2" placeholder="Preferencias, fechas clave, etc."></textarea>
        </div>
      </div>
      <footer class="px-5 pb-5 flex items-center justify-end gap-2">
        <button type="button" class="rounded-xl px-4 py-2 border bg-white/80" onclick="document.getElementById('dlgCliente').close()">Cancelar</button>
        <button id="btnGuardar" class="rounded-xl px-4 py-2 bg-[var(--bonanza-1)] text-white font-semibold">Guardar</button>
      </footer>
    </form>
  </dialog>

  <!-- Templates -->
  <template id="tplCard">
    <article class="hover-card rounded-2xl p-4 bg-white/90 border border-[rgba(0,0,0,.06)] flex flex-col">
      <div class="flex items-start gap-3">
        <div class="shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center text-white font-extrabold text-lg"></div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <h4 class="font-extrabold truncate max-w-[220px]"></h4>
            <span class="badge"></span>
            <span class="badge"></span>
          </div>
          <div class="flex items-center gap-4 mt-1 text-sm text-neutral-700">
            <span class="inline-flex items-center gap-1"><i data-lucide="phone" class="h-4 w-4"></i><span class="telefono"></span></span>
            <span class="inline-flex items-center gap-1"><i data-lucide="mail" class="h-4 w-4"></i><span class="correo"></span></span>
          </div>
        </div>
        <div class="ml-auto">
          <button class="btnMenu p-1 rounded-lg hover:bg-neutral-100"><i data-lucide="more-vertical" class="h-5 w-5"></i></button>
        </div>
      </div>
      <div class="mt-3 flex items-center justify-between text-sm">
        <div class="flex items-center gap-2">
          <i data-lucide="star" class="h-4 w-4"></i>
          <span class="puntos font-semibold"></span> pts · <span class="ultimaCompra text-neutral-600"></span>
        </div>
        <div class="acciones hidden md:flex items-center gap-1">
          <button class="btnVer text-xs rounded-lg px-2 py-1 border">Ver</button>
          <button class="btnEditar text-xs rounded-lg px-2 py-1 border">Editar</button>
          <button class="btnToggle text-xs rounded-lg px-2 py-1 border">Desactivar</button>
        </div>
      </div>
    </article>
  </template>

  <script>
    // ====== Utilidades de almacenamiento ======
    const KEY = 'bonanzaClientes';
    const nowISO = () => new Date().toISOString();
    const readStore = () => JSON.parse(localStorage.getItem(KEY) || '[]');
    const writeStore = (data) => localStorage.setItem(KEY, JSON.stringify(data));

    // ====== Estado ======
    let clientes = readStore();
    if (!clientes.length) {
      // Seed inicial con 6 clientes
      clientes = [
        { id: crypto.randomUUID(), nombre: 'Ana López', telefono: '5555-0101', correo: 'ana@bonanza.gt', nivel: 'oro', puntos: 820, estado: 'activo', notas:'Prefiere mesa cerca de ventana', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-10-20' },
        { id: crypto.randomUUID(), nombre: 'Carlos Pérez', telefono: '5555-0202', correo: 'carlos@dominio.com', nivel: 'plata', puntos: 420, estado: 'activo', notas:'Sin sal, alérgico a maní', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-10-28' },
        { id: crypto.randomUUID(), nombre: 'María García', telefono: '5555-0303', correo: 'maria@gmail.com', nivel: 'bronce', puntos: 150, estado: 'inactivo', notas:'', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-09-12' },
        { id: crypto.randomUUID(), nombre: 'Luis Ramírez', telefono: '5555-0404', correo: 'luis@empresa.com', nivel: 'oro', puntos: 1010, estado: 'activo', notas:'Cumpleaños 15/11', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-10-29' },
        { id: crypto.randomUUID(), nombre: 'Sofía Mendoza', telefono: '5555-0505', correo: 'sofia@outlook.com', nivel: 'plata', puntos: 380, estado: 'activo', notas:'Vegana', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-10-15' },
        { id: crypto.randomUUID(), nombre: 'Diego Herrera', telefono: '5555-0606', correo: 'diego@mail.com', nivel: 'bronce', puntos: 120, estado: 'activo', notas:'', createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra: '2025-08-08' },
      ];
      writeStore(clientes);
    }

    // ====== DOM refs ======
    const grid = document.getElementById('gridClientes');
    const tpl = document.getElementById('tplCard');
    const dlg = document.getElementById('dlgCliente');
    const frm = document.getElementById('frmCliente');
    const titulo = document.getElementById('dlgTitulo');
    const kpiTotal = document.getElementById('kpiTotal');
    const kpiActivos = document.getElementById('kpiActivos');
    const kpiOro = document.getElementById('kpiOro');
    const kpiPlata = document.getElementById('kpiPlata');
    const kpiBronce = document.getElementById('kpiBronce');
    const kpiUpdated = document.getElementById('kpiUpdated');

    const searchInput = document.getElementById('searchInput');
    const filtroEstado = document.getElementById('filtroEstado');
    const filtroNivel = document.getElementById('filtroNivel');
    const ordenarPor = document.getElementById('ordenarPor');

    const btnNuevo = document.getElementById('btnNuevo');
    const fabNuevo = document.getElementById('fabNuevo');
    const btnExport = document.getElementById('btnExport');

    // Campos modal
    const inpNombre = document.getElementById('inpNombre');
    const inpTelefono = document.getElementById('inpTelefono');
    const inpCorreo = document.getElementById('inpCorreo');
    const selNivel = document.getElementById('selNivel');
    const inpPuntos = document.getElementById('inpPuntos');
    const selEstado = document.getElementById('selEstado');
    const inpNotas = document.getElementById('inpNotas');

    let editId = null;

    // ====== Helpers ======
    const nivelBadge = (nivel) => ({
      oro: { text:'Oro', cls:'badge badge-oro', icon:'crown' },
      plata: { text:'Plata', cls:'badge badge-plata', icon:'crown' },
      bronce: { text:'Bronce', cls:'badge badge-bronce', icon:'crown' },
    })[nivel] || { text:nivel, cls:'badge', icon:'crown' };

    const estadoBadge = (estado) => estado === 'activo'
      ? { text:'Activo', cls:'badge badge-activo' }
      : { text:'Inactivo', cls:'badge badge-inactivo' };

    const avatarColor = (seed) => {
      const colors = ['#4E2A1A','#6B3B23','#8A4B2A','#C88A45'];
      let h = 0; for (let i=0;i<seed.length;i++) h = (h*31 + seed.charCodeAt(i)) & 0xffffffff;
      return colors[Math.abs(h)%colors.length];
    };

    const formatDate = (iso) => {
      const d = new Date(iso);
      return d.toLocaleDateString('es-GT', { year:'numeric', month:'short', day:'2-digit' });
    };

    const toast = (title, icon='success') => Swal.fire({
      toast:true, position:'top-end', timer:2200, showConfirmButton:false, icon, title
    });

    const confirm = (title, text) => Swal.fire({
      icon:'warning', title, text, showCancelButton:true, confirmButtonText:'Sí, continuar', cancelButtonText:'Cancelar',
      confirmButtonColor:'#4E2A1A'
    });

    // ====== Render ======
    function render() {
      // KPIs
      kpiTotal.textContent = clientes.length;
      kpiActivos.textContent = clientes.filter(c=>c.estado==='activo').length;
      kpiOro.textContent = clientes.filter(c=>c.nivel==='oro').length;
      kpiPlata.textContent = clientes.filter(c=>c.nivel==='plata').length;
      kpiBronce.textContent = clientes.filter(c=>c.nivel==='bronce').length;
      kpiUpdated.textContent = formatDate(new Date());

      // Filtros + búsqueda
      let items = [...clientes];
      const q = searchInput.value.trim().toLowerCase();
      if (q) items = items.filter(c => (
        c.nombre.toLowerCase().includes(q) || c.correo.toLowerCase().includes(q) || c.telefono.toLowerCase().includes(q)
      ));
      if (filtroEstado.value) items = items.filter(c => c.estado === filtroEstado.value);
      if (filtroNivel.value) items = items.filter(c => c.nivel === filtroNivel.value);

      switch (ordenarPor.value) {
        case 'puntos': items.sort((a,b)=>b.puntos-a.puntos); break;
        case 'reciente': items.sort((a,b)=> new Date(b.updatedAt)-new Date(a.updatedAt)); break;
        default: items.sort((a,b)=> a.nombre.localeCompare(b.nombre,'es')); break;
      }

      // Pintar tarjetas
      grid.innerHTML = '';
      const frag = document.createDocumentFragment();
      items.forEach(c => {
        const node = tpl.content.cloneNode(true);
        const card = node.querySelector('article');
        const av = node.querySelector('div.w-12');
        av.style.background = avatarColor(c.nombre);
        av.textContent = c.nombre.split(' ').map(x=>x[0]).slice(0,2).join('').toUpperCase();
        node.querySelector('h4').textContent = c.nombre;
        node.querySelector('.telefono').textContent = c.telefono || '—';
        node.querySelector('.correo').textContent = c.correo || '—';
        node.querySelector('.puntos').textContent = c.puntos;
        node.querySelector('.ultimaCompra').textContent = 'Últ. compra ' + (c.ultimaCompra ? formatDate(c.ultimaCompra) : '—');

        const badges = node.querySelectorAll('.badge');
        const nb = nivelBadge(c.nivel); badges[0].className = nb.cls + ' inline-flex items-center gap-1'; badges[0].textContent = nb.text;
        const eb = estadoBadge(c.estado); badges[1].className = eb.cls; badges[1].textContent = eb.text;

        // Acciones
        node.querySelector('.btnVer').addEventListener('click', ()=> verCliente(c.id));
        node.querySelector('.btnEditar').addEventListener('click', ()=> editarCliente(c.id));
        const btnToggle = node.querySelector('.btnToggle');
        btnToggle.textContent = c.estado === 'activo' ? 'Desactivar' : 'Activar';
        btnToggle.addEventListener('click', ()=> toggleEstado(c.id));

        // Menú compacto (en móviles mostramos modal de acciones)
        node.querySelector('.btnMenu').addEventListener('click', (e) => {
          e.stopPropagation();
          Swal.fire({
            title:c.nombre, icon:'info', showCancelButton:true, cancelButtonText:'Cerrar', showDenyButton:true,
            confirmButtonText:'Editar', denyButtonText: c.estado==='activo'?'Desactivar':'Activar'
          }).then(r=>{
            if (r.isConfirmed) editarCliente(c.id); else if (r.isDenied) toggleEstado(c.id);
          });
        });

        frag.appendChild(node);
      });
      grid.appendChild(frag);
    }

    // ====== CRUD ======
    function limpiarForm() {
      frm.reset(); inpPuntos.value = 0; selNivel.value = 'bronce'; selEstado.value = 'activo'; inpNotas.value='';
    }

    function abrirNuevo() {
      editId = null; limpiarForm(); titulo.textContent = 'Nuevo cliente'; dlg.showModal();
      setTimeout(()=> inpNombre.focus(), 0);
    }

    function verCliente(id) {
      const c = clientes.find(x=>x.id===id); if (!c) return;
      Swal.fire({
        width:680,
        title: c.nombre,
        html: `
          <div style="text-align:left;font-size:14px">
            <p><b>Teléfono:</b> ${c.telefono||'—'}</p>
            <p><b>Correo:</b> ${c.correo||'—'}</p>
            <p><b>Nivel:</b> ${c.nivel}</p>
            <p><b>Puntos:</b> ${c.puntos}</p>
            <p><b>Estado:</b> ${c.estado}</p>
            <p><b>Notas:</b> ${c.notas||'—'}</p>
            <p><b>Última compra:</b> ${c.ultimaCompra?formatDate(c.ultimaCompra):'—'}</p>
          </div>
        `,
        confirmButtonText: 'Cerrar', confirmButtonColor:'#4E2A1A'
      });
    }

    function editarCliente(id) {
      const c = clientes.find(x=>x.id===id); if (!c) return;
      editId = id; titulo.textContent = 'Editar cliente';
      inpNombre.value = c.nombre; inpTelefono.value = c.telefono||''; inpCorreo.value = c.correo||'';
      selNivel.value = c.nivel; inpPuntos.value = c.puntos; selEstado.value = c.estado; inpNotas.value = c.notas||'';
      dlg.showModal();
    }

    async function toggleEstado(id) {
      const c = clientes.find(x=>x.id===id); if (!c) return;
      const accion = c.estado==='activo'?'desactivar':'activar';
      const res = await confirm(`¿Deseas ${accion} este cliente?`, 'Podrás revertirlo luego.');
      if (res.isConfirmed) {
        c.estado = c.estado==='activo'?'inactivo':'activo';
        c.updatedAt = nowISO();
        writeStore(clientes); render();
        toast(`Cliente ${accion}do.`);
      }
    }

    frm.addEventListener('submit', (e)=>{
      e.preventDefault();
      const data = {
        nombre: inpNombre.value.trim(), telefono: inpTelefono.value.trim(), correo: inpCorreo.value.trim(),
        nivel: selNivel.value, puntos: Number(inpPuntos.value)||0, estado: selEstado.value, notas: inpNotas.value.trim(),
      };
      if (!data.nombre) { toast('El nombre es obligatorio','error'); return; }
      if (editId) {
        const c = clientes.find(x=>x.id===editId); if (!c) return;
        Object.assign(c, data, { updatedAt: nowISO() });
        toast('Cliente actualizado');
      } else {
        clientes.push({ id: crypto.randomUUID(), ...data, createdAt: nowISO(), updatedAt: nowISO(), ultimaCompra:null });
        toast('Cliente creado');
      }
      writeStore(clientes); dlg.close(); render();
    });

    async function exportCSV() {
      // Construye un CSV simple para descargar
      const headers = ['id','nombre','telefono','correo','nivel','puntos','estado','notas','createdAt','updatedAt','ultimaCompra'];
      const rows = clientes.map(c => headers.map(h => (c[h] ?? '').toString().replaceAll('"','""')));
      const csv = [headers.join(','), ...rows.map(r => r.map(v=>`"${v}"`).join(','))].join('\n');
      const blob = new Blob([csv], { type:'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a'); a.href = url; a.download = 'clientes_bonanza.csv'; a.click();
      URL.revokeObjectURL(url);
      toast('CSV exportado');
    }

    // ====== Eventos UI ======
    [btnNuevo, fabNuevo].forEach(btn => btn.addEventListener('click', abrirNuevo));
    [searchInput, filtroEstado, filtroNivel, ordenarPor].forEach(el => el.addEventListener('input', render));
    btnExport.addEventListener('click', exportCSV);

    // Atajos
    document.addEventListener('keydown', (e)=>{
      if (e.key==='n' && (e.ctrlKey||e.metaKey)) { e.preventDefault(); abrirNuevo(); }
      if (e.key==='/' && !e.ctrlKey && !e.metaKey) { e.preventDefault(); searchInput.focus(); }
    });

    // Primera carga
    render();
  </script>
</body>
</html>
