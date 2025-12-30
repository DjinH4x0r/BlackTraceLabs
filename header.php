<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo $pageTitle ?? 'Black Trace Labs | Signal Intelligence & Cyber Security'; ?></title>
    <meta name="description" content="<?php echo $pageDesc ?? 'Elite cyber auditing, SQL exploitation, and Signal Intelligence (SIGINT) operations.'; ?>">
    <meta name="keywords" content="<?php echo $pageKeys ?? 'Cyber Security, SQLMap, RTL-SDR, Vargr, Black Trace Labs'; ?>">
    <meta name="author" content="Vargr">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;700&family=JetBrains+Mono:wght@300&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="gui.css">

    <style>
        body {
            background-color: #0b0b0b; /* Obsidian */
            color: #e0e0e0;
            font-family: 'Exo 2', sans-serif;
        }
        .vargr-glow {
            color: #00f3ff; /* Cyan Neon */
            text-shadow: 0 0 10px rgba(0, 243, 255, 0.7);
            font-family: 'Orbitron', sans-serif;
        }
        .navbar-dark {
            background-color: rgba(0, 0, 0, 0.9);
            border-bottom: 1px solid #333;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand vargr-glow" href="index.php">
            <i class="fa-brands fa-wolf-pack-battalion"></i> BLACK TRACE LABS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-uppercase" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase" href="ops.php">Operations</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase" href="sigint.php">SIGINT</a></li>
                <li class="nav-item"><a class="nav-link text-uppercase btn btn-outline-info ms-lg-3" href="login.php">Access Valhalla</a></li>
            </ul>
        </div>
    </div>
</nav>