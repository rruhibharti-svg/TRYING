<?php
session_start();
include 'db.php';

// Branding Variable
$brand = "XIRUS MODZ";

// 1. LOGIN LOGIC
if (isset($_POST['login'])) {
    if ($_POST['admin_pass'] === "xirus123") { // Password Changed to xirus123
        $_SESSION['is_admin'] = true;
        header("Location: admin.php"); 
        exit;
    } else {
        $error = "Access Denied!";
    }
}

// 2. LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (isset($_SESSION['is_admin'])) {
    // Action: Delete Single Key
    if (isset($_GET['del'])) {
        $id = (int)$_GET['del'];
        $conn->query("DELETE FROM premium_keys WHERE id = $id");
    }
    
    // Action: Reset Free Key/Device
    if (isset($_GET['reset_free'])) {
        $id = (int)$_GET['reset_free'];
        $conn->query("UPDATE ip_logs SET device_id = NULL WHERE id = $id");
    }

    // Action: Clear All Expired Keys
    if (isset($_GET['clear_expired'])) {
        $conn->query("DELETE FROM premium_keys WHERE expiry_date < NOW()");
    }

    // Stats Calculation
    $total_keys = $conn->query("SELECT COUNT(*) as c FROM premium_keys")->fetch_assoc()['c'];
    $active_keys = $conn->query("SELECT COUNT(*) as c FROM premium_keys WHERE expiry_date > NOW()")->fetch_assoc()['c'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $brand; ?> - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
        .stat-card { background: #0a0a15; padding: 15px; border: 1px solid #00f2ff; border-radius: 8px; text-align: center; }
        .stat-card h4 { margin: 0; color: #00f2ff; }
        .stat-card p { font-size: 20px; font-weight: bold; margin: 5px 0 0 0; }
        .action-btns { margin-top: 10px; display: flex; gap: 5px; }
        .btn-small { padding: 5px 10px; font-size: 12px; cursor: pointer; border-radius: 4px; border: none; color: #fff; }
        .btn-del { background: #ff4d4d; }
        .btn-reset { background: #00dbde; }
    </style>
</head>
<body>
<div class="container">
    <?php if (!isset($_SESSION['is_admin'])): ?>
        <div class="neon-card">
            <h2><?php echo $brand; ?> LOGIN</h2>
            <form method="POST">
                <input type="password" name="admin_pass" class="custom-input" placeholder="Enter Admin Password" required>
                <button type="submit" name="login" class="btn-gradient">UNLOCk PANEL</button>
            </form>
            <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        </div>
    <?php else: ?>
        <div class="neon-card">
            <h3>Welcome, Owner of <?php echo $brand; ?></h3>
            <div class="stats-grid">
                <div class="stat-card"><h4>Total VIP</h4><p><?php echo $total_keys; ?></p></div>
                <div class="stat-card"><h4>Active</h4><p><?php echo $active_keys; ?></p></div>
            </div>
            <a href="?clear_expired=1" class="btn-gradient" style="background: #444; font-size: 12px; margin-bottom: 10px;">Cleanup Expired Keys</a>
            <a href="?logout=1" style="color: #ff4d4d; text-decoration: none; font-size: 14px;">Logout</a>
        </div>

        <div class="neon-card">
            <h2>Generate VIP Key</h2>
            <form method="POST">
                <input type="text" name="custom_key_input" class="custom-input" placeholder="Custom Key Name (Optional)">
                <input type="number" name="custom_days" class="custom-input" placeholder="Validity (Days)" required>
                <input type="number" name="max_devices" class="custom-input" placeholder="Max Devices" value="1" required>
                <button type="submit" name="create_key" class="btn-gradient">CREATE KEY</button>
            </form>
        </div>

        <div class="neon-card">
            <h2>VIP Keys List</h2>
            <div style="overflow-x:auto;">
                <table width="100%" style="font-size: 12px; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid #333;">
                        <th>Key</th>
                        <th>Device</th>
                        <th>Expiry</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $res = $conn->query("SELECT * FROM premium_keys ORDER BY id DESC");
                    while($row = $res->fetch_assoc()) {
                        $days_left = floor((strtotime($row['expiry_date']) - time()) / 86400);
                        echo "<tr style='border-bottom: 1px solid #222;'>
                                <td style='color:#00f2ff;'>".$row['key_code']."</td>
                                <td>".$row['devices_used']."/".$row['max_devices']."</td>
                                <td>".($days_left < 0 ? "Expired" : $days_left."d")."</td>
                                <td><a href='?del=".$row['id']."' class='btn-small btn-del'>X</a></td>
                              </tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>