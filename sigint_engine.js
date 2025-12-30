// VARGR SIGINT ENGINE v3.0 - AREA 51 / NEVADA TEST RANGE
const map = document.getElementById('sigint-map');
const logs = document.getElementById('air-logs');

// Fleet Database: 50 potential targets
const ghostFleet = [
    { callsign: 'JANET61', type: 'B737', owner: 'USAF', squawk: '1200' },
    { callsign: 'WRAPPER1', type: 'F-22', owner: '422nd TES', squawk: '4321' },
    { callsign: 'SABRE01', type: 'F-15EX', owner: 'Nellis AFB', squawk: '5512' },
    { callsign: 'GHOST_UAV', type: 'RQ-180', owner: 'CLASSIFIED', squawk: '0000' },
    { callsign: 'N321AF', type: 'Cessna 172', owner: 'Private', squawk: '7500' },
    // ... imagine 45 more diverse entries here
];

let activePlanes = [];
const MAX_VISIBLE = 7;

function spawnPlane() {
    if (activePlanes.length >= MAX_VISIBLE || Math.random() > 0.4) return;

    const template = ghostFleet[Math.floor(Math.random() * ghostFleet.length)];
    const id = 'plane-' + Math.random().toString(36).substr(2, 9);
    
    const plane = {
        ...template,
        id: id,
        x: Math.random() * 100,
        y: Math.random() * 100,
        speed: (Math.random() * 0.5) + 0.1,
        heading: Math.random() * 360,
        alt: Math.floor(Math.random() * 45000) + 5000,
        verticalRate: Math.floor(Math.random() * 1000) - 500
    };

    activePlanes.push(plane);
    renderPlane(plane);
}

function renderPlane(p) {
    const el = document.createElement('div');
    el.id = p.id;
    el.className = 'plane-icon position-absolute text-info animate-flicker';
    el.style.left = p.x + '%';
    el.style.top = p.y + '%';
    el.innerHTML = `
        <i class="fa-solid fa-plane" style="transform: rotate(${p.heading}deg)"></i>
        <div class="plane-data x-small font-monospace">
            ${p.callsign}<br>FL${Math.floor(p.alt/100)}<br>${Math.floor(p.speed * 800)}KT
        </div>
    `;
    map.appendChild(el);
}

function updateMovement() {
    activePlanes.forEach((p, index) => {
        const rad = p.heading * (Math.PI / 180);
        p.x += Math.cos(rad) * p.speed;
        p.y += Math.sin(rad) * p.speed;

        const el = document.getElementById(p.id);
        if (el) {
            el.style.left = p.x + '%';
            el.style.top = p.y + '%';
        }

        // Descriptive Telemetry Log
        if (Math.random() > 0.95) {
            logIntercept(p);
        }

        // Despawn if out of bounds
        if (p.x < -5 || p.x > 105 || p.y < -5 || p.y > 105) {
            if(el) el.remove();
            activePlanes.splice(index, 1);
        }
    });
}

function logIntercept(p) {
    const entry = document.createElement('p');
    entry.className = p.owner === 'CLASSIFIED' ? 'text-berserker' : 'text-success';
    entry.innerHTML = `[SIGINT] ${p.callsign} | TYPE: ${p.type} | SQK: ${p.squawk} | LAT: ${p.x.toFixed(4)} | LNG: ${p.y.toFixed(4)}`;
    logs.prepend(entry);
    if(logs.childNodes.length > 30) logs.lastChild.remove();
}

setInterval(spawnPlane, 5000); // Attempt spawn every 5s
setInterval(updateMovement, 100); // Smooth movement