<?php
session_start();
include("conn.php");
include("navbar.php");

$gv_id = $_SESSION['gv_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['reject'])) {
        $id = $_POST['repair_id'];
        $reason = $_POST['reason'];

        mysqli_query($con,
            "UPDATE repair 
             SET status='Rejected',
                 reason='$reason' ,
                 gv_id='$gv_id'
             WHERE repair_id='$id' AND status='Pending'"
        );

        echo "<script>
            alert('Content has been removed successfully');
            window.location='gv-repair.php';
        </script>";
        exit;
    }

    if (isset($_POST['approve'])) {
        $id = $_POST['repair_id'];

        mysqli_query($con,
            "UPDATE repair
             SET status='Approved',
                 gv_id='$gv_id'
             WHERE repair_id='$id' AND status='Pending'"
        );

        echo "<script>
            alert('Content approved successfully');
            window.location='gv-repair.php';
        </script>";
        exit;
    }
}

$id = $_GET['id'];

$sql = "
    SELECT r.*, u.user_id, u.username
    FROM repair r
    JOIN user u ON r.user_id = u.user_id
    WHERE r.repair_id = '$id'
";
$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Content</title>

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

        .repair-image{
            position: relative;
        }

        .repair-id{
            position: absolute;
            top: -1.5rem;
            font-weight: 600;
        }

        .repair-image img{
            width: 100%;
            max-width: 420px;
            aspect-ratio: 1/1;
            object-fit: cover;
            background: #ccc;
        }

        .repair-info div{ 
            margin-bottom: 1.2rem; 
        }

        .repair-info strong{ 
            font-family: "Montserrat", sans-serif; 
        }

        .repair-bottom{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 3rem;
        }

        .status-box,
        .user{
            background: var(--mint);
            padding: 1.2rem 1.5rem;
            border-radius: 15px;
        }

        .status{
            margin-top: 0.4rem;
            font-weight: 700;
        }

        .status-approved{ color: var(--green); }
        .status-rejected{ color: #b30000; }
        .status-pending{ color: #cc8400; }

        .rejected-info{
            margin-top: 0.8rem;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .rejected-info p{
            margin: 0.3rem 0;
        }

        .user-info{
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

            .repair-bottom,
            .button{
                grid-template-columns: 1fr;
            }

            .repair-image img{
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
    <h1>Content Verification</h1>
    <br>
    
    <div class="content-stack">

        <div class="details">

            <div class="repair-image">
                <span class="repair-id"><?= $data['repair_id'] ?></span>
                <img src="repair/<?= $data['image'] ?>" alt="Repair Item">
            </div>

            <div class="Repair-info">
                <div>
                    <strong>Title</strong><p><?= $data['project_title'] ?></p>
                </div>

                <div>
                    <strong>Description</strong><p><?= $data['description'] ?></p>
                </div>

                <div>
                    <strong>Requested Date</strong><p><?= $data['date'] ?></p>
                </div>

            </div>

        </div>

        <div class="repair-bottom">
            <div class="status-box">
                <strong>Status</strong>

                <p class="status status-<?= strtolower($data['status']) ?>">
                        <?= $data['status'] ?>
                </p>

                <?php if ($data['status'] === 'Rejected'): ?>
                    <div class="rejected-info">
                        <p><strong>Rejected reason:</strong> <?= $data['reason'] ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="user">
                <strong>User</strong>
                <div class="user-info">
                    <p>User ID: <?= $data['user_id'] ?></p>
                    <p>Username: <?= $data['username'] ?></p>
                    <small>has uploaded this content</small>
                </div>
            </div>
        </div>

        <div class="button">
            <?php if ($data['status'] === 'Pending'): ?>

                <form method="POST">
                    <input type="hidden" name="repair_id" value="<?= $id ?>">
                    <button type="submit" name="approve" class="approve-btn">Approve</button>
                </form>

                <button class="reject-btn" onclick="openReject()">Reject</button>

            <?php else: ?>
                <button class="approve-btn disabled">Approve</button>
                <button class="reject-btn disabled">Reject</button>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<div class="modal" id="rejectModal">
    <div class="modal-box">

        <h2>Reason to remove this content</h2>

        <form method="POST">
            <input type="hidden" name="repair_id" value="<?= $id ?>">

            <label>Reason</label>
            <input type="text" name="reason" required>

            <button type="submit" name="reject">Submit</button>
        </form>
    </div>
</div>

<script>
    function openReject(){
        document.getElementById("rejectModal").style.display = "flex";
    }

    document.getElementById("rejectModal").addEventListener("click", function(e){
        if(e.target === this){
            this.style.display = "none";
        }
    });

</script>

</body>
</html>