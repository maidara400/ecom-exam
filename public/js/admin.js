/* ── DATE ── */
function updateDate() {
  const now = new Date();
  const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
  const full = now.toLocaleDateString('fr-FR', opts);
  const h = String(now.getHours()).padStart(2,'0');
  const m = String(now.getMinutes()).padStart(2,'0');
  document.getElementById('live-date').textContent = `${full} — ${h}:${m}`;
  const short = now.toLocaleDateString('fr-FR', { day:'2-digit', month:'short', year:'numeric' });
  document.getElementById('chip-date').textContent = short;
}
updateDate();
setInterval(updateDate, 30000);

/* ── COUNTER ANIMATION ── */
function animateCount(el, end, suffix = '', duration = 1200) {
  let start = 0;
  const step = end / (duration / 16);
  const timer = setInterval(() => {
    start += step;
    if (start >= end) { start = end; clearInterval(timer); }
    const val = Math.floor(start);
    el.textContent = val.toLocaleString('fr-FR') + suffix;
  }, 16);
}

window.addEventListener('load', () => {
  animateCount(document.getElementById('rev-val'), 1521800, ' FCFA');
  animateCount(document.getElementById('ord-val'), 284);
  animateCount(document.getElementById('usr-val'), 1437);
  animateCount(document.getElementById('cart-val'), 93);
  drawChart();
});

/* ── CHART ── */
function drawChart() {
  const svg = document.getElementById('chart');
  const W = svg.parentElement.offsetWidth - 48;
  svg.setAttribute('viewBox', `0 0 ${W} 200`);

  const revData  = [180, 240, 195, 310, 270, 380, 352];
  const ordData  = [18, 27, 22, 38, 31, 46, 41];
  const days     = ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'];
  const padL = 44, padR = 16, padT = 16, padB = 32;
  const W2 = W - padL - padR;
  const H2 = 200 - padT - padB;

  const maxRev = Math.max(...revData);
  const maxOrd = Math.max(...ordData);

  const rx = (i) => padL + (i / (revData.length - 1)) * W2;
  const ry = (v) => padT + H2 - (v / maxRev) * H2;
  const oy = (v) => padT + H2 - (v / maxOrd) * H2;

  let html = '';

  /* grid lines */
  for (let i = 0; i <= 4; i++) {
    const y = padT + (H2 / 4) * i;
    html += `<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#1e2a3a" stroke-width="1"/>`;
  }

  /* revenue area */
  const revPts = revData.map((v,i) => `${rx(i)},${ry(v)}`).join(' ');
  const revArea = `${rx(0)},${ry(0)} ${revPts} ${rx(revData.length-1)},${ry(0)}`;
  html += `
    <defs>
      <linearGradient id="gRev" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#00c2ff" stop-opacity="0.25"/>
        <stop offset="100%" stop-color="#00c2ff" stop-opacity="0"/>
      </linearGradient>
      <linearGradient id="gOrd" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#00e5a0" stop-opacity="0.2"/>
        <stop offset="100%" stop-color="#00e5a0" stop-opacity="0"/>
      </linearGradient>
    </defs>
    <polygon points="${revArea}" fill="url(#gRev)"/>
    <polyline points="${revPts}" fill="none" stroke="#00c2ff" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
  `;

  /* orders area */
  const ordPts = ordData.map((v,i) => `${rx(i)},${oy(v)}`).join(' ');
  const ordArea = `${rx(0)},${oy(0)} ${ordPts} ${rx(ordData.length-1)},${oy(0)}`;
  html += `
    <polygon points="${ordArea}" fill="url(#gOrd)"/>
    <polyline points="${ordPts}" fill="none" stroke="#00e5a0" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke-dasharray="6,3"/>
  `;

  /* dots + labels */
  revData.forEach((v, i) => {
    html += `<circle cx="${rx(i)}" cy="${ry(v)}" r="4" fill="#00c2ff" stroke="#0d1117" stroke-width="2"/>`;
    html += `<text x="${rx(i)}" y="${padT + H2 + 20}" text-anchor="middle" font-family="JetBrains Mono" font-size="9.5" fill="#4a5568">${days[i]}</text>`;
  });

  /* Y labels */
  for (let i = 0; i <= 4; i++) {
    const v = Math.round((maxRev / 4) * (4 - i));
    const y = padT + (H2 / 4) * i;
    html += `<text x="${padL - 6}" y="${y + 4}" text-anchor="end" font-family="JetBrains Mono" font-size="8.5" fill="#4a5568">${v >= 1000 ? (v/1000).toFixed(0)+'k' : v}</text>`;
  }

  svg.innerHTML = html;
}

window.addEventListener('resize', drawChart);

/* ── SIDEBAR TOGGLE ── */
function toggleSidebar() {
  const sb = document.getElementById('sidebar');
  const ov = document.getElementById('overlay');
  const open = sb.classList.toggle('open');
  ov.classList.toggle('visible', open);
}

/* ── NAV ACTIVE ── */
document.querySelectorAll('.nav-item').forEach(item => {
  item.addEventListener('click', () => {
    document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
    item.classList.add('active');
    if (window.innerWidth < 900) toggleSidebar();
  });
});


/* ══════════════════════════════════════
   DROPDOWN FUNCTIONALITY
══════════════════════════════════════ */

// Toggle dropdown
function toggleDropdown(button) {
  const dropdown = button.closest('.nav-dropdown');
  const menu = dropdown.querySelector('.dropdown-menu');
  const isOpen = button.classList.contains('open');
  
  // Fermer tous les autres dropdowns
  document.querySelectorAll('.nav-dropdown-toggle').forEach(toggle => {
    if (toggle !== button) {
      toggle.classList.remove('open');
      const otherMenu = toggle.closest('.nav-dropdown').querySelector('.dropdown-menu');
      otherMenu.classList.remove('show');
    }
  });
  
  // Toggle le dropdown actuel
  if (isOpen) {
    button.classList.remove('open');
    menu.classList.remove('show');
  } else {
    button.classList.add('open');
    menu.classList.add('show');
  }
}

// Fermer au clic extérieur
document.addEventListener('click', function(e) {
  if (!e.target.closest('.nav-dropdown')) {
    document.querySelectorAll('.nav-dropdown-toggle').forEach(toggle => {
      toggle.classList.remove('open');
      const menu = toggle.closest('.nav-dropdown').querySelector('.dropdown-menu');
      menu.classList.remove('show');
    });
  }
});

// Fermer au clic sur un item
document.querySelectorAll('.dropdown-item').forEach(item => {
  item.addEventListener('click', function() {
    const dropdown = this.closest('.nav-dropdown');
    const toggle = dropdown.querySelector('.nav-dropdown-toggle');
    const menu = dropdown.querySelector('.dropdown-menu');
    
    toggle.classList.remove('open');
    menu.classList.remove('show');
  });
});

// Détecter la page active
document.addEventListener('DOMContentLoaded', function() {
  const currentUrl = window.location.href;
  
  document.querySelectorAll('.dropdown-item').forEach(item => {
    if (item.href === currentUrl) {
      item.classList.add('active');
      
      // Mettre en évidence le toggle parent
      const dropdown = item.closest('.nav-dropdown');
      if (dropdown) {
        const toggle = dropdown.querySelector('.nav-dropdown-toggle');
        if (toggle) {
          toggle.style.background = 'rgba(0,194,255,0.05)';
        }
      }
    }
  });
});