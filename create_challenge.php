<?php
session_start();
include 'conn.php';
$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // sanitize inputs
    $title = mysqli_real_escape_string($con, trim($_POST['challenge_name']));
    $eco_point = isset($_POST['eco_point']) ? mysqli_real_escape_string($con, trim($_POST['eco_point'])) : NULL;
    $start_date = mysqli_real_escape_string($con, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($con, $_POST['end_date']);
    $description = mysqli_real_escape_string($con, trim($_POST['description']));
    // Handle image upload
    $target_dir = "pictures/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    // handle file upload
    $image_name = basename($_FILES["image"]["name"]);
    $base = pathinfo($image_name, PATHINFO_FILENAME);
    $ext = pathinfo($image_name, PATHINFO_EXTENSION);
    $safe_name = $base . ($ext !== '' ? '.' . $ext : '');
    // place file inside target directory; if exists, append incremental suffix to avoid overwrite
    $target_file = $target_dir . $safe_name;
    $i = 1;
    while (file_exists($target_file)) {
        $safe_name = $base . '_' . $i . ($ext !== '' ? '.' . $ext : '');
        $target_file = $target_dir . $safe_name;
        $i++;
    }
    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $error = "Error uploading image.";
    } else {
        // Generate next challenge_id in format CH0001
        $next_id = 'CH0001';
        $res = mysqli_query($con, "SELECT challenge_id FROM challenge ORDER BY challenge_id DESC LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            $last = $row['challenge_id'];
            // extract numeric part and increment
            $num = intval(substr($last, 2));
            $num++;
            $next_id = 'CH' . str_pad($num, 4, '0', STR_PAD_LEFT);
        }

        // Insert into database. Per requirement store only the original image filename in DB.
        $img_to_store = mysqli_real_escape_string($con, $image_name);
        $sql = "INSERT INTO challenge (challenge_id, title, description, point, start_date, end_date, image, admin_id) VALUES ('$next_id', '$title', '$description', '$eco_point', '$start_date', '$end_date', '$img_to_store', '$admin_id')";
        if (mysqli_query($con, $sql)) {
            // Set a session flash so we can show a popup after redirect
            $_SESSION['flash'] = [
                'type' => 'success',
                'title' => 'Thank You!',
                'msg' => 'Challenge added successfully.'
            ];
            // redirect to avoid showing inline success and prevent form resubmission
            header("Location: create_challenge.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Challenge</title>
    <link rel="stylesheet" href="create_challenge.css">
    <link rel="stylesheet" href="navbar.css">
    <script src="navbar.js" defer></script>
    <style>
    /* Simple centered popup */
    .popup-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.45);display:none;align-items:center;justify-content:center;z-index:12000}
    .popup{display:none;position:fixed;inset:0;align-items:center;justify-content:center;z-index:12001}
    .popup-card{background:#fff;border-radius:10px;max-width:520px;width:88%;padding:34px 28px 26px;text-align:center;box-shadow:0 20px 60px rgba(2,6,23,0.4);position:relative}
    .popup-card .icon-circle{width:72px;height:72px;border-radius:50%;background:#16a34a;display:inline-flex;align-items:center;justify-content:center;position:absolute;left:50%;transform:translateX(-50%);top:-36px;box-shadow:0 8px 20px rgba(2,6,23,0.2)}
    .popup-card .icon-circle.error{background:#dc2626}
    .popup-card h2{margin-top:24px;margin-bottom:6px;font-size:22px}
    .popup-card p{color:#374151;margin:0 0 18px}
    .popup-card .popup-btn{display:inline-block;padding:12px 26px;border-radius:8px;background:#16a34a;color:#fff;text-decoration:none;font-weight:700;border:0;cursor:pointer}
    .popup-card .popup-btn.error{background:#dc2626}
    </style>
    
</head>
<body>
    <?php 
    include 'conn.php';
    include 'navbar.php';
    ?>

    <!-- Main Content -->
    <div class="form-container">
        <h2>Create a New Challenge</h2>
        <?php if (!empty($error)) { echo "<div class='error'>".htmlspecialchars($error)."</div>"; } ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="challenge_name">Title:</label><br>
            <input type="text" id="challenge_name" name="challenge_name" required><br><br>

            <label for="eco_point">Eco Point Value:</label><br>
            <input type="text" id="eco_point" name="eco_point"><br><br>

            <label for="start_date">Start Date:</label><br>
            <input type="date" id="start_date" name="start_date" required><br><br>

            <label for="end_date">End Date:</label><br>
            <input type="date" id="end_date" name="end_date" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="50" required></textarea><br><br>

            <label for="image">Image:</label><br>
            <input type="file" id="image" name="image" required><br><br>

            <div class="form-actions">
                <input type="submit" value="Create Challenge">
            </div>
        </form>
    </div>
    
</div>
    <!-- popup markup -->
    <div id="popup-overlay" class="popup-overlay"></div>
    <div id="popup" class="popup" role="dialog" aria-modal="true" aria-labelledby="popup-title">
        <div class="popup-card" id="popup-card">
            <div class="icon-circle" id="popup-icon">
                <svg id="popup-svg" xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
            </div>
            <h2 id="popup-title">Thank You!</h2>
            <p id="popup-text">Your challenge has been created successfully.</p>
            <div class="popup-actions"><button id="popup-ok" class="popup-btn">OK</button></div>
        </div>
    </div>

    <script>
        // Ensure fixed navbar does not cover page content.
        (function(){
            function adjustPadding(){
                var hdr = document.querySelector('header');
                if(!hdr) return;
                var h = hdr.offsetHeight || hdr.getBoundingClientRect().height || 0;
                document.body.style.paddingTop = '';
                setTimeout(function(){
                    var hh = hdr.offsetHeight || hdr.getBoundingClientRect().height || h;
                    document.body.style.paddingTop = (hh + 6) + 'px';
                }, 120);
            }
            window.addEventListener('DOMContentLoaded', adjustPadding);
            window.addEventListener('load', adjustPadding);
            window.addEventListener('resize', adjustPadding);
            var hdr = document.querySelector('header');
            if(hdr){
                new MutationObserver(adjustPadding).observe(hdr, {attributes:true,childList:true,subtree:true});
            }
        })();
    </script>
        <script src="create_challenge.js"></script>
        <?php
        // Show popup if session flash exists
        if (!empty($_SESSION['flash'])) {
            $f = $_SESSION['flash'];
            $type = $f['type'] ?? 'success';
            $title = $f['title'] ?? '';
            $msg = $f['msg'] ?? '';
            // clear flash so it doesn't show again
            unset($_SESSION['flash']);

            // Output a small safe call to the external JS
            $call = '<script>document.addEventListener("DOMContentLoaded", function(){ if(window.showPopup) window.showPopup(' . json_encode($type) . ', ' . json_encode($title) . ', ' . json_encode($msg) . '); });</script>';
            echo $call;
        }
        ?>
        
</body>
</html>