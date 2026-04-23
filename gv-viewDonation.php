<?php
session_start();
include("conn.php");
include("navbar.php");

$gv_id = $_SESSION['gv_id'] ?? null;

$ecoPointsMap = [
    'Tools'  => 10,
    'Furniture' => 20,
    'Electronics' => 30,
    'Books'     => 5,
    'Others' => 5
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['reject'])) {
        $id = $_POST['donation_id'];

        mysqli_query($con,
            "UPDATE donation 
             SET status='Rejected',
                 gv_id='$gv_id'
             WHERE donation_id='$id' AND status='Pending Verification'"
        );

        echo "<script>
            alert('Donation has been rejected');
            window.location='gv-donation.php';
        </script>";
        exit;
    }

    if (isset($_POST['approve'])) {
        $id = $_POST['donation_id'];
        $date = $_POST['collection_date'];
        $time = $_POST['collection_time'];
        $location = $_POST['collection_location'];
        
        $donationQuery = mysqli_query($con,
            "SELECT user_id, category
             FROM donation
             WHERE donation_id = '$id'"
             );

        $donation = mysqli_fetch_assoc($donationQuery);

        $user_id = $donation['user_id'];
        $category = trim($donation['category']);

        $point = $ecoPointsMap[$category] ?? 5;

        mysqli_query($con,
            "UPDATE donation
             SET status='Verified',
                 collection_date='$date',
                 collection_time='$time',
                 collection_location='$location',
                 gv_id='$gv_id'
             WHERE donation_id='$id' AND status='Pending Verification'"
        );

        $check = mysqli_query($con,
            "SELECT eco_point_id
             FROM ecopoint
             WHERE source_type='Donation'
             AND source_id='$id'");

        if (mysqli_num_rows($check) == 0 && $point > 0){
            $result = mysqli_query($con,
            "SELECT eco_point_id
             FROM ecopoint
             ORDER BY eco_point_id DESC
             LIMIT 1");

             $row = mysqli_fetch_assoc($result);

             if ($row){
                $last = intval(substr($row['eco_point_id'], 2));

                $eco_id = 'EP' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
             } else{
                $eco_id = 'EP0001';
             }

             mysqli_query($con,
                "INSERT INTO ecopoint
                 (eco_point_id, user_id, point, source_type, source_id)
                 VALUES
                 ('$eco_id', '$user_id', '$point', 'Donation', '$id')");

            mysqli_query($con,
                "UPDATE user 
                SET total_eco_point = total_eco_point + $point 
                WHERE user_id = '$user_id'"
            );
        }

        echo "<script>
            alert('Donation approved and eco points awarded successfully');
            window.location='gv-donation.php';
        </script>";
        exit;
    }
}

$id = $_GET['id'];

$sql = "
    SELECT d.*, u.user_id, u.username
    FROM donation d
    JOIN user u ON d.user_id = u.user_id
    WHERE d.donation_id = '$id'
";

$result = mysqli_query($con, $sql);

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donation</title>

    <style>
        :root{
            --dark-green:#2f4F2F;
            --green:#518f3f;
            --mint:#DDE8D5;
            --cream:#F8FAF6;
        }

        .wrapper{
            width: min(1200px, 100% - 3rem);
            margin-inline: auto;
        }

        .content-stack{
            max-width: 900px;
            margin-inline: auto;
        }

        .details{
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 2.5rem;
            margin-top: 2rem;
            align-items: start;
        }

        .donation-image{
            position: relative;
        }

        .donation-id{
            position: absolute;
            top: -1.5rem;
            font-weight: 600;
        }

        .donation-image img{
            width: 100%;
            max-width: 420px;
            aspect-ratio: 1/1;
            object-fit: cover;
            background: #ccc;
        }

        .donation-info div{ 
            margin-bottom: 1.2rem; 
        }

        .donation-info strong{ 
            font-family: "Montserrat", sans-serif; 
        }

        .donation-bottom{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 3rem;
        }

        .status-box,
        .owner{
            background: var(--mint);
            padding: 1.2rem 1.5rem;
            border-radius: 15px;
        }

        .status{
            margin-top: 0.4rem;
            font-weight: 700;
        }

        .status-verified{ color: var(--green); }
        .status-rejected{ color: #b30000; }
        .status-pending{ color: #cc8400; }

        .verified-info{
            margin-top: 0.8rem;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .verified-info p{
            margin: 0.3rem 0;
        }

        .owner-info{
            margin-top: 0.6rem;
            font-size: 0.9rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            text-align: left;
        }

        .button{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 3rem 0;
        }

        .approve-btn,
        .reject-btn{
            width: 100%;
            padding: 1.2rem 0;
            border-radius: 30px;
            font-family: "Montserrat", sans-serif;
            font-weight: 700;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .approve-btn{ 
            background: var(--green); 
        }

        .approve-btn:hover{ 
            background: var(--dark-green); 
        }

        .reject-btn{ 
            background: #b30000; 
        }

        .reject-btn:hover{ 
            background: #7a0000; 
        }

        .disabled{
            pointer-events: none;
            opacity: 0.5;
        }

        .modal{
            position: fixed;
            inset: 0;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-box{
            background: white;
            padding: 2rem;
            border-radius: 20px;
            width: min(420px, 90%);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .modal-box h2{ 
            margin-bottom: 1.2rem; 
        }

        .modal-box label{
            font-weight: 600;
            display: block;
            margin-bottom: 0.3rem;
        }

        .modal-box input{
            width: 100%;
            padding: 0.6rem;
            margin-bottom: 1rem;
        }

        .modal-box button{
            width: 100%;
            padding: 0.8rem;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 30px;
            font-weight: 700;
        }

        .modal-box button:hover{ 
            background: var(--dark-green);
        }

        @media screen and (max-width: 640px) {
            .details{
                grid-template-columns: 1fr;
            }

            .donation-bottom,
            .button{
                grid-template-columns: 1fr;
            }

            .donation-image img{
                max-width: 180px;
                margin-inline: auto;
            }

        }

    </style>
</head>

<body>

<main>
<div class="wrapper">
    <br>
    <h1>Donation Hub Verification</h1>
    <br>
    
    <div class="content-stack">

        <div class="details">

            <div class="donation-image">
                <span class="donation-id"><?= $data['donation_id'] ?></span>
                <img src="donation/<?= $data['image'] ?>" alt="Donation Item">
            </div>

            <div class="donation-info">
                <div>
                    <strong>Item Name</strong><p><?= $data['item'] ?></p>
                </div>

                <div>
                    <strong>Category</strong><p><?= $data['category'] ?></p>
                </div>

                <div>
                    <strong>Description</strong><p><?= $data['description'] ?></p>
                </div>

                <div>
                    <strong>Requested Date</strong><p><?= $data['date'] ?></p>
                </div>
                
                <div>
                    <strong>Condition</strong><p><?= $data['conditions'] ?></p>
                </div>

            </div>

        </div>

        <div class="donation-bottom">
            <div class="status-box">
                <strong>Status</strong>

                <p class="status status-<?= strtolower($data['status']) ?>">
                        <?= $data['status'] ?>
                </p>

                <?php if ($data['status'] === 'Verified'): ?>
                    <div class="verified-info">
                        <p><strong>Collection Date:</strong> <?= $data['collection_date'] ?></p>

                        <p><strong>Collection Time:</strong> <?= $data['collection_time'] ?></p>

                        <p><strong>Location:</strong> <?= $data['collection_location'] ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="owner">
                <strong>Owner</strong>
                <div class="owner-info">
                    <p>User ID: <?= $data['user_id'] ?></p>
                    <p>Username: <?= $data['username'] ?></p>
                    <small>has requested to donate an item</small>
                </div>
            </div>
        </div>

        <div class="button">
            <?php if ($data['status'] === 'Pending Verification'): ?>

                <button class="approve-btn" onclick="openApprove()">Approve</button>

                <form method="POST">
                    <input type="hidden" name="donation_id" value="<?= $id ?>">
                    <button type="submit" name="reject" class="reject-btn">Reject</button>
                </form>

            <?php else: ?>
                <button class="approve-btn disabled">Approve</button>
                <button class="reject-btn disabled">Reject</button>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<div class="modal" id="approveModal">
    <div class="modal-box">

        <h2>When and where will the item be collected?</h2>

        <form method="POST">
            <input type="hidden" name="donation_id" value="<?= $id ?>">

            <label>Date</label>
            <input type="date" name="collection_date" required>

            <label>Time</label>
            <input type="time" name="collection_time" required>

            <label>Location</label>
            <input type="text" name="collection_location" required>

            <button type="submit" name="approve">Submit</button>
        </form>
    </div>
</div>

<script>
    function openApprove(){
        document.getElementById("approveModal").style.display = "flex";
    }

    document.getElementById("approveModal").addEventListener("click", function(e){
            if(e.target === this){
                this.style.display = "none";
            }
        });
</script>

</body>
</html>