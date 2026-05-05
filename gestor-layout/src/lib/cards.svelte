<!-- src/lib/Cards.svelte -->
<script>
  import { createEventDispatcher, onMount } from 'svelte';
  import TaskModal from '$lib/TaskModal.svelte';
  let modalRef;
  // Si usás SvelteKit, descomenta la siguiente línea para usar goto
  // import { goto } from '$app/navigation';

  const dispatch = createEventDispatcher();

   let { items = [] } = $props(); // [{ id, title, subtitle, href? }]

  // Método público para agregar una tarjeta desde el componente padre
  export function addCard(item) {
    items = [...items, item];
    dispatch('added', { item });
  }

  // Navegar al hacer click. Usa goto si está disponible, sino window.location
  function navigateTo(item) {
    // Si el item trae href, lo usamos; si no, construimos una ruta por id
    const href = item.href ?? `.} /proyect/${item.id}`;
    // Si estás en SvelteKit y querés usar goto, descomenta:
    // goto(href);
    // Fallback:
    onMount(async ()=>{
      window.location.href = href;
    });
  }
  function openCreate() {
    modalRef.open('create');
  }
  // Manejo de teclado para accesibilidad (Enter o Space)
  function onKey(e, item) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      navigateTo(item);
    }
  }
  function onKeyCreate(e) {
    if(e.key === 'enter' || e.key === ' '){
        e.preventDefault();
        openCreate();
    }
  }
</script>

<style>
  .id{
    display:none;
  }
  .scroll-container {
    max-height: 68vh;
    overflow-y: auto;
    padding: 12px;
    display: grid;
    gap: 12px;
  }

  /* Scrollbar ligero */
  .scroll-container::-webkit-scrollbar { width: 10px; }
  .scroll-container::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.06);
    border-radius: 8px;
  }

  .card {
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    border: 1px solid rgba(255,255,255,0.04);
    padding: 12px;
    width: 25%;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 6px;
    transition: transform 120ms ease, box-shadow 120ms ease;
    outline: none;
  }

  .card:focus,
  .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(2,6,23,0.6);
    border-color: rgba(37,99,235,0.25);
  }

  .card .title { font-weight: 700; color: #cfe6ff; }
  .card .subtitle { color: #9fb7ff; font-size: 0.95rem; }
  .card .meta { color: #9fb7ff; font-size: 0.85rem; opacity: 0.9; }
</style>

<div class="scroll-container" role="list" aria-label="Lista de tarjetas">
{#if items.length === 0}
    <div
    class="card"
    role="listitem"
    tabindex="0"
    on:click={() =>openCreate()}
    on:keydown={(e) => onKeyCreate(e)}
    aria-label={`Crea tus futuros proyectos`}
    >
      <div class="title">Crea y organiza tus proyectos</div>
      <div class="subtitle">Haz click aqui para comenzar a organizar tus proyectos</div>
    </div>
  {:else}
  {#each items as item (item.id)}
    <div
      class="card"
      role="listitem"
      tabindex="0"
      on:click={() => navigateTo(item)}
      on:keydown={(e) => onKey(e, item)}
      aria-label={`Abrir ${item.title}`}
    >
      <div class='id' id={item.id}></div>
      <div class="title">{item.title}</div>
      {#if item.subtitle}
        <div class="subtitle">{item.subtitle}</div>
      {/if}
      {#if item.meta}
        <div class="meta">{item.meta}</div>
      {/if}
    </div>
  {/each}
  {/if}
</div>  
