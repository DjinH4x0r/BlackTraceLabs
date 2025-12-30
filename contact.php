const terminal = document.getElementById('terminal-output');
const input = document.getElementById('vti-input');

input.addEventListener('keydown', async (e) => {
    if (e.key === 'Enter') {
        const cmd = input.value.toLowerCase().trim();
        input.value = '';

        // Append user command to terminal
        const userLine = document.createElement('p');
        userLine.innerHTML = `<span class="text-info">vargr@valhalla:~$</span> ${cmd}`;
        terminal.appendChild(userLine);

        // Command Switch
        switch(cmd) {
            case 'help':
                printOutput("Available Commands: whoami, contact, hire_vargr, clear");
                break;
            case 'clear':
                terminal.innerHTML = '';
                break;
            case 'whoami':
            case 'contact':
            case 'hire_vargr':
                // AJAX FETCH FROM SUB-PAGES
                try {
                    const response = await fetch(`terminal_data.php?cmd=${cmd}`);
                    const data = await response.text();
                    printOutput(data);
                } catch (err) {
                    printOutput("<span class='text-danger'>ERROR: Data link severed.</span>");
                }
                break;
            default:
                printOutput(`<span class='text-warning'>Unknown command: ${cmd}</span>`);
        }
        terminal.scrollTop = terminal.scrollHeight;
    }
});

function printOutput(text) {
    const div = document.createElement('div');
    div.className = "mb-2 terminal-entry";
    div.innerHTML = text;
    terminal.appendChild(div);
}