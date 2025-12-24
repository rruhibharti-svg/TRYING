<?php
session_start();

// ====================================================
// 🔒 SECURITY CHECK (Bypass Protection)
// ====================================================
// Ye token wahi hona chahiye jo aapne Shortlink Website me dala hai.
// Link format: https://yoursite.com/verify.php?token=SAURABH-SECURE-998877

$secret_code = "SAURABH-SECURE-998877"; 

if (!isset($_GET['token']) || $_GET['token'] !== $secret_code) {
    // Agar koi direct verify.php kholne ki koshish karega
    die("<h2 style='color:red; text-align:center; font-family:sans-serif; margin-top:50px;'>⛔ ACCESS DENIED: Invalid Verification Token!</h2>");
}

// Token sahi hai, ab Session set kar do lekin User ko wait karao
$_SESSION['verification_complete'] = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #050505;
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            text-align: center;
            width: 100%;
            max-width: 400px;
        }
        .card {
            background: #111;
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #333;
            box-shadow: 0 0 20px rgba(0, 255, 65, 0.2);
            animation: pulseBorder 2s infinite;
        }
        @keyframes pulseBorder {
            0% { border-color: #00ff41; box-shadow: 0 0 10px #00ff41; }
            50% { border-color: #008f11; box-shadow: 0 0 5px #008f11; }
            100% { border-color: #00ff41; box-shadow: 0 0 10px #00ff41; }
        }
        h2 { color: #fff; margin-top: 10px; }
        .spinner {
            border: 4px solid #333;
            border-top: 4px solid #00ff41;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        #finalBtn {
            background: linear-gradient(45deg, #009926, #00ff41);
            border: none;
            color: #000;
            padding: 12px 30px;
            font-weight: bold;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            text-transform: uppercase;
        }
        #finalBtn:hover { box-shadow: 0 0 15px #00ff41; }
        .timer-text { font-size: 24px; color: #00ff41; font-weight: bold; }
    </style>
    
    <script>
        var timeleft = 10; // 10 Seconds Wait Time
        var downloadTimer = setInterval(function(){
          if(timeleft <= 0){
            clearInterval(downloadTimer);
            // Hide Loader
            document.getElementById("loading-area").style.display = "none";
            // Show Button
            document.getElementById("success-area").style.display = "block";
          } else {
            document.getElementById("timer").innerHTML = timeleft;
          }
          timeleft -= 1;
        }, 1000);
    </script>
</head>
<body>

    <div class="container">
        <div class="card">
            <img src="logo.png" style="width:70px; border-radius:50%; border:2px solid #00ff41; box-shadow: 0 0 10px #00ff41;">
            <h2>VERIFYING USER...</h2>
            
            <div id="loading-area">
                <div class="spinner"></div>
                <p>Checking Security Token...</p>
                <div class="timer-text">Please Wait: <span id="timer">10</span>s</div>
            </div>

            <div id="success-area" style="display:none;">
                <h3 style="color:#00ff41;">VERIFICATION SUCCESS!</h3>
                <p style="font-size:13px; color:#aaa;">You are now authorized to generate a key.</p>
                
                <form action="index.php" method="POST">
                    <button type="submit" name="generate_final" id="finalBtn">GENERATE MY KEY</button>
                </form>
            </div>

        </div>
    </div>

</body>
</html>
