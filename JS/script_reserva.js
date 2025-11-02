// JS/script_reserva.js
document.addEventListener('DOMContentLoaded', () => {
  // ====== storage keys ======
  const K_RES = 'reservasBonanza';
  const K_MES = 'bonanzaMesas';

  // ====== helpers storage ======
  const leerJSON = (k,def)=> {
    try { return JSON.parse(localStorage.getItem(k) || JSON.stringify(def)); }
    catch { return def; }
  };
  const escribirJSON = (k,v)=> localStorage.setItem(k, JSON.stringify(v));

  // Si no hay mesas guardadas aún, crea 20 disponibles por defecto
  function initMesasSiNoExisten(){
    let mesas = leerJSON(K_MES, null);
    if(!mesas || !Array.isArray(mesas) || !mesas.length){
      mesas = Array.from({length:20}, (_,i)=>({numero:i+1, estado:'Disponible'}));
      escribirJSON(K_MES, mesas);
    }
  }
  initMesasSiNoExisten();

  // ====== estado ======
  let reservas = leerJSON(K_RES, []); // {fecha, hora, nombre, apellido, mesa, personas, ts, estado}

  // ====== refs ======
  const frm   = document.getElementById('frmReserva');
  const fecha = document.getElementById('fecha');
  const hora  = document.getElementById('hora');
  const nombre= document.getElementById('nombre');
  const ape   = document.getElementById('apellido');
  const mesa  = document.getElementById('mesa');
  const pers  = document.getElementById('personas');
  const editI = document.getElementById('editIndex');
  const tbody = document.getElementById('tbodyReservas');

  // ====== render tabla ======
  function renderTabla(){
    tbody.innerHTML = '';
    reservas.forEach((r, idx)=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${r.fecha}</td>
        <td>${r.hora}</td>
        <td>${r.nombre}</td>
        <td>${r.apellido}</td>
        <td>${r.mesa}</td>
        <td>${r.personas}</td>
        <td><button class="btn btn-ghost btn-editar" data-i="${idx}">✏ Editar</button></td>
        <td><button class="btn btn-primary btn-borrar" data-i="${idx}">🗑 Borrar</button></td>
      `;
      tbody.appendChild(tr);
    });

    document.querySelectorAll('.btn-editar').forEach(b=> b.addEventListener('click', onEditar));
    document.querySelectorAll('.btn-borrar').forEach(b=> b.addEventListener('click', onBorrar));
  }

  function guardarEstado(){
    escribirJSON(K_RES, reservas);
  }

  function limpiarForm(){
    frm.reset();
    editI.value = '';
    if(!pers.value || pers.value==='0') pers.value='2';
  }

  // ====== mesas disponibles (lee Pedidos) ======
  function obtenerMesasDisponibles(){
    const mesas = leerJSON(K_MES, []);
    return mesas.filter(m=> m.estado==='Disponible').map(m=> m.numero);
  }

  function setEstadoMesa(numMesa, nuevo){
    const mesas = leerJSON(K_MES, []);
    const idx = mesas.findIndex(m=> m.numero == numMesa);
    if(idx>=0){
      mesas[idx].estado = nuevo;
      escribirJSON(K_MES, mesas);
    }
  }

  // ====== eventos fila ======
  function onEditar(e){
    const i = +e.currentTarget.dataset.i;
    const r = reservas[i];
    fecha.value = r.fecha;
    hora.value  = r.hora;
    nombre.value= r.nombre;
    ape.value   = r.apellido;
    mesa.value  = r.mesa;
    pers.value  = r.personas;
    editI.value = i;
    Swal.fire({icon:'info', title:'Editando', timer:1200, showConfirmButton:false});
  }

  function onBorrar(e){
    const i = +e.currentTarget.dataset.i;
    const r = reservas[i];
    Swal.fire({
      title:`¿Borrar la reserva de ${r.nombre} ${r.apellido}?`,
      text:`Mesa ${r.mesa} - ${r.fecha} ${r.hora}`,
      icon:'warning', showCancelButton:true, confirmButtonText:'Sí, borrar', cancelButtonText:'Cancelar'
    }).then(res=>{
      if(!res.isConfirmed) return;
      // Si estaba reservada, liberamos mesa
      if(r.estado==='Pendiente') setEstadoMesa(r.mesa, 'Disponible');
      reservas.splice(i,1);
      guardarEstado(); renderTabla();
      Swal.fire({icon:'success', title:'Eliminada', timer:1200, showConfirmButton:false});
    });
  }

  // ====== submit (Guardar) ======
  frm.addEventListener('submit', async (e)=>{
    e.preventDefault();

    const data = {
      fecha: fecha.value.trim(),
      hora :  hora.value.trim(),
      nombre: nombre.value.trim(),
      apellido: ape.value.trim(),
      mesa : mesa.value.trim(),     // se sobreescribe con el selector
      personas: pers.value.trim()
    };

    // validaciones mínimas
    if(!data.fecha || !data.hora || !data.nombre || !data.apellido || !data.personas){
      Swal.fire({icon:'error', title:'Completa todos los campos'});
      return;
    }

    // preguntar por mesa usando la lista de disponibles
    const libres = obtenerMesasDisponibles();
    if(!libres.length){
      Swal.fire({icon:'info', title:'No hay mesas disponibles', text:'Marca alguna mesa como Disponible en Pedidos.'});
      return;
    }

    const inputOptions = Object.fromEntries(libres.map(n=> [n, `Mesa ${n}`]));
    const sel = await Swal.fire({
      title:'Selecciona una mesa disponible',
      input:'select',
      inputOptions,
      inputPlaceholder:'-- Elige mesa --',
      showCancelButton:true,
      confirmButtonText:'Reservar',
      cancelButtonText:'Cancelar',
      confirmButtonColor:'#6B3B23'
    });
    if(!sel.isConfirmed) return;

    data.mesa = sel.value;

    // construir timestamp de la reserva
    const ts = new Date(`${data.fecha}T${data.hora}:00`).getTime();

    const iEdit = editI.value;
    if(iEdit==='' || iEdit===null){
      // nueva
      const nueva = { ...data, ts, estado:'Pendiente' };
      reservas.push(nueva);
    }else{
      // actualización
      reservas[+iEdit] = { ...reservas[+iEdit], ...data, ts };
    }

    // marcar mesa Reservada
    setEstadoMesa(data.mesa, 'Reservada');

    guardarEstado(); renderTabla(); limpiarForm();

    Swal.fire({icon:'success', title:'Reserva guardada', timer:1300, showConfirmButton:false});
  });

  // ====== cron: pasar a Ocupada cuando llegue la hora ======
  function tickAuto(){
    const ahora = Date.now();
    let cambio = false;

    reservas.forEach(r=>{
      if(r.estado==='Pendiente' && r.ts && ahora >= r.ts){
        r.estado = 'Activa';
        setEstadoMesa(r.mesa, 'Ocupada');
        cambio = true;
      }
    });

    if(cambio){
      guardarEstado();
      // no es obligatorio re-render, pero por si editabas la fila:
      renderTabla();
    }
  }
  setInterval(tickAuto, 30000); // cada 30 s
  tickAuto(); // primera pasada

  // ====== init ======
  renderTabla();
  limpiarForm();
});
