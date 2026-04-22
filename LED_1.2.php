<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LED Control Panel — BCMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap" rel="stylesheet"/>
  <style>
    :root {
      --bg-deep:      #0a0010;
      --bg-panel:     #110020;
      --bg-card:      #1a0035;
      --border-neon:  #7b2fff;
      --glow-purple:  #9d4eff;
      --glow-strong:  #bf7fff;
      --text-primary: #e8d5ff;
      --text-dim:     #7a5f99;
      --blue-led:     #00cfff;
      --blue-glow:    #0af;
      --yellow-led:   #ffe600;
      --yellow-glow:  #ffd000;
      --red-led:      #ff2d55;
      --red-glow:     #ff0033;
      --off-color:    #2a1a3e;
      --off-border:   #3d2060;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: var(--bg-deep);
      background-image:
        radial-gradient(ellipse 80% 50% at 50% -10%, #2a006640 0%, transparent 70%),
        repeating-linear-gradient(0deg, transparent, transparent 39px, #1a003320 40px),
        repeating-linear-gradient(90deg, transparent, transparent 39px, #1a003320 40px);
      min-height: 100vh;
      font-family: 'Rajdhani', sans-serif;
      color: var(--text-primary);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px 60px;
      overflow-x: hidden;
    }

    /* ---- HEADER ---- */
    header { text-align: center; margin-bottom: 48px; }

    .header-eyebrow {
      font-size: 0.75rem;
      font-weight: 300;
      letter-spacing: 0.4em;
      color: var(--glow-purple);
      text-transform: uppercase;
      margin-bottom: 8px;
      opacity: 0.8;
    }

    h1 {
      font-family: 'Orbitron', sans-serif;
      font-size: clamp(1.8rem, 5vw, 3rem);
      font-weight: 900;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #fff;
      text-shadow: 0 0 10px var(--glow-purple), 0 0 30px var(--glow-purple), 0 0 60px #6a00ff60;
      line-height: 1.1;
    }

    h1 span { color: var(--glow-strong); }

    .header-line {
      width: 120px; height: 2px;
      background: linear-gradient(90deg, transparent, var(--glow-purple), transparent);
      margin: 16px auto 0;
    }

    /* ---- STATUS BAR ---- */
    .status-bar {
      display: flex;
      align-items: center;
      gap: 10px;
      background: var(--bg-panel);
      border: 1px solid var(--border-neon);
      border-radius: 4px;
      padding: 8px 20px;
      margin-bottom: 40px;
      font-size: 0.75rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--text-dim);
      box-shadow: 0 0 20px #7b2fff18;
    }

    .status-dot {
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #333;
      transition: background 0.4s, box-shadow 0.4s;
    }
    .status-dot.online {
      background: #00ff88;
      box-shadow: 0 0 8px #00ff88, 0 0 16px #00ff8860;
      animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
      0%, 100% { opacity: 1; }
      50%       { opacity: 0.5; }
    }

    /* ---- PANEL ---- */
    .panel {
      background: var(--bg-panel);
      border: 1px solid var(--border-neon);
      border-radius: 12px;
      padding: 36px 32px;
      width: 100%;
      max-width: 520px;
      box-shadow: 0 0 0 1px #7b2fff18, 0 0 40px #7b2fff20, inset 0 0 60px #7b2fff08;
      position: relative;
    }

    .panel::before {
      content: '';
      position: absolute;
      top: -1px; left: 20%; right: 20%;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--glow-strong), transparent);
    }

    .section-label {
      font-family: 'Orbitron', sans-serif;
      font-size: 0.6rem;
      letter-spacing: 0.35em;
      color: var(--text-dim);
      text-transform: uppercase;
      margin-bottom: 20px;
    }

    /* ---- LED BUTTONS ---- */
    .led-grid { display: flex; flex-direction: column; gap: 14px; margin-bottom: 32px; }

    .led-btn {
      position: relative;
      display: flex;
      align-items: center;
      gap: 18px;
      padding: 18px 24px;
      border-radius: 8px;
      border: 1px solid var(--off-border);
      background: var(--off-color);
      cursor: pointer;
      transition: all 0.25s ease;
      outline: none;
      overflow: hidden;
    }

    .led-btn::after {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, #ffffff0a 0%, transparent 60%);
      pointer-events: none;
    }

    .led-orb {
      width: 22px; height: 22px;
      border-radius: 50%;
      background: #1a1a2e;
      border: 2px solid var(--off-border);
      flex-shrink: 0;
      transition: all 0.3s ease;
      position: relative;
    }
    .led-orb::after {
      content: '';
      position: absolute;
      top: 3px; left: 3px;
      width: 6px; height: 6px;
      border-radius: 50%;
      background: rgba(255,255,255,0.15);
    }

    .led-info { flex: 1; text-align: left; }

    .led-label {
      font-family: 'Orbitron', sans-serif;
      font-size: 0.85rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      color: var(--text-primary);
      display: block;
    }

    .led-pin { font-size: 0.7rem; letter-spacing: 0.1em; color: var(--text-dim); margin-top: 2px; }

    .led-state-label {
      font-family: 'Orbitron', sans-serif;
      font-size: 0.65rem;
      letter-spacing: 0.15em;
      color: var(--text-dim);
      transition: color 0.3s;
    }

    /* BLUE */
    .led-btn.blue.on { border-color: var(--blue-led); background: #001a2a; box-shadow: 0 0 20px #00cfff30, inset 0 0 30px #00cfff10; }
    .led-btn.blue.on .led-orb { background: var(--blue-led); border-color: var(--blue-led); box-shadow: 0 0 10px var(--blue-glow), 0 0 24px var(--blue-glow); }
    .led-btn.blue.on .led-state-label { color: var(--blue-led); }

    /* YELLOW */
    .led-btn.yellow.on { border-color: var(--yellow-led); background: #1a1600; box-shadow: 0 0 20px #ffe60030, inset 0 0 30px #ffe60010; }
    .led-btn.yellow.on .led-orb { background: var(--yellow-led); border-color: var(--yellow-led); box-shadow: 0 0 10px var(--yellow-glow), 0 0 24px var(--yellow-glow); }
    .led-btn.yellow.on .led-state-label { color: var(--yellow-led); }

    /* RED */
    .led-btn.red.on { border-color: var(--red-led); background: #1a0008; box-shadow: 0 0 20px #ff2d5530, inset 0 0 30px #ff2d5510; }
    .led-btn.red.on .led-orb { background: var(--red-led); border-color: var(--red-led); box-shadow: 0 0 10px var(--red-glow), 0 0 24px var(--red-glow); }
    .led-btn.red.on .led-state-label { color: var(--red-led); }

    /* ---- DIVIDER ---- */
    .divider { height: 1px; background: linear-gradient(90deg, transparent, var(--border-neon), transparent); margin-bottom: 24px; }

    /* ---- ALL BUTTONS ---- */
    .all-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .all-btn {
      padding: 14px 10px;
      border-radius: 8px;
      border: 1px solid var(--border-neon);
      background: transparent;
      cursor: pointer;
      font-family: 'Orbitron', sans-serif;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--glow-strong);
      transition: all 0.2s ease;
      position: relative;
      overflow: hidden;
    }

    .all-btn::before {
      content: '';
      position: absolute; inset: 0;
      background: var(--border-neon);
      opacity: 0;
      transition: opacity 0.2s;
    }

    .all-btn:hover::before { opacity: 0.12; }
    .all-btn:active::before { opacity: 0.25; }
    .all-btn:hover { box-shadow: 0 0 16px var(--glow-purple), 0 0 32px #7b2fff30; color: #fff; }

    .all-btn.off-all { border-color: var(--text-dim); color: var(--text-dim); }
    .all-btn.off-all:hover { box-shadow: 0 0 12px #7a5f9950; color: var(--text-primary); }

    .btn-icon { display: block; font-size: 1.1rem; margin-bottom: 5px; }

    /* ---- OSCILLATE SECTION ---- */
    .oscillate-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 24px;
    }

    .osc-btn {
      position: relative;
      padding: 18px 10px 14px;
      border-radius: 8px;
      border: 1px solid var(--off-border);
      background: var(--off-color);
      cursor: pointer;
      font-family: 'Orbitron', sans-serif;
      font-size: 0.6rem;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--text-dim);
      transition: all 0.3s ease;
      overflow: hidden;
      outline: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }

    /* The dual-orb row inside osc button */
    .osc-orbs {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .osc-orb {
      width: 16px; height: 16px;
      border-radius: 50%;
      border: 2px solid var(--off-border);
      background: #1a1a2e;
      transition: all 0.3s ease;
      flex-shrink: 0;
    }

    .osc-arrow {
      font-size: 0.75rem;
      color: var(--text-dim);
      transition: color 0.3s;
    }

    /* Active oscillating state — driven by JS classes */
    /* Red→Blue button: osc-btn.rb */
    .osc-btn.rb.active {
      border-color: var(--red-led);
      color: var(--text-primary);
    }
    .osc-btn.rb.active .osc-arrow { color: var(--glow-strong); }

    /* phase A: red lit, blue dim */
    .osc-btn.rb.active.phase-a .osc-orb:first-child {
      background: var(--red-led);
      border-color: var(--red-led);
      box-shadow: 0 0 8px var(--red-glow), 0 0 18px var(--red-glow);
    }
    .osc-btn.rb.active.phase-a .osc-orb:last-child {
      background: #1a1a2e;
      border-color: var(--off-border);
      box-shadow: none;
    }
    .osc-btn.rb.active.phase-a {
      box-shadow: 0 0 18px #ff2d5530, inset 0 0 20px #ff2d5510;
    }

    /* phase B: blue lit, red dim */
    .osc-btn.rb.active.phase-b .osc-orb:first-child {
      background: #1a1a2e;
      border-color: var(--off-border);
      box-shadow: none;
    }
    .osc-btn.rb.active.phase-b .osc-orb:last-child {
      background: var(--blue-led);
      border-color: var(--blue-led);
      box-shadow: 0 0 8px var(--blue-glow), 0 0 18px var(--blue-glow);
    }
    .osc-btn.rb.active.phase-b {
      box-shadow: 0 0 18px #00cfff30, inset 0 0 20px #00cfff10;
      border-color: var(--blue-led);
    }

    /* Blue→Red button: osc-btn.br — opposite phase */
    .osc-btn.br.active {
      border-color: var(--blue-led);
      color: var(--text-primary);
    }
    .osc-btn.br.active .osc-arrow { color: var(--glow-strong); }

    /* phase A: blue lit, red dim */
    .osc-btn.br.active.phase-a .osc-orb:first-child {
      background: var(--blue-led);
      border-color: var(--blue-led);
      box-shadow: 0 0 8px var(--blue-glow), 0 0 18px var(--blue-glow);
    }
    .osc-btn.br.active.phase-a .osc-orb:last-child {
      background: #1a1a2e;
      border-color: var(--off-border);
      box-shadow: none;
    }
    .osc-btn.br.active.phase-a {
      box-shadow: 0 0 18px #00cfff30, inset 0 0 20px #00cfff10;
    }

    /* phase B: red lit, blue dim */
    .osc-btn.br.active.phase-b .osc-orb:first-child {
      background: #1a1a2e;
      border-color: var(--off-border);
      box-shadow: none;
    }
    .osc-btn.br.active.phase-b .osc-orb:last-child {
      background: var(--red-led);
      border-color: var(--red-led);
      box-shadow: 0 0 8px var(--red-glow), 0 0 18px var(--red-glow);
    }
    .osc-btn.br.active.phase-b {
      box-shadow: 0 0 18px #ff2d5530, inset 0 0 20px #ff2d5510;
      border-color: var(--red-led);
    }

    .osc-label { font-size: 0.55rem; letter-spacing: 0.2em; }

    /* ---- FOOTER ---- */
    .panel-footer { margin-top: 28px; text-align: center; font-size: 0.65rem; letter-spacing: 0.2em; color: var(--text-dim); opacity: 0.6; }

    /* ---- TOAST ---- */
    .toast {
      position: fixed;
      bottom: 30px; left: 50%;
      transform: translateX(-50%) translateY(20px);
      background: var(--bg-card);
      border: 1px solid var(--border-neon);
      color: var(--glow-strong);
      font-family: 'Orbitron', sans-serif;
      font-size: 0.65rem;
      letter-spacing: 0.2em;
      padding: 10px 24px;
      border-radius: 4px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s, transform 0.3s;
      box-shadow: 0 0 20px #7b2fff40;
      white-space: nowrap;
    }
    .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
  </style>
</head>
<body>

  <header>
    <p class="header-eyebrow">BCMS · GPIO Control</p>
    <h1>LED <span>Control</span><br>Panel</h1>
    <div class="header-line"></div>
  </header>

  <div class="status-bar">
    <div class="status-dot" id="statusDot"></div>
    <span id="statusText">CONNECTING...</span>
  </div>

  <div class="panel">
    <p class="section-label">// Individual Control</p>

    <div class="led-grid">
      <button class="led-btn blue" id="btn-BLUE" onclick="toggleLED('BLUE')">
        <div class="led-orb"></div>
        <div class="led-info">
          <span class="led-label">Blue LED</span>
          <span class="led-pin">GPIO D27</span>
        </div>
        <span class="led-state-label" id="state-BLUE">OFF</span>
      </button>

      <button class="led-btn yellow" id="btn-YELLOW" onclick="toggleLED('YELLOW')">
        <div class="led-orb"></div>
        <div class="led-info">
          <span class="led-label">Yellow LED</span>
          <span class="led-pin">GPIO D26</span>
        </div>
        <span class="led-state-label" id="state-YELLOW">OFF</span>
      </button>

      <button class="led-btn red" id="btn-RED" onclick="toggleLED('RED')">
        <div class="led-orb"></div>
        <div class="led-info">
          <span class="led-label">Red LED</span>
          <span class="led-pin">GPIO D25</span>
        </div>
        <span class="led-state-label" id="state-RED">OFF</span>
      </button>
    </div>

    <div class="divider"></div>
    <p class="section-label">// Global Control</p>

    <div class="all-grid">
      <button class="all-btn" onclick="setAll(1)">
        <span class="btn-icon">◈</span>
        TURN ALL ON
      </button>
      <button class="all-btn off-all" onclick="setAll(0)">
        <span class="btn-icon">◉</span>
        TURN ALL OFF
      </button>
    </div>

    <div class="divider" style="margin-top:24px;"></div>
    <p class="section-label">// Oscillate Mode</p>

    <div class="oscillate-grid">

      <!-- Button 1: Red → Blue -->
      <button class="osc-btn rb" id="osc-rb" onclick="toggleOsc('rb')">
        <div class="osc-orbs">
          <div class="osc-orb"></div>
          <span class="osc-arrow">⇄</span>
          <div class="osc-orb"></div>
        </div>
        <span class="osc-label" id="osc-rb-label">RED → BLUE</span>
      </button>

      <!-- Button 2: Blue → Red (opposite phase) -->
      <button class="osc-btn br" id="osc-br" onclick="toggleOsc('br')">
        <div class="osc-orbs">
          <div class="osc-orb"></div>
          <span class="osc-arrow">⇄</span>
          <div class="osc-orb"></div>
        </div>
        <span class="osc-label" id="osc-br-label">BLUE → RED</span>
      </button>

    </div>

    <p class="panel-footer">BCMS · AUTO-SYNC 2s</p>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    const API_URL = "https://ics-dev.io/bcms/led_api.php";

    let states = { BLUE: 0, YELLOW: 0, RED: 0 };

    // ── Oscillate state ──────────────────────────
    let oscTimers  = { rb: null, br: null };
    let oscActive  = { rb: false, br: false };
    let oscPhase   = { rb: 'a', br: 'a' };   // 'a' or 'b'
    const OSC_INTERVAL = 500; // 0.5 sec chain delay

    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 2000);
    }

    function updateUI(data) {
      for (const [name, info] of Object.entries(data)) {
        states[name] = info.state;
        const btn = document.getElementById('btn-' + name);
        const lbl = document.getElementById('state-' + name);
        if (!btn) continue;
        if (info.state) {
          btn.classList.add('on');
          lbl.textContent = 'ON';
        } else {
          btn.classList.remove('on');
          lbl.textContent = 'OFF';
        }
      }
    }

    async function fetchStates() {
      try {
        const res  = await fetch(API_URL, { cache: 'no-store' });
        const data = await res.json();
        updateUI(data);
        document.getElementById('statusDot').classList.add('online');
        document.getElementById('statusText').textContent = 'CONNECTED · SYNCED';
      } catch {
        document.getElementById('statusDot').classList.remove('online');
        document.getElementById('statusText').textContent = 'CONNECTION ERROR';
      }
    }

    async function toggleLED(name) {
      const newState = states[name] ? 0 : 1;
      try {
        await fetch(API_URL, {
          method:  'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify({ led: name, state: newState })
        });
        showToast(name + ' LED → ' + (newState ? 'ON' : 'OFF'));
        await fetchStates();
      } catch {
        showToast('ERROR: Could not reach server');
      }
    }

    async function setAll(state) {
      try {
        await fetch(API_URL, {
          method:  'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify({ all: state })
        });
        showToast('ALL LEDs → ' + (state ? 'ON' : 'OFF'));
        await fetchStates();
      } catch {
        showToast('ERROR: Could not reach server');
      }
    }

    // ── Oscillate logic ──────────────────────────────────────

    async function sendOscState(redState, blueState) {
      // Fire both updates concurrently
      await Promise.all([
        fetch(API_URL, {
          method:  'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify({ led: 'RED', state: redState })
        }),
        fetch(API_URL, {
          method:  'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify({ led: 'BLUE', state: blueState })
        })
      ]);
    }

    function stepOsc(id) {
      const btn = document.getElementById('osc-' + id);
      oscPhase[id] = oscPhase[id] === 'a' ? 'b' : 'a';

      // Update visual phase classes
      btn.classList.remove('phase-a', 'phase-b');
      btn.classList.add('phase-' + oscPhase[id]);

      // rb: phase-a = RED on, BLUE off | phase-b = RED off, BLUE on
      // br: phase-a = BLUE on, RED off | phase-b = BLUE off, RED on  (opposite)
      if (id === 'rb') {
        if (oscPhase[id] === 'a') sendOscState(1, 0);
        else                       sendOscState(0, 1);
      } else {
        if (oscPhase[id] === 'a') sendOscState(0, 1);
        else                       sendOscState(1, 0);
      }
    }

    function toggleOsc(id) {
      const btn   = document.getElementById('osc-' + id);
      const label = document.getElementById('osc-' + id + '-label');

      if (oscActive[id]) {
        // STOP
        clearInterval(oscTimers[id]);
        oscTimers[id] = null;
        oscActive[id] = false;
        btn.classList.remove('active', 'phase-a', 'phase-b');
        label.textContent = id === 'rb' ? 'RED → BLUE' : 'BLUE → RED';
        // Turn both LEDs off on stop
        sendOscState(0, 0);
        showToast('OSCILLATE ' + id.toUpperCase() + ' · STOPPED');
      } else {
        // STOP the other one if running
        const other = id === 'rb' ? 'br' : 'rb';
        if (oscActive[other]) toggleOsc(other);

        // START
        oscActive[id] = true;
        oscPhase[id]  = 'a';
        btn.classList.add('active', 'phase-a');
        label.textContent = '● RUNNING';

        // Immediate first step then interval
        stepOsc(id);
        oscTimers[id] = setInterval(() => stepOsc(id), OSC_INTERVAL);
        showToast('OSCILLATE ' + id.toUpperCase() + ' · RUNNING');
      }
    }

    fetchStates();
    setInterval(fetchStates, 2000);
  </script>
</body>
</html>
