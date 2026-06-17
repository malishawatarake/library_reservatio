<?php 
session_start(); 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';
include 'ai_logic.php'; 

// --- TIMER LOGIC ---
$user_id = $_SESSION['user_id'];
$resQuery = $conn->query("SELECT start_timestamp FROM RESERVATION WHERE user_id = $user_id");
$reservation = $resQuery->fetch_assoc();

$timeLeft = 0;
if ($reservation) {
    $startTime = strtotime($reservation['start_timestamp']);
    $endTime = $startTime + (60 * 60); 
    $timeLeft = $endTime - time();
}

// --- PROLOG PREFERENCE LOGIC ---
// Updated to support 'social' zone based on your new admin features
$pref = isset($_GET['pref']) ? $_GET['pref'] : 'quiet';
$prolog_recommendation = getPrologSuggestion($conn, $pref); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FutureLib | Neural Seat Map</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .filter-container { margin: 20px 0; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        .filter-btn {
            background: rgba(0,0,0,0.3); border: 1px solid var(--neon-blue); color: var(--neon-blue);
            padding: 5px 15px; border-radius: 20px; cursor: pointer; text-decoration: none;
            font-size: 0.8em; transition: 0.3s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: var(--neon-blue); color: #0f172a; box-shadow: 0 0 10px var(--neon-blue);
        }
        /* Style for the seat details */
        .seat-info { font-size: 0.5em; display: block; opacity: 0.7; margin-top: 2px; }
    </style>
</head>
<body>

    <div class="user-nav">
        <div>
           <span class="system-status">SYSTEM ACTIVE // </span> 
           <span class="username-display"><?php echo isset($_SESSION['username']) ? strtoupper($_SESSION['username']) : 'UNKNOWN'; ?></span>
        </div>
        
        <div class="nav-actions">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php" class="admin-btn">⚙️ CORE ADMIN</a>
            <?php endif; ?>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Terminate session?')">TERMINATE LOG 🚪</a>
        </div>
    </div>

    <?php if ($reservation && $timeLeft > 0): ?>
        <div class="timer-banner">
            <span class="pulse">●</span> SESSION_EXPIRY_IN: <span id="timer"></span>
            <div style="font-size: 0.7em; margin-top: 5px; opacity: 0.8; letter-spacing: 1px;">
                RESERVATION_LOCK_ENABLED: ONE_UNIT_PER_USER
            </div>
        </div>

        <script>
            let seconds = <?php echo $timeLeft; ?>;
            function updateTimer() {
                let mins = Math.floor(seconds / 60);
                let secs = seconds % 60;
                document.getElementById('timer').innerHTML = mins + "m " + (secs < 10 ? "0" : "") + secs + "s";
                if (seconds <= 0) {
                    alert("PROTOCOL_END: Window expired.");
                    window.location.reload();
                } else { seconds--; }
            }
            setInterval(updateTimer, 1000);
            updateTimer();
        </script>
    <?php endif; ?>

    <h2>Library Seat Protocol</h2>

    <div class="ai-insight-box">
        <span class="ai-title">🤖 Neural Link Assistant (v2.1 Prolog Engine)</span>
        
        <div style="margin-bottom: 10px; color: #cbd5e1;">
            AI Prediction: <?php echo getTrafficPrediction($conn); ?>
        </div>
        
        <div class="filter-container">
            <a href="?pref=quiet" class="filter-btn <?php echo $pref=='quiet'?'active':''; ?>">Quiet Zone</a>
            <a href="?pref=social" class="filter-btn <?php echo $pref=='social'?'active':''; ?>">Social Zone</a>
            <a href="?pref=window" class="filter-btn <?php echo $pref=='window'?'active':''; ?>">Near Window</a>
            <a href="?pref=charger" class="filter-btn <?php echo $pref=='charger'?'active':''; ?>">Power Hub</a>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 10px;">
            <strong style="color: var(--neon-blue);">PROLOG_INFERENCE:</strong> 
            <span style="color: #4ade80;"><?php echo $prolog_recommendation; ?></span>
        </div>
    </div>

    <div class="legend">
        <div class="legend-item"><span class="dot" style="background-color: var(--neon-green);"></span> ONLINE (AVAILABLE)</div>
        <div class="legend-item"><span class="dot" style="background-color: var(--neon-red);"></span> OCCUPIED (BUSY)</div>
    </div>

    <div id="seat-container">
        <?php
        $result = $conn->query("SELECT * FROM SEAT");
        $count = 0;
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $count++;
                $delay = $count * 0.03; 
                
                // Determine CSS classes and inner HTML based on status
                if ($row['status'] == 'Available') {
                    $seat_content = "<small>UNIT</small> " . $row['seat_id'];
                    $seat_content .= "<span class='seat-info'>" . strtoupper($row['zone']) . "</span>";
                    
                    if ($reservation) {
                        echo "<div class='seat Available' style='opacity:0.3; cursor:not-allowed; animation-delay: {$delay}s;' title='Multi-seat denied'>
                                <small>LOCKED</small> {$row['seat_id']}
                              </div>";
                    } else {
                        echo "<a href='reserve_action.php?seat_id=" . $row['seat_id'] . "' style='text-decoration:none;'>";
                        echo "<div class='seat Available' style='animation-delay: {$delay}s;'>$seat_content</div>";
                        echo "</a>";
                    }
                } else {
                    echo "<div class='seat Reserved' style='animation-delay: {$delay}s;'>
                            <small>BUSY</small> " . $row['seat_id'] . "
                            <span class='seat-info'>OCCUPIED</span>
                          </div>";
                }
            }
        } else {
            echo "<p style='grid-column: 1 / -1; text-align: center; color: var(--neon-red);'>ERROR: DATABASE_LINK_NOT_FOUND</p>";
        }
        ?>
    </div>

</body>
</html>