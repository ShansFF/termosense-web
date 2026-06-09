<?php
$conexion = new mysqli("localhost", "phpmyadmin", "rootroot", "temperatura23060571");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$sql = "SELECT l.nombre, t.temperatura, t.fecha_hora 
        FROM temperaturas t 
        JOIN lugares l ON l.id_lugar = t.id_lugar
        ORDER BY l.id_lugar";

$resultado = $conexion->query($sql);
$lugares = [];
$temperaturas = [];
$fechas = [];

while ($fila = $resultado->fetch_assoc()) {
    $lugares[] = $fila["nombre"];
    $temperaturas[] = (float)$fila["temperatura"];
    $fechas[] = $fila["fecha_hora"];
}

$max_temp = count($temperaturas) ? max($temperaturas) : 0;
$min_temp = count($temperaturas) ? min($temperaturas) : 0;
$avg_temp = count($temperaturas) ? round(array_sum($temperaturas) / count($temperaturas), 1) : 0;
$total = count($temperaturas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThermoSense — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg:       #080c14;
            --surface:  #0e1521;
            --card:     #111927;
            --border:   #1e2d42;
            --accent:   #00d4ff;
            --accent2:  #ff6b35;
            --accent3:  #a78bfa;
            --green:    #22d3a0;
            --red:      #ff4d6d;
            --text:     #e2eaf4;
            --muted:    #5a7490;
            --glow:     0 0 30px rgba(0,212,255,.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* animated background grid */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,212,255,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,212,255,.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* ── HEADER ── */
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 48px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), var(--accent3));
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            box-shadow: var(--glow);
        }

        .logo h1 {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .logo h1 span { color: var(--accent); }

        .status-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 100px;
            padding: 8px 18px;
            font-family: 'Space Mono', monospace;
            font-size: .75rem;
            color: var(--muted);
        }

        .pulse-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--green);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(1.4); }
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px 24px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, border-color .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: var(--accent);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 120px; height: 120px;
            border-radius: 50%;
            opacity: .07;
        }

        .stat-card.blue::before  { background: var(--accent); }
        .stat-card.green::before { background: var(--green); }
        .stat-card.red::before   { background: var(--red); }
        .stat-card.purple::before{ background: var(--accent3); }

        .stat-label {
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .stat-value {
            font-family: 'Space Mono', monospace;
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card.blue  .stat-value { color: var(--accent); }
        .stat-card.green .stat-value { color: var(--green); }
        .stat-card.red   .stat-value { color: var(--red); }
        .stat-card.purple .stat-value { color: var(--accent3); }

        .stat-sub {
            margin-top: 8px;
            font-size: .78rem;
            color: var(--muted);
        }

        /* ── CHART CARD ── */
        .chart-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 32px;
            margin-bottom: 32px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
        }

        .chart-subtitle {
            font-size: .8rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .refresh-badge {
            font-family: 'Space Mono', monospace;
            font-size: .7rem;
            color: var(--accent);
            background: rgba(0,212,255,.08);
            border: 1px solid rgba(0,212,255,.2);
            border-radius: 8px;
            padding: 6px 14px;
        }

        canvas { max-height: 380px; }

        /* ── TABLE ── */
        .table-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 32px;
            overflow-x: auto;
        }

        .table-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .88rem;
        }

        thead th {
            text-align: left;
            padding: 12px 16px;
            font-family: 'Space Mono', monospace;
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid rgba(30,45,66,.6);
            transition: background .15s;
        }

        tbody tr:hover { background: rgba(0,212,255,.04); }
        tbody tr:last-child { border-bottom: none; }

        td {
            padding: 14px 16px;
            color: var(--text);
        }

        .temp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: .9rem;
            padding: 4px 12px;
            border-radius: 8px;
        }

        .temp-cool  { background: rgba(0,212,255,.1);  color: var(--accent); }
        .temp-warm  { background: rgba(255,107,53,.1); color: var(--accent2);}
        .temp-hot   { background: rgba(255,77,109,.1); color: var(--red);    }

        .lugar-dot {
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 50%;
            margin-right: 10px;
            background: var(--accent3);
        }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            margin-top: 40px;
            font-family: 'Space Mono', monospace;
            font-size: .72rem;
            color: var(--muted);
        }

        footer span { color: var(--accent); }

        /* ── COUNTDOWN ── */
        #countdown {
            font-family: 'Space Mono', monospace;
            font-size: .7rem;
            color: var(--muted);
        }

        #countdown b { color: var(--accent); }

        /* entry animation */
        .stat-card, .chart-card, .table-card {
            animation: fadeUp .5s ease both;
        }
        .stat-card:nth-child(1) { animation-delay: .05s; }
        .stat-card:nth-child(2) { animation-delay: .1s;  }
        .stat-card:nth-child(3) { animation-delay: .15s; }
        .stat-card:nth-child(4) { animation-delay: .2s;  }
        .chart-card  { animation-delay: .25s; }
        .table-card  { animation-delay: .3s;  }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <!-- HEADER -->
    <header>
        <div class="logo">
            <div class="logo-icon">🌡</div>
            <div>
                <h1>Thermo<span>Sense</span></h1>
                <div style="font-size:.75rem;color:var(--muted);margin-top:2px;">Monitor de temperaturas en tiempo real</div>
            </div>
        </div>
        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <div id="countdown">Actualiza en <b>10</b>s</div>
            <div class="status-pill">
                <div class="pulse-dot"></div>
                ESP32 · DHT11 activo
            </div>
        </div>
    </header>

    <!-- STAT CARDS -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-label">Total registros</div>
            <div class="stat-value" id="stat-total"><?php echo $total; ?></div>
            <div class="stat-sub">sensores registrados</div>
        </div>
        <div class="stat-card green">
            <div class="stat-label">Temperatura máx.</div>
            <div class="stat-value" id="stat-max"><?php echo $max_temp; ?>°</div>
            <div class="stat-sub">valor más alto</div>
        </div>
        <div class="stat-card red">
            <div class="stat-label">Temperatura mín.</div>
            <div class="stat-value" id="stat-min"><?php echo $min_temp; ?>°</div>
            <div class="stat-sub">valor más bajo</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-label">Promedio</div>
            <div class="stat-value" id="stat-avg"><?php echo $avg_temp; ?>°</div>
            <div class="stat-sub">temperatura media</div>
        </div>
    </div>

    <!-- CHART -->
    <div class="chart-card">
        <div class="chart-header">
            <div>
                <div class="chart-title">Temperaturas por lugar</div>
                <div class="chart-subtitle">Actualización automática cada 10 segundos</div>
            </div>
            <div class="refresh-badge">↻ Auto-refresh ON</div>
        </div>
        <canvas id="grafica"></canvas>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        <div class="table-title">📋 Detalle de lecturas</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lugar</th>
                    <th>Temperatura</th>
                    <th>Última lectura</th>
                </tr>
            </thead>
            <tbody id="tabla-body">
                <?php foreach ($lugares as $i => $lugar): 
                    $t = $temperaturas[$i];
                    $clase = $t < 25 ? 'temp-cool' : ($t < 29 ? 'temp-warm' : 'temp-hot');
                    $icono = $t < 25 ? '❄' : ($t < 29 ? '🌤' : '🔥');
                ?>
                <tr>
                    <td style="color:var(--muted);font-family:'Space Mono',monospace;font-size:.8rem;"><?php echo str_pad($i+1,2,'0',STR_PAD_LEFT); ?></td>
                    <td><span class="lugar-dot"></span><?php echo htmlspecialchars($lugar); ?></td>
                    <td><span class="temp-badge <?php echo $clase; ?>"><?php echo $icono; ?> <?php echo $t; ?>°C</span></td>
                    <td style="color:var(--muted);font-family:'Space Mono',monospace;font-size:.78rem;"><?php echo $fechas[$i]; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <footer>
        ThermoSense · ESP32 + DHT11 → PHP/MySQL · <span>en línea</span>
    </footer>

</div>

<script>
const colores = [
    '#00d4ff','#a78bfa','#22d3a0','#ff6b35','#ff4d6d',
    '#f59e0b','#3b82f6','#10b981','#e879f9','#facc15',
    '#38bdf8','#fb7185','#34d399','#818cf8','#f97316'
];

const ctx = document.getElementById('grafica');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($lugares); ?>,
        datasets: [{
            label: 'Temperatura (°C)',
            data: <?php echo json_encode($temperaturas); ?>,
            backgroundColor: colores.map(c => c + '22'),
            borderColor: colores,
            borderWidth: 2,
            borderRadius: 10,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0e1521',
                borderColor: '#1e2d42',
                borderWidth: 1,
                titleColor: '#00d4ff',
                bodyColor: '#e2eaf4',
                padding: 12,
                callbacks: {
                    label: ctx => ` ${ctx.parsed.y}°C`
                }
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(30,45,66,.6)' },
                ticks: { color: '#5a7490', font: { family: 'Space Mono', size: 11 } }
            },
            y: {
                beginAtZero: false,
                grid: { color: 'rgba(30,45,66,.6)' },
                ticks: {
                    color: '#5a7490',
                    font: { family: 'Space Mono', size: 11 },
                    callback: v => v + '°C'
                }
            }
        }
    }
});

// Countdown + auto-refresh
let secs = 10;
const cd = document.getElementById('countdown').querySelector('b');

setInterval(() => {
    secs--;
    cd.textContent = secs;
    if (secs <= 0) secs = 10;
}, 1000);

setInterval(() => {
    fetch("datos.php")
        .then(r => r.json())
        .then(data => {
            // Actualizar chart
            chart.data.labels = data.lugares;
            chart.data.datasets[0].data = data.temperaturas;
            chart.update();

            // Actualizar stats
            const temps = data.temperaturas;
            const max = Math.max(...temps);
            const min = Math.min(...temps);
            const avg = (temps.reduce((a,b)=>a+b,0)/temps.length).toFixed(1);
            document.getElementById('stat-total').textContent = temps.length;
            document.getElementById('stat-max').textContent  = max + '°';
            document.getElementById('stat-min').textContent  = min + '°';
            document.getElementById('stat-avg').textContent  = avg + '°';

            // Actualizar tabla
            const tbody = document.getElementById('tabla-body');
            tbody.innerHTML = data.lugares.map((l,i) => {
                const t = data.temperaturas[i];
                const clase = t < 25 ? 'temp-cool' : (t < 29 ? 'temp-warm' : 'temp-hot');
                const icono = t < 25 ? '❄' : (t < 29 ? '🌤' : '🔥');
                const num = String(i+1).padStart(2,'0');
                return `<tr>
                    <td style="color:var(--muted);font-family:'Space Mono',monospace;font-size:.8rem;">${num}</td>
                    <td><span class="lugar-dot"></span>${l}</td>
                    <td><span class="temp-badge ${clase}">${icono} ${t}°C</span></td>
                    <td style="color:var(--muted);font-family:'Space Mono',monospace;font-size:.78rem;">Actualizado ahora</td>
                </tr>`;
            }).join('');
        })
        .catch(console.error);
}, 10000);
</script>
</body>
</html>