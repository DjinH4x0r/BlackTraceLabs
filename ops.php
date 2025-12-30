<?php 
    $pageTitle = "ACTIVE_OPS // BLACK TRACE LABS";
    include('header.php'); 
?>

<main class="container-fluid px-lg-5 mt-4">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="display-4 vargr-glow border-bottom border-berserker d-inline-block pb-2">ACTIVE_WAR_THEATER</h1>
            <p class="font-monospace text-secondary x-small mt-2 tracking-widest">
                [ STATUS: AGGRESSIVE_RECON ] // [ OPERATIVE: VARGR ]
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="terminal-window border-berserker h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-info mb-0">OP_FENRIR</h5>
                    <span class="badge bg-danger pulse-red">IN_PROGRESS</span>
                </div>
                <p class="x-small text-secondary mb-3">Target: [REDACTED] Infrastructure Audit. Executing SQLMap protocols to identify lateral movement pathways.</p>
                <div class="progress bg-black border border-secondary mb-3" style="height: 6px;">
                    <div class="progress-bar bg-berserker" style="width: 65%"></div>
                </div>
                <ul class="list-unstyled x-small font-monospace text-secondary">
                    <li>> PHASE: Infiltration</li>
                    <li>> NODES_BREACHED: 14</li>
                    <li>> CURRENT_LOAD: 8.4GB/s</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="terminal-window h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-info mb-0">OP_JORMUNGANDR</h5>
                    <span class="badge bg-info">SIGNAL_LOCK</span>
                </div>
                <p class="x-small text-secondary mb-3">Tracking ADS-B air traffic via RTL-SDR Blog V4. Monitoring local radio frequencies for unencrypted telemetry.</p>
                <div class="bg-black p-2 border border-secondary rounded mb-3 text-center">
                    <i class="fa-solid fa-satellite-dish fa-2x text-info radar-spin"></i>
                </div>
                <ul class="list-unstyled x-small font-monospace text-secondary">
                    <li>> SENSOR: RTL-SDR_V4</li>
                    <li>> GAIN: 49.6dB</li>
                    <li>> ACTIVE_TRAFFIC: 12_AIRCRAFT</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="terminal-window h-100 border-success">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-info mb-0">OP_VALKYRIE</h5>
                    <span class="badge bg-success">SECURE</span>
                </div>
                <p class="x-small text-secondary mb-3">Deploying Asgard Shield protocols. Monitoring [REDACTED] Core for brute-force signatures, SQL Injection Attacks, XSS Cross Filtering, and more. Fail2Ban active.</p>
                <div class="d-flex justify-content-around mt-4">
                    <i class="fa-solid fa-shield-virus text-success fa-2x"></i>
                    <i class="fa-solid fa-user-secret text-info fa-2x"></i>
                    <i class="fa-solid fa-vault text-secondary fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>