<?php 
    $pageTitle = "VALHALLA_CORE // VARGR";
    include('header.php'); 
?>

<div id="bifrost-overlay"></div>
<div class="scanline"></div>

<main class="container-fluid px-lg-5 mt-4 animate-flicker">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center bg-black p-2 border-bottom border-info font-monospace x-small">
            <span><i class="fa-solid fa-microchip"></i> KERNEL: UBUNTU_25.04_LTS</span>
            <span class="vargr-glow text-uppercase">Vargr Command Interface v2.1</span>
            <span id="uptime-clock">UPTIME: 00:00:00</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="terminal-window mb-4">
                <h2 class="vargr-glow h6"><i class="fa-solid fa-list-check"></i> CONTRACT_BOARD [TX_ZONE]</h2>
                <div class="mt-3 font-monospace x-small">
                    <?php
                        $contracts = [
                            ["ON-SITE_BREACH [AUSTIN]", "$5,500"],
                            ["WEB_APP_PENTEST [DALLAS]", "$4,250"],
                            ["MOBILE_AUDIT [HOUSTON]", "$3,100"],
                            ["SOCIAL_ENG_OP [SATX]", "$2,800"],
                            ["OSINT_RECON [EL_PASO]", "$1,850"]
                        ];
                        foreach($contracts as $c) {
                            echo "<div class='p-2 border-bottom border-secondary d-flex justify-content-between hover-glow-red'>
                                    <span>{$c[0]}</span> <span class='text-success'>{$c[1]}</span>
                                  </div>";
                        }
                    ?>
                </div>
            </div>
            <div class="terminal-window border-info">
                <h2 class="vargr-glow h6"><i class="fa-solid fa-id-card"></i> OPERATIVE_ID</h2>
                <p class="x-small text-secondary mt-2 mb-0">VARGR // Ph.D CS</p>
                <p class="x-small text-info">cEH | OSCP | ISC2</p>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="terminal-window d-flex flex-column" style="min-height: 550px;">
                <div id="terminal-output" class="flex-grow-1 overflow-auto mb-3 font-monospace">
                    <p class="text-info">[ SYSTEM_BOOT_SUCCESS ]</p>
                    <p class="text-secondary">Welcome, Vargr. Type 'help' for available protocols.</p>
                </div>
                <div class="d-flex border-top border-secondary pt-2">
                    <span class="text-info me-2 font-monospace">vargr@valhalla:~$</span>
                    <input type="text" id="vti-input" class="bg-transparent border-0 text-white w-100 outline-none font-monospace" autofocus autocomplete="off">
                </div>
            </div>
        </div>
    </div>
</main>

<script src="vargr_vti.js"></script>
<?php include('footer.php'); ?>