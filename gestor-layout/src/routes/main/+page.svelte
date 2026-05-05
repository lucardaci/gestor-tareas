<script>
  import Toolbar from '$lib/ToolBar.svelte';
  let searchQuery;
  import TaskModal from '$lib/TaskModal.svelte';
  let modalRef; 
  import Cards from '$lib/cards.svelte';
  let cardsRef;
  import { onMount } from 'svelte';
  import './+page.css';
  let data = [];
  
  onMount(async()=>{
    const respuesta=await fetch('http://localhost/gestor%20tareas/web-app/index.php/proyect/getProyectByUser',{
      method: 'POST',
      headers: { 'Content-Type' : 'application/json'},
      credentials: 'include'
    });
    data= await respuesta.json();
    console.log(data);
    if(cardsRef && data.data){
      cardsRef.addCard(data.data);
    }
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
  function viewCards(data){
    cardRef.addCard({
      id:data['id'],
      title:data['name'],
      meta:data['desc']
    });
  }
</script>
<header>
  <Toolbar bind:this={searchQuery} />
</header>
<h2>Mis proyectos</h2>
<Cards bind:this={cardsRef} /> 
<TaskModal bind:this={modalRef} />