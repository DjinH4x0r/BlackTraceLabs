<footer class="bg-dark text-light py-5 mt-auto border-top border-secondary">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="vargr-glow mb-3"><i class="fa-brands fa-wolf-pack-battalion"></i>BLACK TRACE LABS</h5>
                <p class="small text-secondary">
                    Specialized in Signal Intelligence (SIGINT), Cyber Auditing, and Offensive Security Operations. Operating from the seat of Valhalla.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-secondary"><i class="fa-brands fa-github fa-lg"></i></a>
                    <a href="#" class="text-secondary"><i class="fa-brands fa-discord fa-lg"></i></a>
                    <a href="#" class="text-secondary"><i class="fa-solid fa-envelope fa-lg"></i></a>
                </div>
            </div>

            <div class="col-md-4 px-lg-5">
                <h5 class="text-uppercase small fw-bold mb-3" style="letter-spacing: 2px;">Navigation</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php" class="text-decoration-none text-secondary hover-cyan">> Dashboard</a></li>
                    <li class="mb-2"><a href="ops.php" class="text-decoration-none text-secondary hover-cyan">> Active Ops</a></li>
                    <li class="mb-2"><a href="sigint.php" class="text-decoration-none text-secondary hover-cyan">> SDR Monitor</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5 class="text-uppercase small fw-bold mb-3" style="letter-spacing: 2px;">System Status</h5>
                <div class="bg-black p-3 border border-secondary rounded shadow-sm">
                    <ul class="list-unstyled mb-0" style="font-family: 'JetBrains Mono', monospace; font-size: 0.75rem;">
                        <li class="d-flex justify-content-between mb-1">
                            <span>UPLINK:</span> <span class="text-success">ENCRYPTED</span>
                        </li>
                        <li class="d-flex justify-content-between mb-1">
                            <span>VALHALLA CORE:</span> <span class="text-info">STABLE</span>
                        </li>
                        <li class="d-flex justify-content-between mb-1">
                            <span>VPN TUNNEL:</span> <span class="text-success">ACTIVE</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>SQLMAP THREADS:</span> <span class="text-warning">LISTENING...</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="my-4 border-secondary">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small text-secondary mb-0">
                    &copy; <?php echo date("Y"); ?> Black Trace Labs. All Rights Reserved. 
                    <span class="ms-2 d-none d-sm-inline">|</span> 
                    <span class="text-info ms-2">Authorized Operative: <?php echo $username ?? 'Vargr'; ?></span>
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="small text-secondary mb-0" id="live-clock"></p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function updateClock() {
        const now = new Date();
        const time = now.toISOString().replace('T', ' ').substring(0, 19);
        document.getElementById('live-clock').innerHTML = `<i class="fa-solid fa-microchip me-1"></i> SYSTIME: ${time} UTC`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

</body>
</html>