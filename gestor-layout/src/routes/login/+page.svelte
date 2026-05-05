<script>
   import './+page.css';
   import { onMount } from 'svelte';
   
   let name='';
   let password='';
   async function login() {
     const respuesta = await fetch('http://localhost/gestor%20tareas/web-app/index.php/user/verify', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' }, 
       body: JSON.stringify({ name, password }),
       credentials: 'include'
      });
      const data = await respuesta.json();
      console.log(data); 
      
      if (data.status==true) {
       window.location.href = '/main';
     } else if(data.status==false){
       const errorDiv = document.querySelector('.error');
       if (errorDiv) {
         errorDiv.textContent = 'Clave o usuario incorrecto';
         errorDiv.style.display = 'block';
       }
    } else {
      const errorDiv = document.querySelector('.error');
       if (errorDiv) {
         errorDiv.textContent = 'Datos faltantes';
         errorDiv.style.display = 'block';
    }
    }}
</script>
<div class="login-container">
  <h2>Iniciar Sesión</h2>
  <div class="error" style="display: none;"></div>
  <form method="POST" id='form' on:submit|preventDefault={login}>
    <input bind:value={name} placeholder="usuario">
    <input bind:value={password} placeholder="clave">
    <button type="submit">Entrar</button>
  </form>
  <a href="/">¿No tienes cuenta? Regístrate aquí</a>/*poner ruta*/
</div>

