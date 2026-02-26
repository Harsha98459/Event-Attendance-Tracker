<?php
// 1. Data Logic
$rows = file("data.csv");
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0 && isset($rows[$id - 1])) {
    unset($rows[$id - 1]);
    file_put_contents("data.csv", implode("", $rows));
}

// 2. Creative Transition (The "System Purge" Effect)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Purge | Event Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Grotesk:wght@300&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #0f172a;
            background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            color: white;
            overflow: hidden;
        }

        .delete-container {
            text-align: center;
            animation: containerExit 0.4s ease forwards 1.6s;
        }

        /* MASSIVE ATTRACTIVE TITLE */
        .purge-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 80px; /* Big Size */
            letter-spacing: 10px;
            margin: 0;
            color: #ff4b2b;
            text-shadow: 0 0 20px rgba(255, 75, 43, 0.4);
            animation: glitch 0.3s infinite alternate;
        }

        .status-text {
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: -10px;
        }

        /* NEON LOADER */
        .loader-bar {
            width: 350px;
            height: 2px;
            background: rgba(255, 255, 255, 0.05);
            margin: 40px auto;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .loader-fill {
            position: absolute;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #ff4b2b, #ff9068);
            box-shadow: 0 0 15px #ff4b2b;
            animation: fillProgress 1.5s cubic-bezier(0.65, 0, 0.35, 1) forwards;
        }

        /* ANIMATION KEYFRAMES */
        @keyframes glitch {
            0% { transform: skew(0deg); }
            20% { transform: skew(-2deg); opacity: 0.8; }
            40% { transform: skew(2deg); }
            100% { transform: skew(0deg); }
        }

        @keyframes fillProgress {
            to { width: 100%; }
        }

        @keyframes containerExit {
            to { opacity: 0; transform: scale(1.1); filter: blur(10px); }
        }

        /* Background Decorative Elements */
        .scan-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: rgba(255, 75, 43, 0.1);
            top: 0;
            animation: scan 3s linear infinite;
        }

        @keyframes scan {
            from { top: 0%; }
            to { top: 100%; }
        }
    </style>
    <meta http-equiv="refresh" content="1.8;url=view.php">
</head>
<body>
    <div class="scan-line"></div>
    <div class="delete-container">
        <h1 class="purge-title">REMOVING</h1>
        <p class="status-text">Database Integrity Check in Progress</p>
        
        <div class="loader-bar">
            <div class="loader-fill"></div>
        </div>
        
        <p style="color: #64748b; font-size: 12px; font-weight: bold;">RECORD ID: <?php echo $id; ?> PURGED</p>
    </div>
</body>
</html>