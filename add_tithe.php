<?php
session_start();
include('db_config.php');

// Security: Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle Form Submission
if (isset($_POST['save_tithe'])) {
    $member_name = mysqli_real_escape_string($conn, $_POST['member_name']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $transaction_code = mysqli_real_escape_string($conn, $_POST['transaction_code']);
    $date_paid = mysqli_real_escape_string($conn, $_POST['date_paid']);
    $recorded_by = $_SESSION['admin_id'];

    $query = "INSERT INTO tithes_offerings (member_name, amount, category, transaction_code, date_paid, recorded_by) 
              VALUES ('$member_name', '$amount', '$category', '$transaction_code', '$date_paid', '$recorded_by')";

    if (mysqli_query($conn, $query)) {
        $message = "<p style='color: green; font-weight: bold;'>Success: Record added successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Tithe - AITEC SDA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/dist/css/all.min.css">
    <style>
        :root { --blue: #003366; --red: #C8102E; --light: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        
        .sidebar { width: 250px; height: 100vh; background: var(--blue); color: white; position: fixed; }
        .sidebar a { display: block; color: white; padding: 15px; text-decoration: none; }
        .sidebar a:hover { background: var(--red); }

        .main-content { margin-left: 250px; width: 100%; padding: 40px; display: flex; justify-content: center; }
        
        .form-container { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 500px;
            border-top: 5px solid var(--red);
        }

        h2 { color: var(--blue); text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; color: #333; }
        input, select { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        
        .btn-submit { 
            background: var(--blue); 
            color: white; 
            padding: 15px; 
            border: none; 
            border-radius: 4px; 
            width: 100%; 
            margin-top: 20px; 
            cursor: pointer; 
            font-size: 1rem;
            font-weight: bold;
        }
        .btn-submit:hover { background: var(--red); }
        .back-link { display: block; text-align: center; margin-top: 15px; color: var(--blue); text-decoration: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="color: white; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px;">AITEC SDA</h2>
    <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="add_tithe.php"><i class="fas fa-plus-circle"></i> Add New Tithe</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <div class="form-container">
        <h2>Record Contribution</h2>
        <?php echo $message; ?>
        
        <form action="add_tithe.php" method="POST">
            <label>Member Name</label>
            <input type="text" name="member_name" placeholder="Full Name" required>

            <label>Amount (Ksh)</label>
            <input type="number" step="0.01" name="amount" placeholder="0.00" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Tithe">Tithe</option>
                <option value="Offering">Offering</option>
                <option value="Mission">Mission (Emining 2026)</option>
                <option value="Building Fund">Building Fund</option>
            </select>

            <label>M-Pesa / Ref Code</label>
            <input type="text" name="transaction_code" placeholder="Example: RDK2XJ9S" required>

            <label>Date Received</label>
            <input type="date" name="date_paid" value="<?php echo date('Y-m-d'); ?>" required>

            <button type="submit" name="save_tithe" class="btn-submit">Save Record</button>
            <a href="admin_dashboard.php" class="back-link">Return to Dashboard</a>
        </form>
    </div>
</div>

</body>
</html>