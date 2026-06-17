<?php
session_start();
// Security: Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';
include 'ai_logic.php';

// 1. HANDLE ADDING SEATS WITH SPECS
if (isset($_POST['add_seat'])) {
    $zone = $_POST['zone_spec'] ?? 'quiet';
    $feature = $_POST['feature_spec'] ?? 'window';
    
    $stmt = $conn->prepare("INSERT INTO SEAT (status, zone, feature) VALUES ('Available', ?, ?)");
    $stmt->bind_param("ss", $zone, $feature);
    $stmt->execute();
    header("Location: admin.php?status=deployed");
    exit();
}

// 2. NEW: HANDLE DELETING A SPECIFIC SEAT
if (isset($_GET['delete_id'])) {
    $id_to_delete = (int)$_GET['delete_id'];
    
    // Safety check: Don't delete if it's currently reserved
    $check = $conn->query("SELECT status FROM SEAT WHERE seat_id = $id_to_delete")->fetch_assoc();
    
    if ($check && $check['status'] !== 'Reserved') {
        $conn->query("DELETE FROM SEAT WHERE seat_id = $id_to_delete");
        header("Location: admin.php?status=deleted");
    } else {
        header("Location: admin.php?status=error_reserved");
    }
    exit();
}

// 3. STATS FOR DASHBOARD
$total_seats = $conn->query("SELECT COUNT(*) as count FROM SEAT")->fetch_assoc()['count'];
$reserved_seats = $conn->query("SELECT COUNT(*) as count FROM SEAT WHERE status = 'Reserved'")->fetch_assoc()['count'];
$available_seats = $total_seats - $reserved_seats;
$utilization = ($total_seats > 0) ? round(($reserved_seats / $total_seats) * 100) : 0;

// 4. FETCH CURRENT AI THRESHOLD
$res_settings = $conn->query("SELECT setting_value FROM SETTINGS WHERE setting_key = 'capacity_threshold'");
$current_threshold = ($res_settings->fetch_assoc())['setting_value'] ?? 45;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FutureLib | Admin Command</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 1100px; margin: 0 auto; padding: 20px; }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        .stat-value { font-size: 2em; font-weight: bold; color: var(--neon-blue); display: block; }
        .stat-label { font-size: 0.7em; letter-spacing: 2px; color: rgba(255,255,255,0.5); text-transform: uppercase; }

        .ai-insight-box { padding: 20px; border-radius: 15px; background: rgba(15, 23, 42, 0.9); border: 2px solid; margin-bottom: 20px; }
        .config-panel { background: rgba(245, 158, 11, 0.05); padding: 20px; border-radius: 15px; border-left: 4px solid #f59e0b; margin-bottom: 30px; }
        .control-panel { background: rgba(15, 23, 42, 0.8); padding: 25px; border-radius: 15px; border-left: 4px solid var(--neon-blue); margin-bottom: 30px; }
        
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .admin-table th { text-align: left; padding: 15px; color: var(--neon-blue); font-size: 0.8em; }
        .admin-table td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); }

        .btn-action { padding: 10px 20px; border: 1px solid var(--neon-blue); background: transparent; color: var(--neon-blue); border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; font-family: 'Courier New', monospace; transition: 0.3s; }
        .btn-action:hover { background: var(--neon-blue); color: #0f172a; box-shadow: 0 0 10px var(--neon-blue); }
        
        .btn-delete { border-color: var(--neon-red); color: var(--neon-red); }
        .btn-delete:hover { background: var(--neon-red); color: white; box-shadow: 0 0 10px var(--neon-red); }
        
        .spec-select { background: #0f172a; color: #38bdf8; border: 1px solid #38bdf8; padding: 8px; border-radius: 5px; margin-right: 10px; outline: none; }

        .status-msg { padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; font-size: 0.8em; font-family: monospace; }
        
        .danger-zone {
            margin-top: 50px;
            padding: 25px;
            border: 1px solid var(--neon-red);
            border-radius: 15px;
            background: rgba(251, 113, 133, 0.05);
            border-left: 4px solid var(--neon-red);
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h1 style="font-size: 1.5em; letter-spacing: 4px;">ADMIN COMMAND CENTER</h1>
        <a href="index.php" class="btn-action">STUDENT VIEW</a>
    </div>

    <?php if(isset($_GET['status'])): ?>
        <?php if($_GET['status'] == 'deleted'): ?>
            <div class="status-msg" style="background: rgba(251, 113, 133, 0.2); color: var(--neon-red);">UNIT DECOMMISSIONED SUCCESSFULLY</div>
        <?php elseif($_GET['status'] == 'error_reserved'): ?>
            <div class="status-msg" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">ERROR: CANNOT DELETE ACTIVE RESERVATION</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="ai-insight-box" style="border-color: <?php echo ($reserved_seats >= $current_threshold) ? 'var(--neon-red)' : 'var(--neon-green)'; ?>;">
        <span style="color: var(--neon-blue); font-weight:bold;">🧠 AI System Analysis</span>
        <div style="color: #fff; margin-top:10px;"><?php echo getAdminAlert($conn); ?></div>
        <div style="font-size: 0.8em; margin-top: 5px; opacity: 0.7; color: #fff;">
            Target Threshold: <strong><?php echo $current_threshold; ?></strong> units.
        </div>
    </div>

    <div class="config-panel">
        <h3 style="margin-top:0; color: #f59e0b; font-size: 0.8em; letter-spacing: 2px;">AI THRESHOLD CONFIG</h3>
        <form method="POST" action="update_settings.php" style="display: flex; gap: 15px; align-items: center;">
            <input type="number" name="new_threshold" value="<?php echo $current_threshold; ?>" style="background:rgba(0,0,0,0.3); color:#f59e0b; border:1px solid #f59e0b; padding:8px; width:70px; border-radius: 5px;" required>
            <button type="submit" class="btn-action" style="border-color:#f59e0b; color:#f59e0b; font-size: 0.8em;">UPDATE PROTOCOL</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span class="stat-value"><?php echo $total_seats; ?></span><span class="stat-label">Total Units</span></div>
        <div class="stat-card"><span class="stat-value" style="color: var(--neon-green);"><?php echo $available_seats; ?></span><span class="stat-label">Online</span></div>
        <div class="stat-card"><span class="stat-value" style="color: var(--neon-red);"><?php echo $reserved_seats; ?></span><span class="stat-label">Engaged</span></div>
        <div class="stat-card"><span class="stat-value"><?php echo $utilization; ?>%</span><span class="stat-label">Load Factor</span></div>
    </div>

    <div class="control-panel">
        <h3 style="margin-top:0;">UNIT HARDWARE MANAGEMENT</h3>
        
        <form method="POST" style="background: rgba(255,255,255,0.03); padding: 15px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 0.75em; color: #94a3b8;">NEW UNIT SPECS:</span>
            <select name="zone_spec" class="spec-select">
                <option value="quiet">Quiet Zone</option>
                <option value="social">Social Zone</option>
            </select>
            <select name="feature_spec" class="spec-select">
                <option value="window">Window View</option>
                <option value="charger">Power Socket</option>
            </select>
            <button type="submit" name="add_seat" class="btn-action">+ DEPLOY_UNIT</button>
        </form>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>UNIT_ID</th>
                     <th>ZONE</th>
                    <th>FEATURE</th>
                    <th>STATUS AND STUDENT ID</th>
                    <th>ACTIONS</th>
                     
                </tr>
            </thead>
            <tbody>
                <?php
                $seats = $conn->query("SELECT s.*, u.student_code FROM SEAT s LEFT JOIN RESERVATION r ON s.seat_id = r.seat_id LEFT JOIN USERS u ON r.user_id = u.user_id");
                while($row = $seats->fetch_assoc()):
                ?>
                <tr>
                    <td>#0<?php echo $row['seat_id']; ?></td>
                    <td style="font-size: 0.8em; text-transform: uppercase; color: #94a3b8;"><?php echo $row['zone']; ?></td>
                    <td style="font-size: 0.8em; text-transform: uppercase; color: #94a3b8;"><?php echo $row['feature']; ?></td>
                    <td style="color: <?php echo ($row['status'] == 'Available') ? 'var(--neon-green)' : 'var(--neon-red)'; ?>; font-weight: bold; font-size: 0.8em;">
                        <?php echo $row['status']; ?>
                        <?php if($row['student_code']) echo " [" . strtoupper($row['student_code']) . "]"; ?>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <?php if ($row['status'] == 'Reserved'): ?>
                                <a href="release_seat.php?seat_id=<?php echo $row['seat_id']; ?>" class="btn-action btn-delete" style="padding: 5px 10px; font-size:0.65em;">RELEASE</a>
                            <?php endif; ?>
                            
                            <a href="admin.php?delete_id=<?php echo $row['seat_id']; ?>" class="btn-action btn-delete" style="padding: 5px 10px; font-size:0.65em; opacity: 0.8;" onclick="return confirm('DECOMMISSION UNIT #<?php echo $row['seat_id']; ?>?')">DELETE</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="danger-zone">
        <h3 style="margin-top:0; color: var(--neon-red);">CRITICAL SYSTEM ACTIONS</h3>
        <p style="color: #cbd5e1; font-size: 0.85em; margin-bottom: 20px;">A System Reset will wipe all current reservations and neural links.</p>
        <a href="reset_system.php" class="btn-action btn-delete" style="padding: 12px 24px; font-weight:bold;" onclick="return confirm('INITIALIZE TOTAL SYSTEM RESET?')">TOTAL SYSTEM RESET</a>
    </div>
</div>

</body>
</html>