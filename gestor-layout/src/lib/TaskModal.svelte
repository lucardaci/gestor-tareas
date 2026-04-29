<script>
  import { createEventDispatcher, onMount } from 'svelte';
  const dispatch = createEventDispatcher();

  // Estado interno del modal
  let isOpen = false;
  let mode = 'create'; // 'create' | 'edit' | 'delete'
  let submitting = false;

  // payload para editar (tarea existente)
  let payload = null;

  // Campos del formulario
  let title = '';
  let description = '';
  let assignee = '';
  let dueDate = '';

  // Método público para abrir el modal
  export function open(openMode = 'create', data = null) {
    mode = openMode;
    payload = data;
    // si es edit, precargar campos
    if (mode === 'edit' && payload) {
      title = payload.title ?? '';
      description = payload.description ?? '';
      assignee = payload.assignee ?? '';
      dueDate = payload.dueDate ?? '';
    } else {
      // resetear campos para create
      title = '';
      description = '';
      assignee = '';
      dueDate = '';
    }
    isOpen = true;
    // foco en primer input cuando se abre
    setTimeout(() => {
      const el = document.querySelector('#task-title');
      if (el) el.focus();
    }, 0);
  }

  export function close() {
    isOpen = false;
    dispatch('close');
  }

  async function submitCreate() {
    submitting = true;
    const body = { title, description, assignee, dueDate };
    const respuesta=await fetch('http://localhost/gestor%20tareas/web-app/index.php/proyect/createProyect',{
     method: 'POST',
     headers: { 'Content-Type' : 'application/json'},
     body: JSON.stringify({body})
    })
    const data=await respuesta.json();
    if(data.status==true){
      const created = data.data;
      dispatch('create', { created });
    }
    submitting = false;
    close();
  }

  async function submitEdit() {
    submitting = true;
    const body = { id: payload?.id, title, description, assignee, dueDate };
    dispatch('edit', { body });
    submitting = false;
    close();
  }

  async function submitDelete() {
    submitting = true;
    dispatch('delete', { id: payload?.id });
    submitting = false;
    close();
  }

  // cerrar con ESC
  function onKeydown(e) {
    if (e.key === 'Escape') close();
  }

  onMount(() => {
    window.addEventListener('keydown', onKeydown);
    return () => window.removeEventListener('keydown', onKeydown);
  });
</script>

<style>
  .backdrop {
    position: fixed;
    inset: 0;
    background: rgba(2,6,23,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 60;
  }
  .modal {
    width: 720px;
    max-width: 95%;
    background: #0f172a;
    color: #e6eef8;
    border-radius: 10px;
    padding: 18px;
    box-shadow: 0 8px 30px rgba(2,6,23,0.6);
    border: 1px solid rgba(255,255,255,0.04);
  }
  .header { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
  .title { font-weight:700; color:#cfe6ff; }
  .close-btn { background:transparent; border:0; color:#9fb7ff; cursor:pointer; font-size:1.1rem; }
  .form { display:flex; flex-direction:column; gap:10px; }
  input, textarea, select {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.04);
    color: #e6eef8;
    padding:8px 10px;
    border-radius:6px;
  }
  .actions { display:flex; gap:8px; justify-content:flex-end; margin-top:8px; }
  .btn { padding:8px 12px; border-radius:8px; cursor:pointer; border:1px solid rgba(255,255,255,0.04); background:#111827; color:#fff; }
  .btn.primary { background:#2563eb; border-color:#1e40af; }
  .btn.danger { background:#7f1d1d; border-color:#5b0f0f; }
  .muted { color:#9fb7ff; font-size:0.9rem; }
  .row { display:flex; gap:8px; }
  .col { flex:1; }
</style>

{#if isOpen}
  <div class="backdrop" role="dialog" aria-modal="true" aria-label="Modal de tarea">
    <div class="modal" on:click|stopPropagation>
      <div class="header">
        <div>
          {#if mode === 'create'}
            <div class="title">Crear tarea</div>
            <div class="muted">Completa los datos y presiona Crear</div>
          {:else if mode === 'edit'}
            <div class="title">Editar tarea</div>
            <div class="muted">Modifica los campos y guarda los cambios</div>
          {:else}
            <div class="title">Eliminar tarea</div>
            <div class="muted">Confirmá la eliminación</div>
          {/if}
        </div>
        <button class="close-btn" aria-label="Cerrar modal" on:click={close}>✕</button>
      </div>

      {#if mode === 'delete'}
        <div>
          <p>¿Estás seguro que querés eliminar la tarea <strong>{payload?.title}</strong>?</p>
          <div class="actions">
            <button class="btn" on:click={close} disabled={submitting}>Cancelar</button>
            <button class="btn danger" on:click={submitDelete} disabled={submitting}>Eliminar</button>
          </div>
        </div>
      {:else}
        <form class="form" on:submit|preventDefault={mode === 'create' ? submitCreate : submitEdit}>
          <div class="row">
            <div class="col">
              <label for="task-title" class="muted">Título</label>
              <input id="task-title" type="text" bind:value={title} required />
            </div>
            <div style="width:160px;">
              <label class="muted">Fecha vencimiento</label>
              <input type="date" bind:value={dueDate} />
            </div>
          </div>

          <div>
            <label class="muted">Descripción</label>
            <textarea rows="4" bind:value={description}></textarea>
          </div>

          <div class="row">
            <div class="col">
              <label class="muted">Asignada a</label>
              <input type="text" bind:value={assignee} placeholder="Nombre o email" />
            </div>
            <div style="width:120px; display:flex; align-items:flex-end;">
              <button class="btn primary" type="submit" disabled={submitting}>
                {#if mode === 'create'}Crear{:else}Guardar{/if}
              </button>
            </div>
          </div>
        </form>
      {/if}
    </div>
  </div>
{/if}
