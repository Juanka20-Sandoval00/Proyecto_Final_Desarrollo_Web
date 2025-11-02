<?php
// include 'conexionBD.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Iniciar sesión</title>

  <!-- Fuentes -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

  <!-- ÚNICO CSS (cache-buster para evitar caché del navegador) -->
  <link rel="stylesheet" href="CSS/stylelogin.css?v=<?php echo time(); ?>"/>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="auth-shell">
  <main class="auth-card" role="main">
    <div class="auth-header">
      <img src="IMG/logo.png" alt="Logo Bonanza Tecpán">
      <div>
        <div class="auth-title">Bonanza Tecpán</div>
        <div class="auth-sub">Acceso al sistema</div>
      </div>
    </div>

    <form id="loginForm" novalidate>
      <div class="form-row">
        <label for="usuario"><strong>Usuario o correo</strong></label>
        <input id="usuario" name="usuario" class="input" type="text" placeholder="Ingrese su usuario" required autocomplete="username">
      </div>

      <div class="form-row field">
        <label for="password"><strong>Contraseña</strong></label>
        <input id="password" name="password" class="input" type="password" required minlength="6" autocomplete="current-password">
        <button class="toggle-eye" type="button" aria-label="Mostrar/ocultar contraseña">👁</button>
      </div>

      <div class="row-inline">
        <div class="helper"><a href="#" id="olvido">¿Olvidaste tu contraseña?</a></div>
      </div>

      <div class="form-row">
        <button class="btn btn-primary" type="submit" style="width:100%;">Entrar</button>
      </div>
    </form>

    <div class="footer-min">Bonanza Tecpán</div>
  </main>

  <script>
  // Mostrar/Ocultar contraseña
  const eyeBtn = document.querySelector('.toggle-eye');
  const pwd = document.getElementById('password');
  eyeBtn.addEventListener('click', () => {
    const isPwd = pwd.type === 'password';
    pwd.type = isPwd ? 'text' : 'password';
    eyeBtn.textContent = isPwd ? '👀' : '👁';
  });

  // Olvido contraseña
  document.getElementById('olvido').addEventListener('click',(e)=>{
    e.preventDefault();
    Swal.fire({
      title:'¿Olvidaste tu contraseña?',
      text:'Escribe a Soporte para restablecer tu acceso.',
      icon:'info',
      confirmButtonText:'Entendido',
      confirmButtonColor:'#6B3B23'
    });
  });

  // Validación + envío
  const form = document.getElementById('loginForm');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const usuario = document.getElementById('usuario').value.trim();
    const password = pwd.value;

    if (!usuario || !password) {
      await Swal.fire({ title:'Campos incompletos', text:'Ingresa tu usuario y contraseña.', icon:'warning', confirmButtonColor:'#6B3B23' });
      return;
    }
    if (password.length < 6) {
      await Swal.fire({ title:'Contraseña demasiado corta', text:'Mínimo 6 caracteres.', icon:'info', confirmButtonColor:'#6B3B23' });
      return;
    }

    try {
      const fd = new FormData(form);
      const res = await fetch('login_check.php', { method:'POST', body: fd });
      const data = await res.json();

      if (data.ok) {
        await Swal.fire({ title:'¡Bienvenido!', text:`Hola ${data.nombre ?? 'usuario'}.`, icon:'success', timer:1200, showConfirmButton:false });
        window.location.assign('principal.php');
      } else {
        await Swal.fire({ title:'Credenciales incorrectas', text: data.msg ?? 'Usuario o contraseña inválidos.', icon:'error', confirmButtonColor:'#6B3B23' });
      }
    } catch (err) {
      await Swal.fire({ title:'Error de servidor', text:'Intenta de nuevo.', icon:'error', confirmButtonColor:'#6B3B23' });
    }
  });
  </script>
</body>
</html>
