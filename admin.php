<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - LPF Fútbol Xúper</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--bg:#0a0a0f;--bg2:#111118;--bg3:#1a1a24;--green:#00e676;--green2:#00c853;--red:#f44336;--border:#2a2a3a;--text:#e0e0e0;--muted:#888;--card:#15151f}
body{background:var(--bg);color:var(--text);font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh}
header{background:var(--bg2);border-bottom:1px solid var(--border);padding:0 20px;height:56px;display:flex;align-items:center;justify-content:space-between}
.logo{display:flex;align-items:center;gap:10px;font-size:18px;font-weight:700}
.logo span{color:var(--green)}
.logo-icon{width:32px;height:32px;background:var(--green);border-radius:6px;display:flex;align-items:center;justify-content:center;font-weight:900;color:#000;font-size:14px}
a{color:var(--green);text-decoration:none}

.container{max-width:680px;margin:40px auto;padding:0 20px}
.card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:28px}
h1{font-size:20px;font-weight:800;letter-spacing:1px;text-transform:uppercase;margin-bottom:24px;display:flex;align-items:center;gap:10px}
h1 svg{color:var(--green)}

.field{margin-bottom:18px}
label{display:block;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);margin-bottom:6px}
input[type=text],input[type=url]{
  width:100%;background:var(--bg3);border:1px solid var(--border);border-radius:8px;
  padding:10px 12px;font-size:14px;color:var(--text);outline:none;
}
input[type=text]:focus,input[type=url]:focus{border-color:var(--green)}
.toggle-row{display:flex;align-items:center;justify-content:space-between}
.toggle{position:relative;display:inline-block;width:48px;height:26px}
.toggle input{opacity:0;width:0;height:0}
.slider{position:absolute;inset:0;background:#333;border-radius:13px;cursor:pointer;transition:.2s}
.slider:before{content:'';position:absolute;width:20px;height:20px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:.2s}
input:checked+.slider{background:var(--green)}
input:checked+.slider:before{transform:translateX(22px)}
.toggle-label{font-size:14px;font-weight:600}
.save-btn{
  width:100%;background:var(--green);color:#000;border:none;border-radius:8px;
  padding:12px;font-size:15px;font-weight:700;cursor:pointer;margin-top:8px;transition:.15s;
}
.save-btn:hover{background:var(--green2)}
.save-btn:active{transform:scale(.98)}
.status-bar{
  padding:10px 14px;border-radius:8px;font-size:13px;font-weight:600;
  margin-bottom:20px;display:none;
}
.status-ok{background:rgba(0,230,118,.15);border:1px solid rgba(0,230,118,.3);color:var(--green)}
.status-err{background:rgba(244,67,54,.15);border:1px solid rgba(244,67,54,.3);color:var(--red)}
.hint{font-size:11px;color:var(--muted);margin-top:4px}
.login-card{max-width:400px;margin:80px auto;padding:0 20px}

#loginScreen, #adminScreen{display:none}
</style>
</head>
<body>
<header>
  <div class="logo">
    <div class="logo-icon">LPF</div>
    <span>LPF FÚTBOL <span>XÚPER</span></span>
  </div>
  <a href="index.php">← Ver sitio</a>
</header>

<!-- LOGIN -->
<div id="loginScreen" class="login-card">
  <div class="card">
    <h1>
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
      Panel de Control
    </h1>
    <p style="color:var(--muted);font-size:13px;margin-bottom:20px">Ingrese la contraseña de administrador</p>
    <div class="field">
      <label>Contraseña</label>
      <input type="text" id="passInput" placeholder="Contraseña..." onkeydown="if(event.key==='Enter')login()">
    </div>
    <button class="save-btn" onclick="login()">Ingresar</button>
    <div id="loginError" class="status-bar status-err" style="margin-top:12px;margin-bottom:0"></div>
  </div>
</div>

<!-- ADMIN PANEL -->
<div id="adminScreen" class="container">
  <div class="card">
    <h1>
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M21 6.5l-4-4-9.5 9.5-2 4.5 4.5-2L21 6.5zm-14.7 8.3l-1.5.7.7-1.5 8-8 .8.8-8 8z"/></svg>
      Configuración del Stream
    </h1>

    <div id="statusBar" class="status-bar"></div>

    <div class="field">
      <label>Título del stream</label>
      <input type="text" id="title" placeholder="Ej: EN VIVO - River vs Boca" maxlength="100">
    </div>
    <div class="field">
      <label>URL del Stream (HLS .m3u8 o video directo)</label>
      <input type="url" id="streamUrl" placeholder="https://ejemplo.com/stream.m3u8">
      <div class="hint">Compatible: HLS (.m3u8), MP4, y URLs de streaming directo</div>
    </div>
    <div class="field">
      <label>Descripción</label>
      <input type="text" id="description" placeholder="Descripción breve..." maxlength="200">
    </div>
    <div class="field">
      <div class="toggle-row">
        <span class="toggle-label">¿Transmisión EN VIVO?</span>
        <label class="toggle">
          <input type="checkbox" id="isLive">
          <span class="slider"></span>
        </label>
      </div>
      <div class="hint" style="margin-top:8px">Activá esto cuando empieces a transmitir</div>
    </div>
    <button class="save-btn" id="saveBtn" onclick="save()">💾 Guardar Cambios</button>
  </div>
</div>

<script>
const PASS = 'admin123';
const API = '';

function login() {
  const pass = document.getElementById('passInput').value;
  const err = document.getElementById('loginError');
  if (pass === PASS) {
    sessionStorage.setItem('lpf_admin', '1');
    showAdmin();
  } else {
    err.textContent = 'Contraseña incorrecta';
    err.style.display = 'block';
  }
}

function showAdmin() {
  document.getElementById('loginScreen').style.display = 'none';
  document.getElementById('adminScreen').style.display = 'block';
  loadStream();
}

async function loadStream() {
  try {
    const res = await fetch(API + '/api/stream.php');
    const data = await res.json();
    document.getElementById('title').value = data.title || '';
    document.getElementById('streamUrl').value = data.streamUrl || '';
    document.getElementById('description').value = data.description || '';
    document.getElementById('isLive').checked = !!data.isLive;
  } catch(e) { showStatus('Error al cargar la configuración', false); }
}

async function save() {
  const btn = document.getElementById('saveBtn');
  btn.disabled = true;
  btn.textContent = 'Guardando...';
  try {
    const body = {
      title: document.getElementById('title').value,
      streamUrl: document.getElementById('streamUrl').value,
      description: document.getElementById('description').value,
      isLive: document.getElementById('isLive').checked
    };
    const res = await fetch(API + '/api/stream.php', {
      method: 'PUT',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(body)
    });
    if (res.ok) {
      showStatus('✓ Configuración guardada correctamente', true);
    } else {
      showStatus('Error al guardar', false);
    }
  } catch(e) { showStatus('Error de conexión', false); }
  finally {
    btn.disabled = false;
    btn.textContent = '💾 Guardar Cambios';
  }
}

function showStatus(msg, ok) {
  const bar = document.getElementById('statusBar');
  bar.textContent = msg;
  bar.className = 'status-bar ' + (ok ? 'status-ok' : 'status-err');
  bar.style.display = 'block';
  setTimeout(() => { bar.style.display = 'none'; }, 4000);
}

// Check session
if (sessionStorage.getItem('lpf_admin') === '1') {
  showAdmin();
} else {
  document.getElementById('loginScreen').style.display = 'block';
}
</script>
</body>
</html>
