<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 🗄️ Database Connection
$hostname = "localhost";
$username = "root";
$password = ""; 
$dbname   = "onlineshopping"; 

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// 🔐 Admin Check
if (!isset($_SESSION['admin_logged_in']) && !isset($_SESSION['username'])) {
    // header("Location: ../login.php"); exit();
}

if (isset($_GET['read_id'])) {
    $read_id = intval($_GET['read_id']);
    $read_sql = "UPDATE tbl_message SET msg_status = 'Read' WHERE msg_id = $read_id";
    if (mysqli_query($conn, $read_sql)) {
        header("Location: messages.php?status=marked_read");
        exit();
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $del_sql = "DELETE FROM tbl_message WHERE msg_id = $delete_id";
    if (mysqli_query($conn, $del_sql)) {
        header("Location: messages.php?status=deleted");
        exit();
    }
}

$sql = "SELECT * FROM tbl_message ORDER BY msg_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Customer Messages ✉️</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f8f9fa; color: #333; padding: 30px 15px; }
        .container { width: 100%; max-width: 1100px; margin: 0 auto; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .admin-header h2 { color: #ff6b8b; font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .btn-back { background-color: #4a4a4a; color: #fff; text-decoration: none; padding: 8px 18px; font-size: 13px; font-weight: 600; border-radius: 20px; transition: 0.2s; }
        .btn-back:hover { background-color: #222; }
        .alert { background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; text-align: center; border: 1px solid #badbcc; }
        .table-responsive { background: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background-color: #fff0f2; color: #ff6b8b; padding: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #ffe3e8; }
        td { padding: 15px; border-bottom: 1px solid #eeeeee; vertical-align: top; line-height: 1.5; }
        

        .unread-row { background-color: #fffde7 !important; } 
        .new-badge { background-color: #f1c40f; color: #000; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; margin-left: 5px; text-transform: uppercase; }
        
        tr:hover { background-color: #fffafd; }
        .user-name { font-weight: 600; color: #111; }
        .user-email { color: #666; font-size: 13px; display: block; margin-top: 3px; }
        .message-text { color: #444; white-space: pre-line; word-break: break-word; }
        
        .action-btns { display: flex; gap: 8px; justify-content: center; align-items: center; }
        .btn-read { color: #2ecc71; background: #e8f8f0; border: 1px solid #a3e4d7; padding: 6px 12px; border-radius: 15px; text-decoration: none; font-size: 12px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; gap: 5px; }
        .btn-read:hover { background: #2ecc71; color: #fff; }
        .btn-delete { color: #dc3545; background: #fdf2f2; border: 1px solid #fbc4c4; padding: 6px 12px; border-radius: 15px; text-decoration: none; font-size: 12px; font-weight: 600; transition: 0.2s; display: inline-flex; align-items: center; gap: 5px; }
        .btn-delete:hover { background: #dc3545; color: #fff; }
        .status-done { color: #2ecc71; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; }
        .no-data { text-align: center; padding: 40px; color: #888; font-style: italic; font-size: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="admin-header">
        <h2><i class="fa-regular fa-envelope"></i> Customer Messages Portal</h2>
        <a href="dashboard.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted') { ?>
        <div class="alert" style="background-color: #f8d7da; color: #842029; border-color: #f5c2c7;"><i class="fa-solid fa-circle-check"></i> Message has been deleted successfully!</div>
    <?php } elseif (isset($_GET['status']) && $_GET['status'] == 'marked_read') { ?>
        <div class="alert"><i class="fa-solid fa-circle-check"></i> Message status updated to read!</div>
    <?php } ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 25%;">Sender Info</th>
                    <th style="width: 47%;">Message Content</th>
                    <th style="width: 20%; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result && mysqli_num_rows($result) > 0) {
                    $serial = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $is_unread = (!isset($row['msg_status']) || $row['msg_status'] == 'Unread' || $row['msg_status'] == '');
                        $row_class = $is_unread ? 'class="unread-row"' : '';
                ?>
                    <tr <?php echo $row_class; ?>>
                        <td><strong>#<?php echo $serial++; ?></strong></td>
                        <td>
                            <span class="user-name">
                                <i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($row['name']); ?>
                                <?php if($is_unread) { echo '<span class="new-badge">NEW</span>'; } ?>
                            </span>
                            <span class="user-email"><i class="fa-regular fa-envelope-open"></i> <?php echo htmlspecialchars($row['email']); ?></span>
                        </td>
                        <td>
                            <div class="message-text"><?php echo htmlspecialchars($row['message']); ?></div>
                        </td>
                        <td>
                            <div class="action-btns">
                                <?php if($is_unread) { ?>
                                    <a href="messages.php?read_id=<?php echo $row['msg_id']; ?>" class="btn-read">
                                        <i class="fa-regular fa-eye"></i> Read
                                    </a>
                                <?php } else { ?>
                                    <span class="status-done"><i class="fa-solid fa-check-double"></i> Opened</span>
                                <?php } ?>
                                
                                <a href="messages.php?delete_id=<?php echo $row['msg_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this message?');">
                                    <i class="fa-regular fa-trash-can"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='4' class='no-data'><i class='fa-regular fa-folder-open' style='font-size: 24px; display:block; margin-bottom:10px;'></i> No messages received yet!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>