

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MR X Sci-Fi Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html, body {
      height: 100%;
      font-family: 'Orbitron', sans-serif;
      background: url('ChatGPT Image Jul 25, 2025, 04_49_17 AM.png') no-repeat center center/cover;
      overflow: hidden;
      position: relative;
      user-select: none;
    }

    body::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at center, rgba(255, 0, 255, 0.12), transparent 60%);
      animation: pulseBG 6s ease-in-out infinite;
      z-index: 0;
    }

    @keyframes pulseBG {
      0%, 100% { opacity: 0.3; filter: brightness(1); }
      50% { opacity: 0.6; filter: brightness(1.2); }
    }

    .portal {
      position: absolute;
      top: 60%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 240px;
      height: 240px;
      border-radius: 50%;
      background: radial-gradient(circle at center, rgba(255, 0, 255, 0.3), transparent 80%);
      box-shadow: 0 0 80px rgba(255, 0, 255, 0.6), inset 0 0 30px #ff00ff;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: pulsePortal 5s ease-in-out infinite;
      z-index: 10;
    }

    @keyframes pulsePortal {
      0%, 100% { transform: translate(-50%, -50%) scale(1); }
      50% { transform: translate(-50%, -50%) scale(1.1); }
    }

    .portal .text {
      font-size: 58px;
      color: #fff;
      text-shadow:
        0 0 8px #ff00ff,
        0 0 16px #ff00ff;
      animation: glitchFlicker 1.4s infinite;
      letter-spacing: 4px;
    }

    @keyframes glitchFlicker {
      0% { opacity: 1; transform: translateX(0); }
      20% { opacity: 0.6; transform: translateX(1px); }
      40% { opacity: 0.85; transform: translateX(-1px); }
      60% { opacity: 1; transform: translateX(0.5px); }
      100% { opacity: 1; transform: translateX(0); }
    }

    .glow-scan {
      position: absolute;
      top: 60%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 280px;
      height: 280px;
      border-radius: 50%;
      border: 1.5px dashed rgba(255, 0, 255, 0.4);
      animation: scanRotate 8s linear infinite;
      z-index: 4;
      pointer-events: none;
    }

    @keyframes scanRotate {
      0% { transform: translate(-50%, -50%) rotate(0deg); }
      100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .pulse-overlay {
      position: absolute;
      inset: 0;
      background: radial-gradient(circle, rgba(255,0,255,0.1) 20%, transparent 60%);
      animation: pulseWave 4s ease-in-out infinite;
      z-index: 1;
      pointer-events: none;
    }

    @keyframes pulseWave {
      0% { opacity: 0.2; transform: scale(1); }
      50% { opacity: 0.4; transform: scale(1.05); }
      100% { opacity: 0.2; transform: scale(1); }
    }

    .contact {
      position: absolute;
      bottom: 8%;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(255, 0, 255, 0.2);
      padding: 14px 36px;
      color: #ff00ff;
      font-size: 18px;
      font-weight: bold;
      border: 2px solid #ff00ff;
      border-radius: 40px;
      box-shadow: 0 0 18px #ff00ff, inset 0 0 10px #ff00ff;
      cursor: pointer;
      z-index: 10;
      backdrop-filter: blur(6px);
      transition: 0.3s ease;
    }

    .contact:hover {
      transform: translateX(-50%) scale(1.1);
      background: rgba(255, 0, 255, 0.4);
    }

    .fireflies {
      position: absolute;
      inset: 0;
      overflow: hidden;
      z-index: 5;
      pointer-events: none;
    }

    .firefly {
      position: absolute;
      width: 3px;
      height: 3px;
      background: #ff00ff;
      border-radius: 50%;
      opacity: 0.7;
      animation: rise 7s linear infinite;
    }

    @keyframes rise {
      0% { transform: translateY(0); opacity: 0.7; }
      100% { transform: translateY(-100vh); opacity: 0; }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .portal { width: 180px; height: 180px; }
      .portal .text { font-size: 44px; }
      .glow-scan { width: 220px; height: 220px; }
      .contact { font-size: 16px; padding: 12px 28px; }
    }
  </style>
</head>
<body>

  <div class="pulse-overlay"></div>
  <div class="glow-scan"></div>

  <div class="portal">
    <div  id="crashValue" class="text">00</div>
  </div>

<?php
// HTTP ওয়েবসাইটের স্ক্রিপ্ট URL (যেখানে API/Script আছে)
// $source_url = 'http://69.62.77.139/myapp/my.php';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://69.62.77.139/myapp/my.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false); // SSL Hostname Verification Ignore
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // SSL Certificate Verify Ignore
$response =curl_exec($ch);

if(curl_errno($ch)){
    echo 'Error: ' . curl_error($ch);
} else {
    // যেটা রিসিভ করা হবে, সরাসরি Output দিবে
    echo $response;
}

curl_close($ch);
?>



  <div class="contact"><a style='    text-decoration: none;
    color: magenta;' href='https://t.me/Sqwehs'>Contact Us</a></div>

  <div class="fireflies" id="fireflies"></div>

  <!-- Fireflies via JS -->
  <script>
    const container = document.getElementById('fireflies');
    for (let i = 0; i < 80; i++) {
      const dot = document.createElement('div');
      dot.className = 'firefly';
      dot.style.left = Math.random() * 100 + '%';
      dot.style.bottom = '-' + (Math.random() * 30 + 5) + 'px';
      dot.style.animationDelay = Math.random() * 8 + 's';
      dot.style.animationDuration = (4 + Math.random() * 5) + 's';
      container.appendChild(dot);
    }
  </script>

</body>
</html>

