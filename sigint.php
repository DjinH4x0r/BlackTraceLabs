<?php 
    $pageTitle = "SIGINT // AREA 51 // LIVE_FEED";
    include('header.php'); 
?>

<div class="container-fluid px-0 overflow-hidden">
    <div class="row g-0">
        <div class="col-lg-3 bg-black border-end border-berserker vh-100 p-3 z-index-top">
            <h5 class="vargr-glow mb-1 text-uppercase"><i class="fa-solid fa-radiation"></i> Recon_Sector_51</h5>
            <div id="air-logs" class="font-monospace text-secondary x-small h-75 mt-4 overflow-auto custom-scrollbar">
                <p class="text-info">[ SYSTEM ] Bypassing mil-net encryption...</p>
                <p class="text-success">[ OK ] Satellite Uplink 115.8W Stable.</p>
            </div>
        </div>

        <div class="col-lg-9 position-relative vh-100" id="map-container">
            <div id="sigint-map" class="vh-100 position-relative shadow-inner">
                <div id="plane-layer"></div> 
                <div class="radar-sweep"></div>
            </div>

            <style>
            #sigint-map {
                background-image: url('roswell.png'); /* Your screenshot */
                background-size: cover;
                background-position: center;
                filter: brightness(0.5) contrast(1.2) sepia(0.2) hue-rotate(140deg); /* The 'Night Vision' look */
            }
            </style>

            <div class="radar-sweep"></div>
            <div id="plane-layer"></div> <div class="position-absolute top-0 end-0 p-3 font-monospace text-info z-index-top text-end">
                <p class="mb-0">OBJ_ID: GROOM_LAKE_FACILITY</p>
                <p class="mb-0">SCAN_FREQ: 1090MHz</p>
                <div class="text-berserker animate-flicker mt-2">[!] UNKNOWN_SIG_DETECTED</div>
            </div>

            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark-opacity border-top border-berserker font-monospace x-small d-flex justify-content-between z-index-top">
                <span class="text-info"><i class="fa-solid fa-satellite-dish"></i> DATA_LINK: MIL-STD-ACTIVE</span>
                <span class="text-white">COORDS: 37°14'06.0"N 115°48'40.0"W</span>
                <span class="text-success">DECRYPT_KEY: VARGR_ALPHA_01</span>
            </div>
        </div>
    </div>
</div>

<script src="sigint_engine.js"></script>
<?php include('footer.php'); ?>