<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LPF Fútbol Xúper - En Vivo</title>
<meta name="description" content="Transmisión en vivo del fútbol argentino - LPF Fútbol Xúper">
<script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --bg:#0a0a0f;--bg2:#111118;--bg3:#1a1a24;
  --green:#00e676;--green2:#00c853;
  --red:#f44336;--border:#2a2a3a;
  --text:#e0e0e0;--muted:#888;
  --card:#15151f;
}
body{background:var(--bg);color:var(--text);font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh}
a{color:var(--green);text-decoration:none}

/* HEADER */
header{
  background:var(--bg2);border-bottom:1px solid var(--border);
  padding:0 20px;height:56px;display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:100;
}
.logo{display:flex;align-items:center;gap:10px;font-size:18px;font-weight:700;letter-spacing:.5px}
.logo span{color:var(--green)}
.logo-icon{width:32px;height:32px;background:var(--green);border-radius:6px;display:flex;align-items:center;justify-content:center;font-weight:900;color:#000;font-size:14px}
.nav-admin{color:var(--muted);font-size:13px;font-weight:600;letter-spacing:1px;text-transform:uppercase}
.nav-admin:hover{color:var(--green)}

/* MAIN LAYOUT */
.main{display:flex;height:calc(100vh - 56px);overflow:hidden}
.player-section{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}
.chat-section{width:340px;min-width:280px;border-left:1px solid var(--border);display:flex;flex-direction:column;background:var(--bg2)}

/* VIDEO PLAYER */
.video-wrapper{
  position:relative;background:#000;
  aspect-ratio:16/9;max-height:calc(100vh - 180px);width:100%;
}
video{width:100%;height:100%;display:block;background:#000}
.offline-screen{
  position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;
  background:#000;gap:16px;
}
.offline-icon{font-size:56px;opacity:.3}
.offline-title{font-size:22px;font-weight:800;letter-spacing:2px;text-transform:uppercase;opacity:.6}
.offline-sub{font-size:13px;color:var(--muted);text-align:center;max-width:300px;line-height:1.6}

/* STREAM INFO BAR */
.stream-info{
  padding:12px 16px;background:var(--bg3);border-top:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;
}
.stream-title{font-size:15px;font-weight:700}
.stream-desc{font-size:12px;color:var(--muted);margin-top:2px}
.badges{display:flex;align-items:center;gap:10px}
.badge-live{
  background:var(--red);color:#fff;font-size:11px;font-weight:700;
  padding:3px 8px;border-radius:4px;letter-spacing:1px;
  animation:pulse 2s infinite;
}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.7}}
.badge-offline{background:#333;color:#888;font-size:11px;font-weight:700;padding:3px 8px;border-radius:4px;letter-spacing:1px}
.viewers{display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted)}
.viewers svg{color:var(--green)}

/* CHAT */
.chat-header{
  padding:12px 16px;border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
}
.chat-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;display:flex;align-items:center;gap:8px}
.chat-dot{width:8px;height:8px;background:var(--red);border-radius:50%;animation:pulse 2s infinite}
.online-count{font-size:11px;color:var(--muted)}
.messages{flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:6px;scroll-behavior:smooth}
.messages::-webkit-scrollbar{width:4px}
.messages::-webkit-scrollbar-track{background:transparent}
.messages::-webkit-scrollbar-thumb{background:var(--border);border-radius:2px}
.msg{font-size:13px;line-height:1.5;word-break:break-word}
.msg-user{font-weight:700;margin-right:4px}
.msg-admin .msg-user{color:#ffd700}
.msg-admin-crown{font-size:11px;margin-right:2px}
.msg-text{color:var(--text)}
.msg-system{color:var(--muted);font-style:italic;text-align:center;font-size:12px;padding:4px 0}

/* CHAT INPUT */
.chat-input-area{border-top:1px solid var(--border);padding:12px}
.username-row{display:flex;gap:6px;margin-bottom:8px;align-items:center}
.color-pick{width:28px;height:28px;border:none;border-radius:50%;cursor:pointer;padding:0;background:none}
.user-input{flex:1;background:var(--bg3);border:1px solid var(--border);border-radius:6px;padding:5px 8px;font-size:12px;color:var(--text);outline:none}
.user-input:focus{border-color:var(--green)}
.msg-row{display:flex;gap:6px}
.msg-input{
  flex:1;background:var(--bg3);border:1px solid var(--border);border-radius:6px;
  padding:8px 10px;font-size:13px;color:var(--text);outline:none;resize:none;height:38px;
}
.msg-input:focus{border-color:var(--green)}
.send-btn{
  background:var(--green);color:#000;border:none;border-radius:6px;
  padding:0 14px;font-weight:700;font-size:13px;cursor:pointer;transition:.15s;
}
.send-btn:hover{background:var(--green2)}
.send-btn:active{transform:scale(.96)}
.send-btn:disabled{opacity:.5;cursor:not-allowed}

/* RESPONSIVE */
@media(max-width:720px){
  .main{flex-direction:column;height:auto;overflow:auto}
  .chat-section{width:100%;height:400px;border-left:none;border-top:1px solid var(--border)}
  .video-wrapper{max-height:56vw}
}
</style>
</head>
<body>
<header>
  <div class="logo">
    <div class="logo-icon">LPF</div>
    <span>LPF FÚTBOL <span>XÚPER</span></span>
  </div>
  <a href="admin.php" class="nav-admin">Admin</a>
</header>

<div class="main">
  <!-- PLAYER -->
  <div class="player-section">
    <div class="video-wrapper" id="videoWrapper">
      <video id="video" controls playsinline></video>
      <div class="offline-screen" id="offlineScreen" style="display:none">
        <div class="offline-icon">📡</div>
        <div class="offline-title">Transmisión Offline</div>
        <div class="offline-sub">No hay ningún evento en vivo en este momento. Mantente atento a nuestras redes para el próximo partido.</div>
      </div>
    </div>
    <div class="stream-info">
      <div>
        <div class="stream-title" id="streamTitle">Cargando...</div>
        <div class="stream-desc" id="streamDesc"></div>
      </div>
      <div class="badges">
        <div class="viewers">
          <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 12.5c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
          <span id="viewCount">—</span> espectadores
        </div>
        <div id="liveBadge" class="badge-offline">OFFLINE</div>
      </div>
    </div>
  </div>

  <!-- CHAT -->
  <div class="chat-section">
    <div class="chat-header">
      <div class="chat-title"><div class="chat-dot"></div> Chat en Vivo</div>
    </div>
    <div class="messages" id="messages">
      <div class="msg msg-system">¡Bienvenido al chat! Sé el primero en saludar...</div>
    </div>
    <div class="chat-input-area">
      <div class="username-row">
        <input type="color" class="color-pick" id="colorPick" value="#00e676">
        <input class="user-input" id="usernameInput" placeholder="Tu nombre..." maxlength="30">
      </div>
      <div class="msg-row">
        <input class="msg-input" id="msgInput" placeholder="Escribe un mensaje..." maxlength="300">
        <button class="send-btn" id="sendBtn" onclick="sendMessage()">→</button>
      </div>
    </div>
  </div>
</div>

<script>
const API = '';
let streamData = null;
let lastMsgId = 0;
let hls = null;

// Restore username/color
const savedUser = localStorage.getItem('lpf_username') || '';
const savedColor = localStorage.getItem('lpf_color') || randomColor();
document.getElementById('usernameInput').value = savedUser;
document.getElementById('colorPick').value = savedColor;

document.getElementById('usernameInput').addEventListener('input', e => {
  localStorage.setItem('lpf_username', e.target.value);
});
document.getElementById('colorPick').addEventListener('input', e => {
  localStorage.setItem('lpf_color', e.target.value);
});

function randomColor() {
  const colors = ['#00e676','#ff4081','#40c4ff','#ffab40','#e040fb','#69f0ae','#ff6e40','#18ffff'];
  return colors[Math.floor(Math.random() * colors.length)];
}

// Load stream info
async function loadStream() {
  try {
    const res = await fetch(API + '/api/stream.php');
    const data = await res.json();
    streamData = data;
    document.getElementById('streamTitle').textContent = data.title;
    document.getElementById('streamDesc').textContent = data.description || '';
    const badge = document.getElementById('liveBadge');
    const offlineScreen = document.getElementById('offlineScreen');
    const video = document.getElementById('video');
    if (data.isLive && data.streamUrl) {
      badge.className = 'badge-live';
      badge.textContent = '● EN VIVO';
      offlineScreen.style.display = 'none';
      video.style.display = 'block';
      loadPlayer(data.streamUrl);
    } else {
      badge.className = 'badge-offline';
      badge.textContent = 'OFFLINE';
      offlineScreen.style.display = 'flex';
      video.style.display = 'none';
      if (hls) { hls.destroy(); hls = null; }
    }
  } catch(e) { console.error(e); }
}

function loadPlayer(url) {
  const video = document.getElementById('video');
  if (hls) { hls.destroy(); hls = null; }
  if (url.includes('.m3u8') && Hls.isSupported()) {
    hls = new Hls();
    hls.loadSource(url);
    hls.attachMedia(video);
    hls.on(Hls.Events.MANIFEST_PARSED, () => video.play().catch(()=>{}));
  } else if (video.canPlayType('application/vnd.apple.mpegurl') && url.includes('.m3u8')) {
    video.src = url;
    video.play().catch(()=>{});
  } else {
    video.src = url;
    video.play().catch(()=>{});
  }
}

// Viewer count
async function loadViewers() {
  try {
    const res = await fetch(API + '/api/stream.php?viewers=1');
    const data = await res.json();
    document.getElementById('viewCount').textContent = data.count;
  } catch(e) {}
}

// Chat polling
async function loadMessages(initial = false) {
  try {
    const url = initial
      ? API + '/api/chat.php?limit=50'
      : API + '/api/chat.php?since=' + lastMsgId;
    const res = await fetch(url);
    const msgs = await res.json();
    if (msgs.length > 0) {
      const container = document.getElementById('messages');
      const wasAtBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 40;
      if (initial) {
        container.innerHTML = '';
        if (msgs.length === 0) {
          container.innerHTML = '<div class="msg msg-system">¡Bienvenido al chat! Sé el primero en saludar...</div>';
        }
      }
      msgs.forEach(m => {
        if (m.id > lastMsgId) lastMsgId = m.id;
        appendMsg(m);
      });
      if (wasAtBottom || initial) {
        container.scrollTop = container.scrollHeight;
      }
    }
  } catch(e) {}
}

function appendMsg(m) {
  const container = document.getElementById('messages');
  const div = document.createElement('div');
  div.className = 'msg' + (m.isAdmin ? ' msg-admin' : '');
  const crown = m.isAdmin ? '<span class="msg-admin-crown">👑</span>' : '';
  const color = m.isAdmin ? '#ffd700' : (m.color || '#fff');
  div.innerHTML = `<span class="msg-user" style="color:${color}">${crown}${esc(m.username)}:</span><span class="msg-text"> ${esc(m.message)}</span>`;
  container.appendChild(div);
}

function esc(s) {
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

async function sendMessage() {
  const username = document.getElementById('usernameInput').value.trim();
  const message = document.getElementById('msgInput').value.trim();
  const color = document.getElementById('colorPick').value;
  if (!username || !message) {
    if (!username) document.getElementById('usernameInput').focus();
    else document.getElementById('msgInput').focus();
    return;
  }
  document.getElementById('sendBtn').disabled = true;
  try {
    const res = await fetch(API + '/api/chat.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ username, message, color })
    });
    if (res.ok) {
      const msg = await res.json();
      if (msg.id > lastMsgId) lastMsgId = msg.id;
      appendMsg(msg);
      document.getElementById('messages').scrollTop = 9999;
      document.getElementById('msgInput').value = '';
      localStorage.setItem('lpf_username', username);
    }
  } catch(e) {} finally {
    document.getElementById('sendBtn').disabled = false;
    document.getElementById('msgInput').focus();
  }
}

document.getElementById('msgInput').addEventListener('keydown', e => {
  if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});

// Init
loadStream();
loadMessages(true);
loadViewers();
setInterval(loadMessages, 2500);
setInterval(loadViewers, 10000);
setInterval(loadStream, 30000);
</script>
</body>
</html>
