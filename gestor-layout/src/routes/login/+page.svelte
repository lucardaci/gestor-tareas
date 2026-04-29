<script>
   import { browser } from '$app/environment';
   import { onMount } from 'svelte';
   
   let name='';
   let password='';
   async function login() {
     const respuesta = await fetch('http://localhost/gestor%20tareas/web-app/index.php/user/verify', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' }, 
       body: JSON.stringify({ name, password }) 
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

<style>
  .login-container {
    background-color: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    width: 320px;
    text-align: center;
    margin: auto;
    margin-top: 100px;
    font-family: 'Georgia', serif;
  }

  h2 {
    margin-bottom: 20px;
    color: #5a2a2a;
    font-size: 1.6em;
  }

  .error {
    background-color: #ffe5e5;
    color: #a00;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 0.95em;
  }

  input {
    width: 100%;
    padding: 10px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
  }

  button {
    width: 100%;
    padding: 10px;
    background-color: #8B0000;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }

  a {
    display: block;
    margin-top: 16px;
    color: #5a2a2a;
    text-decoration: none;
    font-size: 0.9em;
  }
</style>
