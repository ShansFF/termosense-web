<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            mono: ['Space Mono', 'monospace'],
            sans: ['DM Sans', 'sans-serif'],
          },
          colors: {
            brand: '#00E5A0',
            dark:  '#0D0D0D',
            card:  '#161616',
            bord:  '#2A2A2A',
          }
        }
      }
    }
  </script>
  <style>
    body { background-color: #0D0D0D; }
    .glow { box-shadow: 0 0 40px rgba(0,229,160,0.12); }
    .input-focus:focus { box-shadow: 0 0 0 2px #00E5A0; outline: none; }
    @keyframes slideUp {
      from { opacity:0; transform:translateY(24px); }
      to   { opacity:1; transform:translateY(0); }
    }
    .animate-slide-up { animation: slideUp 0.5s ease forwards; }
    @keyframes toastIn  { from { opacity:0; transform:translateX(110%); } to { opacity:1; transform:translateX(0); } }
    @keyframes toastOut { from { opacity:1; transform:translateX(0); } to { opacity:0; transform:translateX(110%); } }
    .toast-in  { animation: toastIn  0.35s ease forwards; }
    .toast-out { animation: toastOut 0.35s ease forwards; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center font-sans p-4">

  <!-- Toast container -->
  <div id="toasts" class="fixed top-5 right-5 z-50 flex flex-col gap-3 w-80"></div>

  <!-- Card -->
  <div class="w-full max-w-md bg-card border border-bord rounded-2xl p-8 glow animate-slide-up">

    <div class="mb-8">
      <span class="font-mono text-brand text-xs tracking-widest uppercase">Sistema de temperatura</span>
      <h1 class="font-mono text-white text-3xl font-bold mt-1">Registro</h1>
      <p class="text-zinc-500 text-sm mt-1">Crea tu cuenta para continuar</p>
    </div>

    <form id="form" class="space-y-5">

      <div class="space-y-1">
        <label class="font-mono text-xs text-zinc-400 uppercase tracking-wider">Correo electrónico</label>
        <input type="email" name="cor" placeholder="usuario@correo.com" required
          class="input-focus w-full bg-dark border border-bord text-white placeholder-zinc-600 rounded-lg px-4 py-3 text-sm transition-all duration-200 focus:border-brand">
      </div>

      <div class="space-y-1">
        <label class="font-mono text-xs text-zinc-400 uppercase tracking-wider">Nombre completo</label>
        <input type="text" name="nom" placeholder="Tu nombre" required
          class="input-focus w-full bg-dark border border-bord text-white placeholder-zinc-600 rounded-lg px-4 py-3 text-sm transition-all duration-200 focus:border-brand">
      </div>

      <button type="submit" id="btn"
        class="w-full bg-brand text-dark font-mono font-bold text-sm py-3 rounded-lg transition-all duration-200 hover:brightness-110 active:scale-95 tracking-wide">
        CREAR CUENTA
      </button>

    </form>
  </div>

  <script>
    function toast(msg, type = 'success') {
      const cfg = {
        success: { bg: 'bg-brand',       text: 'text-dark',  icon: '✓' },
        error:   { bg: 'bg-red-500',     text: 'text-white', icon: '✕' },
        warning: { bg: 'bg-yellow-400',  text: 'text-dark',  icon: '⚠' },
      };
      const c = cfg[type];
      const el = document.createElement('div');
      el.className = `flex items-start gap-3 px-4 py-3 rounded-xl shadow-lg text-sm font-medium toast-in ${c.bg} ${c.text}`;
      el.innerHTML = `<span class="font-mono font-bold text-base mt-0.5">${c.icon}</span><span>${msg}</span>`;
      document.getElementById('toasts').appendChild(el);
      setTimeout(() => {
        el.classList.replace('toast-in', 'toast-out');
        el.addEventListener('animationend', () => el.remove());
      }, 4000);
    }

    document.getElementById('form').addEventListener('submit', async function(e) {
      e.preventDefault();
      const btn = document.getElementById('btn');
      btn.textContent = 'REGISTRANDO...';
      btn.disabled = true;

      try {
        const res  = await fetch('guardausuarios.php', { method: 'POST', body: new FormData(this) });
        const text = (await res.text()).trim();
        const low  = text.toLowerCase();

        if (low.includes('correctamente') || low.includes('contraseña')) {
          toast(text, 'success');
          this.reset();
        } else if (low.includes('ya existe')) {
          toast(text, 'warning');
        } else {
          toast(text || 'Respuesta desconocida del servidor.', 'error');
        }
      } catch {
        toast('Error de conexión con el servidor.', 'error');
      } finally {
        btn.textContent = 'CREAR CUENTA';
        btn.disabled = false;
      }
    });
  </script>
</body>
</html>