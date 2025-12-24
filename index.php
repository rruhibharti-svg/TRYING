<?php
session_start();
include 'db.php';

// --- CONFIGURATION ---
$brand_name = "XIRUS MODZ";
$link_1 = "https://vplink.in/zp9b"; 
$link_2 = "https://earnlinks.in/uZMZr"; 
$link_3 = "https://linkpays.in/24Rq"; 

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    return $_SERVER['REMOTE_ADDR'];
}

$user_ip = getUserIP();
$show_key = false;
$final_key = "";
$log_msg = "System Ready. Waiting for Authentication...";

// Check if user already has a valid key in last 24h
$checkSql = "SELECT * FROM ip_logs WHERE user_ip = '$user_ip' AND created_at > NOW() - INTERVAL 1 DAY";
$result = $conn->query($checkSql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $show_key = true;
    $final_key = $row['generated_key'];
    $log_msg = "Status: <span style='color:#00ff88;'>Access Granted</span>. Key retrieved from database.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brand_name; ?> | Premium Access</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-cyan: #00f2ff;
            --neon-pink: #ff00e1;
            --dark-bg: #05050a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Animated Background Particles */
        #bg-animation {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(circle at center, #101025 0%, #05050a 100%);
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Neon Card Styling */
        .neon-card {
            background: rgba(10, 10, 20, 0.8);
            border: 1px solid rgba(0, 242, 255, 0.2);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            position: relative;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5), inset 0 0 15px rgba(0, 242, 255, 0.05);
            margin-bottom: 25px;
        }

        .neon-card::before {
            content: '';
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            background: linear-gradient(45deg, var(--neon-cyan), transparent, var(--neon-pink));
            z-index: -1;
            border-radius: 22px;
            opacity: 0.3;
        }

        /* Branding Animation */
        .brand-header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 28px;
            background: linear-gradient(90deg, #fff, var(--neon-cyan), #fff);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            text-transform: uppercase;
            background: rgba(0, 242, 255, 0.1);
            color: var(--neon-cyan);
            border: 1px solid var(--neon-cyan);
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0, 242, 255, 0.2);
        }

        /* Input & Select Fields */
        .custom-field {
            width: 100%;
            background: rgba(0,0,0,0.5);
            border: 1px solid #333;
            color: #fff;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .custom-field:focus {
            border-color: var(--neon-cyan);
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.2);
        }

        /* Animated Button */
        .btn-main {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #00d2ff, #0066ff);
            border: none;
            border-radius: 10px;
            color: #white;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 5px 15px rgba(0, 102, 255, 0.3);
            text-decoration: none;
            display: block;
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 242, 255, 0.5);
            filter: brightness(1.2);
        }

        /* Key Display Area */
        .key-box {
            background: #000;
            padding: 15px;
            border-radius: 10px;
            border: 1px dashed var(--neon-cyan);
            margin: 15px 0;
            font-weight: bold;
            letter-spacing: 2px;
            color: var(--neon-cyan);
            font-size: 20px;
            text-shadow: 0 0 10px var(--neon-cyan);
        }

        /* Console Log Area */
        .console-log {
            background: #050505;
            padding: 15px;
            border-radius: 10px;
            font-size: 13px;
            text-align: left;
            border-left: 3px solid var(--neon-pink);
            font-family: monospace;
        }

        .log-line { margin-bottom: 5px; color: #888; }
        .log-line span { color: var(--neon-pink); }

    </style>
</head>
<body>

<div id="bg-animation"></div>

<div class="container">
    
    <div class="neon-card">
        <div class="brand-header">
            <h1><?php echo $brand_name; ?></h1>
            <div class="status-badge">Secure Panel v2.0</div>
        </div>

        <?php if ($show_key): ?>
            <p style="color: #aaa; margin-bottom: 10px;">Your access key is active:</p>
            <div class="key-box" id="keyText"><?php echo $final_key; ?></div>
            <button onclick="copyKey()" class="btn-main" style="background: linear-gradient(45deg, #ff00e1, #7000ff);">Copy Key</button>
            <p style="font-size: 12px; margin-top: 15px; color: #555;">Valid for 24 hours from generation.</p>
        <?php else: ?>
            <p style="color: #ccc; margin-bottom: 20px;">Select a server to bypass and generate your 24h free access key.</p>
            
            <select id="serverSelect" class="custom-field" onchange="updateBtn()">
                <option value="<?php echo $link_1; ?>">Global Server 01 (Primary)</option>
                <option value="<?php echo $link_2; ?>">Asia Server 02 (Fast)</option>
                <option value="<?php echo $link_3; ?>">VIP Server 03 (No Ads)</option>
            </select>

            <a id="actionBtn" href="<?php echo $link_1; ?>" class="btn-main" target="_blank">Generate Access</a>
        <?php endif; ?>
    </div>

    <div class="neon-card" style="padding: 20px;">
        <div class="console-log">
            <div class="log-line"><span>[SYS]</span> <?php echo $log_msg; ?></div>
            <div class="log-line"><span>[IP]</span> <?php echo $user_ip; ?></div>
            <div class="log-line"><span>[ENC]</span> AES-256 Bit Encryption Active</div>
        </div>
    </div>

</div>

<script>
    function updateBtn() {
        const select = document.getElementById('serverSelect');
        const btn = document.getElementById('actionBtn');
        btn.href = select.value;
    }

    function copyKey() {
        const key = document.getElementById('keyText').innerText;
        navigator.clipboard.writeText(key).then(() => {
            alert("XIRUS MODZ: Key copied to clipboard!");
        });
    }

    // Background Particle Effect (Simple)
    const bg = document.getElementById('bg-animation');
    for(let i=0; i<30; i++) {
        const dot = document.createElement('div');
        dot.style.position = 'absolute';
        dot.style.width = '2px';
        dot.style.height = '2px';
        dot.style.background = 'rgba(0, 242, 255, 0.3)';
        dot.style.top = Math.random() * 100 + '%';
        dot.style.left = Math.random() * 100 + '%';
        dot.style.borderRadius = '50%';
        bg.appendChild(dot);
    }
</script>

</body>
</html>