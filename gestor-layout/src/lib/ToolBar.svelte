<script>
  import { createEventDispatcher } from 'svelte';
  import TaskModal from '$lib/TaskModal.svelte';
  import { onMount } from 'svelte';
  
  const dispatch = createEventDispatcher();
  let modalRef;
  let proyect;
  onMount(()=>{
    const parameters= new URLSearchParams(window.location.search);
     proyect= parameters.get('id');
  });
  // Emitir eventos para que la página principal los capture
  // ejemplo: abrir modal crear
  if(proyect){
    onMount(async()=>{
      const div=document.getElementById('actions');
      div.innerHTML +='<button class="btn primary"on:click={openCreate} aria-label="Crear tarea">Crear tarea</button>';
    });
  }
  function openCreate() {
    modalRef.open('create');
  }
  function onViewChange(view) {
    dispatch('viewchange', { view });
  }
  function onSearch(e) {
    dispatch('search', { query: e.target.value });
  }
  function returnHouse(e){
    onMount(() =>{
      window.location.href="/main";
    });
  }
   async function closeSession() {
    const respuesta = await fetch('http://localhost/gestor tareas/web-app/index.php/user/logout', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include'
    });

    const data = await respuesta.json();
    console.log(data);
    if (data.status === true) {
      window.location.href = "/login";
    } else {
      console.log('error');
    }
  }
</script>

<style>
  .toolbar {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 10px 16px;
    background: #0f172a;
    color: #fff;
  }
  .brand { font-weight: 700; font-size: 1.05rem; }
  .actions { margin-left: auto; display:flex; gap:8px; align-items:center; }
  .btn { background:#111827; color:#fff; border:1px solid #374151; padding:6px 10px; border-radius:6px; cursor:pointer; }
  .btn.primary { background:#2563eb; border-color:#1e40af; }
  .search { padding:6px 8px; border-radius:6px; border:1px solid #374151; background:#0b1220; color:#fff; }
  .view-toggle { display:flex; gap:6px; }
</style>

<div class="toolbar" role="toolbar" aria-label="Barra de herramientas principal">
  <div class="brand">Gestor de Tareas</div>

  <div class="search-wrapper" style="margin-left:16px;">
    <input class="search" type="search" placeholder="Buscar tareas..." on:input={onSearch} aria-label="Buscar tareas" />
  </div>

  <div class="actions">
    <div class="view-toggle" role="tablist" aria-label="Vistas">
      <button class="btn" on:click={() => onViewChange('graph')} aria-pressed="false">Mapa</button>
      <button class="btn" on:click={() => onViewChange('table')} aria-pressed="false">Tabla</button>
      <button class="btn" on:click={() => onViewChange('cards')} aria-pressed="false">Tarjetas</button>
    </div>

    <button class="btn primary"on:click={returnHouse} aria-label="Volver al inicio">Inicio</button>
    <button class="btn primary"on:click={closeSession} aria-label="sesion">Cerrar sesion</button>
  </div>
</div>
