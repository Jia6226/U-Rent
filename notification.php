<?php
session_start();
include 'navbar.php';
include 'conn.php';

// require active session and user id
$user_id = $_SESSION['user_id'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : null; // e.g. 'Owner','Rentel','Admin','Green Verifier'
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all'; // 'all' or 'unread'

function buildWhere($con, $user_id, $user_role, $filter) {
    $conds = [];
    if ($user_id) {
        $uid = mysqli_real_escape_string($con, $user_id);
        $conds[] = "user_id='$uid'";
    }
    if ($user_role) {
        $r = mysqli_real_escape_string($con, $user_role);
        $conds[] = "recipient_role='$r'";
    }
    // if no user info, fall back to showing all notifications
    $where = count($conds) ? '(' . implode(' OR ', $conds) . ')' : '1';
    if ($filter === 'unread') {
        $where .= " AND status='Unread'";
    }
    return $where;
}


// handle mark all as read
if (isset($_POST['mark_all_read'])) {
    if ($user_id) {
        $q = "UPDATE notification SET status='Read' WHERE (user_id='" . mysqli_real_escape_string($con, $user_id) . "')";
        mysqli_query($con, $q);
    }
    header('Location: notification.php');
    exit;
}

$where = buildWhere($con, $user_id, $user_role, $filter);

// Today notifications
$today_sql = "SELECT * FROM notification WHERE $where AND DATE(update_time)=CURDATE() ORDER BY update_time DESC";
$today_res = mysqli_query($con, $today_sql);

// Last 7 days excluding today notifications
$week_sql = "SELECT * FROM notification WHERE $where AND DATE(update_time) < CURDATE() AND DATE(update_time) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) ORDER BY update_time DESC";
$week_res = mysqli_query($con, $week_sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>
    <link rel="stylesheet" href="notification.css">
    <script src="notification.js"></script>
</head>
<body>
<!-- Notification Page -->
<div class="container">
    <h2>Notification</h2>
    <div class="controls">
        <?php
        $all_cls = ($filter === 'all') ? 'active' : '';
        $unread_cls = ($filter === 'unread') ? 'active' : '';
        ?>
        <a class="<?php echo $all_cls;?>" href="notification.php?filter=all">All</a>
        <a class="<?php echo $unread_cls;?>" href="notification.php?filter=unread">Unread</a>
        <form method="POST" style="display:inline;margin-left:8px;">
            <button type="submit" name="mark_all_read">Mark all as read</button>
        </form>
    </div>

    <?php
    // Today notifications
    echo '<div class="section-title">Today</div>';
    if ($today_res && mysqli_num_rows($today_res) > 0) {
        while ($row = mysqli_fetch_assoc($today_res)) {
            $title = htmlspecialchars($row['title']);
            $message = htmlspecialchars($row['message']);
            $time = date('g:i a', strtotime($row['update_time']));
            $status = isset($row['status']) ? $row['status'] : '';
            $cls = ($status === 'Read') ? 'note read' : 'note';
            echo "<div class=\"$cls\"><strong>$title</strong><div>$message</div><div class=\"meta\">$time</div></div>";
        }
    } else {
        echo '<div class="empty">You have no notification today</div>';
    }

    // Last 7 days notifications
    echo '<div class="section-title">Last 7 days</div>';
    if ($week_res && mysqli_num_rows($week_res) > 0) {
        while ($row = mysqli_fetch_assoc($week_res)) {
            $title = htmlspecialchars($row['title']);
            $message = htmlspecialchars($row['message']);
            $time = date('M j, g:i a', strtotime($row['update_time']));
            $status = isset($row['status']) ? $row['status'] : '';
            $cls = ($status === 'Read') ? 'note read' : 'note';
            echo "<div class=\"$cls\"><strong>$title</strong><div>$message</div><div class=\"meta\">$time</div></div>";
        }
    } else {
        echo '<div class="empty">No notifications in the last 7 days</div>';
    }
    ?>
</div>
</body>
</html>
