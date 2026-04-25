<script>
  import Toolbar from '$lib/ToolBar.svelte';
  import TaskModal from '$lib/TaskModal.svelte';
  import './+page.css';

  // Estado local mínimo: vista activa y query de búsqueda
  let activeView = 'graph';
  let searchQuery = '';
  let modalRef;
  function handleCreate() {
    // placeholder: abrir modal o navegar a /tasks/new
    console.log('Crear tarea (placeholder)');
  }
  function handleViewChange(e) {
    activeView = e.detail.view;
  }
  function handleSearch(e) {
    searchQuery = e.detail.query;
    // placeholder: filtrar store o llamar API
    console.log('Buscar:', searchQuery);
  }
  function openCreate() {
    modalRef.open('create');
  }
  // ejemplo: abrir modal editar con payload
  function openEdit() {
    const task = { id: 42, title: 'Tarea ejemplo', description: 'Detalle', assignee: 'Luca', dueDate: '2026-05-01' };
    modalRef.open('edit', task);
  }

  // ejemplo: abrir modal eliminar
  function openDelete() {
    const task = { id: 42, title: 'Tarea ejemplo' };
    modalRef.open('delete', task);
  }

  // manejar eventos emitidos por el modal
  function onCreate(e) {
    // e.detail.body contiene los campos
    console.log('Crear payload', e.detail.body);
    // hacer fetch POST a tu backend aquí
  }
  function onEdit(e) {
    console.log('Editar payload', e.detail.body);
    // fetch PATCH/PUT
  }
  function onDelete(e) {
    console.log('Eliminar id', e.detail.id);
    // fetch DELETE
  }
</script>

<style>
  .page {
    display: flex;
    flex-direction: column;
    height: 100vh;
    background: #0b1220;
    color: #e6eef8;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  }

  .main {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 16px;
    padding: 16px;
    flex: 1;
    overflow: auto;
  }

  /* Contenedor principal izquierdo: mapa / tarjetas / tabla */
  .workspace {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  /* Tarjeta genérica vacía para rellenar */
  .card {
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    border: 1px solid rgba(255,255,255,0.04);
    border-radius: 10px;
    padding: 12px;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .card .title {
    font-weight: 600;
    color: #cfe6ff;
  }

  /* Contenedor derecho: detalles / filtros */
  .sidebar {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  /* Placeholder visual para el mapa (vacío) */
  #graph-target {
    flex: 1;
    min-height: 420px;
    background: repeating-linear-gradient(45deg, rgba(255,255,255,0.01) 0 1px, transparent 1px 20px);
    border-radius: 8px;
  }

  /* Tabla placeholder */
  #table-target {
    width: 100%;
    min-height: 300px;
  }

  /* Tarjetas de tareas (contenedor vacío) */
  #cards-target {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 12px;
  }

  /* Indicador de vista (solo visual) */
  .view-indicator {
    font-size: 0.9rem;
    color: #9fb7ff;
  }
</style>

<div class="page">
  <Toolbar on:create={handleCreate} on:viewchange={handleViewChange} on:search={handleSearch} />

  <main class="main" role="main">
    <section class="workspace" aria-label="Área principal de trabajo">
      <div class="card" aria-hidden={activeView !== 'graph'}>
        <div class="title">Mapa conceptual</div>
        <div class="view-indicator">Vista: {activeView}</div>
        <!-- Contenedor vacío para montar el grafo (ej: Cytoscape) -->
        <div id="graph-target" data-target="graph" aria-label="Contenedor del mapa conceptual"></div>
      </div>

      <div class="card" aria-hidden={activeView !== 'table'}>
        <div class="title">Tabla de tareas</div>
        <div class="view-indicator">Vista: {activeView}</div>
        <!-- Contenedor vacío para montar la tabla -->
        <div id="table-target" data-target="table" aria-label="Contenedor de la tabla"></div>
      </div>

      <div class="card" aria-hidden={activeView !== 'cards'}>
        <div class="title">Tarjetas</div>
        <div class="view-indicator">Vista: {activeView}</div>
        <!-- Contenedor vacío para tarjetas -->
        <div id="cards-target" data-target="cards" aria-label="Contenedor de tarjetas"></div>
      </div>
    </section>

    <aside class="sidebar" aria-label="Panel lateral">
      <div class="card">
        <div class="title">Filtros</div>
        <!-- placeholders para filtros -->
        <div><label><input type="checkbox" /> Solo pendientes</label></div>
        <div><label><input type="checkbox" /> Solo asignadas a mí</label></div>
      </div>

      <div class="card">
        <div class="title">Detalles rápidos</div>
        <!-- placeholder para detalles de tarea seleccionada -->
        <div id="detail-target" data-target="detail" aria-label="Detalles de tarea"></div>
      </div>
    </aside>
  </main>
</div>
