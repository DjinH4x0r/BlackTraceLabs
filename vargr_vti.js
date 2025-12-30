const output = document.getElementById('terminal-output');
const input = document.getElementById('vti-input');

// Handle Input
input.addEventListener('keydown', async (e) => {
    if (e.key === 'Enter') {
        const cmd = input.value.toLowerCase().trim();
        input.value = '';

        // Print User Command
        const p = document.createElement('p');
        p.innerHTML = `<span class="text-info">vargr@valhalla:~$</span> ${cmd}`;
        output.appendChild(p);

        if (cmd === 'clear') {
            output.innerHTML = '';
        } else {
            processCommand(cmd);
        }
        output.scrollTop = output.scrollHeight;
    }
});

async function processCommand(cmd) {
    printLoader();
    try {
        const response = await fetch(`terminal_data.php?cmd=${cmd}`);
        const data = await response.text();
        // Remove loader and print data
        const loaders = document.querySelectorAll('.loader');
        loaders.forEach(l => l.remove());
        
        const responseDiv = document.createElement('div');
        responseDiv.className = "mb-3 animate-type";
        responseDiv.innerHTML = data;
        output.appendChild(responseDiv);
    } catch (err) {
        printOutput("<span class='text-danger'>ERROR: Lnk_Failed.</span>");
    }
    output.scrollTop = output.scrollHeight;
}

function printLoader() {
    const l = document.createElement('p');
    l.className = "loader text-secondary x-small";
    l.innerHTML = "[ BUSY ] Communicating with Asgard Shield...";
    output.appendChild(l);
}