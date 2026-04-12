<?php
session_start();
include('db_config.php');

// Security Check: Redirect to login if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch stats for the dashboard
$total_tithes = mysqli_query($conn, "SELECT SUM(amount) as total FROM tithes_offerings WHERE category='Tithe'");
$tithe_row = mysqli_fetch_assoc($total_tithes);

$recent_records = mysqli_query($conn, "SELECT * FROM tithes_offerings ORDER BY date_paid DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AITEC SDA - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/dist/css/all.min.css">
    <style>
        :root { --blue: #003366; --red: #C8102E; --light: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        
        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: var(--blue); color: white; position: fixed; }
        .sidebar h2 { text-align: center; padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar a { display: block; color: white; padding: 15px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: var(--red); }
        
        /* Main Content */
        .main-content { margin-left: 250px; width: 100%; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px; border-bottom: 4px solid var(--red); border-radius: 8px; }
        
        .stats-container { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { color: var(--blue); margin: 0; }
        .stat-card .amount { font-size: 1.5rem; font-weight: bold; color: var(--red); margin: 10px 0; }

        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: var(--blue); color: white; }
        
        .btn-logout { background: var(--red); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>AITEC SDA Admin</h2>
    <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="add_tithe.php"><i class="fas fa-plus-circle"></i> Add New Tithe</a>
    <a href="mission_reports.php"><i class="fas fa-calendar-alt"></i> Emining Mission</a>
    <a href="members.php"><i class="fas fa-users"></i> Church Leadership</a>
</div>

<div class="main-content">
    <div class="header">
        <h3>Welcome, <?php echo $_SESSION['admin_name']; ?></h3>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Tithes</h3>
            <p class="amount">Ksh <?php echo number_format($tithe_row['total'], 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Mission Date</h3>
            <p>April 28 - May 5, 2026</p>
        </div>
        <div class="stat-card">
            <h3>Status</h3>
            <p style="color: green; font-weight: bold;">System Active</p>
        </div>
    </div>

    <h2>Recent Transactions</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Member Name</th>
                <th>Category</th>
                <th>Amount (Ksh)</th>
                <th>Ref Code</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($recent_records)): ?>
            <tr>
                <td><?php echo $row['date_paid']; ?></td>
                <td><?php echo $row['member_name']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo $row['transaction_code']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>