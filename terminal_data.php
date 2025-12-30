<?php
$cmd = $_GET['cmd'] ?? '';

switch($cmd) {
    case 'help':
        echo "AVAILABLE_PROTOCOLS:<br>-- whoami: Operative history/credentials<br>-- contact: Encrypted comms<br>-- hire_vargr: Contract terms<br>-- clear: Flush terminal";
        break;

    case 'whoami':
        echo "<span class='text-info'>VARGR // Ph.D Computer Science</span><br>";
        echo "CERTS: OSCP, cEH, ISC2<br>";
        echo "ORIGIN: Escaped a reality of neglect into the sanctuary of the code. Found power in the wires where there was none in the world. Former Anon/Lizard Squad veteran. Now: Pure Mercenary.";
        break;

    case 'hire_vargr':
        echo "<span class='text-berserker'>MERCENARY_SOP_v4.2</span><br>";
        echo "TERMS: 50% Upfront (XMR). No Refunds. No Trace.<br>";
        echo "SERVICES: Physical Breaches, Web/Mobile Audits, OSINT Recon.<br>";
        echo "PAYMENT: Bitcoin: 38A6LWLj4JvG1HjhB9DXqwGvbBoZWCvP12<br>";
        echo "PLEASE NOTE: Prices are subjected to change based on target complexity and risk assessment and location (where applicable).";
        break;

    case 'contact':
        echo "EMAIL_RELAY: vargr@blacktracelabs.com<br>SIGNAL_MESSAGES: [https://signal.me/#eu/emgO1-ZsC7iiT5fpNQLIPPvZ4EiKqytsu6Vv031sEDvpOm5jgJBNOI1snrYsm4Pg]<br>SESSION: [REDACTED]";
        break;

    default:
        echo "<span class='text-warning'>Unknown Protocol: {$cmd}</span>";
}
?>