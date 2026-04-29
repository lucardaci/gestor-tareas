<script>
  import Toolbar from '$lib/ToolBar.svelte';
  import TaskModal from '$lib/TaskModal.svelte';
  import Cards from '$lib/cards.svelte';
  import { browser } from '$app/environment';
  import { onMount } from 'svelte';
  let modalRef; 
  let cardsRef;
  let searchQuery;
  let data = [];
  
  onMount(async()=>{
    const respuesta=await fetch('http://localhost/gestor%20tareas/web-app/index.php/proyect/getProyectByUser',{
      method: 'POST',
      headers: { 'Content-Type' : 'application/json'},
      credentials: 'include'
    });
    data= await respuesta.json();
    
  });
  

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
<section>
  <h2>Mis proyectos</h2>
  {#each data as p}
    {cardsRef.addCard(p)}
  {/each}

</section>