// VARGR CORE ENGINE v2.0
const consoleOutput = document.getElementById('console-output');
const consoleInput = document.getElementById('console-input');

// Simulate Live Intercepts via AJAX (or mock)
function fetchLiveIntercepts() {
    const intercepts = [
        "[ 03:14 ] UNKNOWN_SDR_SIGNAL detected at 1090MHz...",
        "[ 03:15 ] Brute-force attempt blocked on Valhalla_Core...",
        "[ 03:16 ] Contract updated: DB_EXFIL available in Sector-G...",
        "[ 03:17 ] Tor Circuit stabilized: Node_09 -> Node_44"
    ];
    let i = 0;
    setInterval(() => {
        const interceptDiv = document.getElementById('live-intercept');
        interceptDiv.innerHTML = `<span class="text-berserker">></span> ${intercepts[i % intercepts.length]}`;
        i++;
    }, 3000);
}

// Console Logic
consoleInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        const cmd = consoleInput.value;
        const p = document.createElement('p');
        p.className = "mb-1 text-secondary";
        p.innerHTML = `<span class="text-info">vargr@valhalla:~$</span> ${cmd}`;
        consoleOutput.appendChild(p);
        
        // Custom Command Logic
        if (cmd === 'scan') {
            const scanLog = document.createElement('p');
            scanLog.className = "text-success mb-1";
            scanLog.innerHTML = "[ SCANNING_LOCAL_NETWORK... ] Found 4 targets.";
            consoleOutput.appendChild(scanLog);
        }
        
        consoleInput.value = '';
        consoleOutput.scrollTop = consoleOutput.scrollHeight;
    }
});

fetchLiveIntercepts();