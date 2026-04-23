<?php
session_start();
include("conn.php");
include("navbar.php");

$gv_id = $_SESSION['gv_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['start_progress'])) {

        $id = $_POST['tree_id'];
        $date = $_POST['date'];
        $location = $_POST['location'];
        $remarks = trim($_POST['remarks']);
        $today = date('d M Y');

        $firstRemark = "[$today] $remarks";

        mysqli_query($con,
            "UPDATE tree 
             SET status='In Progress',
                 date='$date',
                 location='$location',
                 remarks='$firstRemark',
                 gv_id='$gv_id'
             WHERE tree_id='$id' AND status='Pending'"
        );

        echo "<script>
            alert('Tree is now IN PROGRESS');
            window.location='gv-tree.php?id=$id';
        </script>";
        exit;
    }

    if (isset($_POST['update_remarks'])) {

        $id = $_POST['tree_id'];
        $remarks = trim($_POST['remarks']);
        $today = date('d M Y');

        $newRemark = "[$today] $remarks";

        mysqli_query($con,
            "UPDATE tree
             SET remarks = CONCAT(remarks, '\n', '$newRemark')
             WHERE tree_id='$id' 
                   AND status='In Progress'
                   AND gv_id='$gv_id'"
        );

        echo "<script>
            alert('Remarks updated successfully');
            window.location='gv-tree.php?id=$id';
        </script>";
        exit;
    }

    if (isset($_POST['end_tree'])) {

        $id = $_POST['tree_id'];
        $today = date('d M Y');

        mysqli_query($con,
            "UPDATE tree
             SET status = 'Planted',
                 remarks = CONCAT(remarks, '\n[$today] Tree successfully planted')
             WHERE tree_id='$id' 
                   AND status='In Progress'
                   AND gv_id='$gv_id'"
        );

        echo "<script>
            alert('Tree marked as PLANTED');
            window.location='gv-tree.php?id=$id';
        </script>";
        exit;
    }
}

$id = $_GET['id'];

$sql = "
    SELECT t.*, u.user_id, u.username
    FROM tree t
    JOIN user u ON t.user_id = u.user_id
    WHERE t.tree_id = '$id'
";

$result = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tree Details</title>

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

        .tree-image{
            position: relative;
        }

        .tree-id{
            position: absolute;
            top: -1.5rem;
            font-weight: 600;
        }

        .tree-image img{
            width: 100%;
            max-width: 420px;
            aspect-ratio: 1/1;
            object-fit: cover;
            background: #ccc;
        }

        .tree-info div{ 
            margin-bottom: 1.2rem; 
        }

        .tree-info strong{ 
            font-family: "Montserrat", sans-serif; 
        }

        .tree-bottom{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 1.5rem;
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

        .status-planted{ color: var(--green); }
        .status-in-progress{ color: #b30000; }
        .status-pending{ color: #cc8400; }

        .verified-info{
            margin-top: 0.8rem;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .verified-info p{
            margin: 0.3rem 0;
        }

        .timeline{
            position: relative;
            margin-top: 1rem;
            padding-left: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .timeline::before{
            content: "";
            position: absolute;
            left: 6px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--green);
            opacity: 0.4;
        }

        .timeline-item{
            display: flex;
            gap: 1rem;
        }

        .timeline-dot{
            width: 14px;
            height: 14px;
            background: var(--green);
            border-radius: 50%;
            margin-top: 4px;
            flex-shrink: 0;
        }

        .timeline-content{
            background: var(--cream);
            padding: 0.6rem 1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            line-height: 1.4;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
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
                gap: 1.5rem;
            }

            .tree-bottom,
            .button{
                grid-template-columns: 1fr;
            }

            .tree-image img{
                max-width: 250px;
                margin-inline: auto;
            }

        }

    </style>
</head>

<body>

<main>
<div class="wrapper">
    <br>
    <h1>Tree Details</h1>
    <br>
    
    <div class="content-stack">

        <div class="details">

            <div class="tree-image">
                <span class="tree-id"><?= $data['tree_id'] ?></span>
                <img src="tree/<?= $data['image'] ?>" alt="Tree">
            </div>

            <div class="tree-info">
                <div>
                    <strong>Tree Type</strong><p><?= $data['tree_type'] ?></p>
                </div>

                <div>
                    <strong>Requested Date</strong><p><?= $data['requested_date'] ?></p>
                </div>
            
            </div>

        </div>

        <div class="tree-bottom">

                <div class="status-box">
                    <strong>Status</strong>
                    <p class="status status-<?= strtolower(str_replace(' ', '-', $data['status'])) ?>">
                        <?= $data['status'] ?>
                    </p>

                    <?php if ($data['status'] !== 'Pending' && !empty($data['remarks'])): ?>
                        <div class="verified-info">
                            <p><strong>Location:</strong> <?= $data['location'] ?></p>
                            <p><strong>Planted Date:</strong> <?= $data['date'] ?></p>

                            <strong>Progress</strong>

                            <div class="timeline">
                                <?php
                                    $remarks = explode("\n", trim($data['remarks']));
                                    foreach ($remarks as $remark):
                                ?>
                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="timeline-content">
                                            <?= htmlspecialchars($remark) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="owner">
                    <strong>Owner</strong>
                    <div class="owner-info">
                        <p>User ID: <?= $data['user_id'] ?></p>
                        <p>Username: <?= $data['username'] ?></p>
                        <small>has requested to plant the tree</small>
                    </div>
                </div>

        </div>

        <div class="button">

            <?php if ($data['status'] === 'Pending'): ?>
                <button class="approve-btn" onclick="openApprove()">In Progress</button>
            <?php endif; ?>

            <?php if ($data['status'] === 'In Progress'): ?>
                <button class="approve-btn" onclick="openRemarks()">
                    Update Status
                </button>

                <form method="POST">
                    <input type="hidden" name="tree_id" value="<?= $id ?>">
                    <button type="submit" name="end_tree" class="reject-btn">End</button>
                </form>
            
            <?php endif; ?>

            <?php if($data['status'] === 'Planted'): ?>
            <?php endif; ?>

        </div>

    </div>
</div>
</main>

<div class="modal" id="approveModal">
    <div class="modal-box">

        <h2>When and where will the tree be planted?</h2>

        <form method="POST">
            <input type="hidden" name="tree_id" value="<?= $id ?>">

            <label>Location</label>
            <input type="text" name="location" required>

            <label>Planted Date</label>
            <input type="date" name="date" required>

            <label>Remarks</label>
            <input type="text" name="remarks" required>

            <button type="submit" name="start_progress">In Progress</button>
        </form>
    </div>
</div>

<div class="modal" id="remarksModal">
    <div class="modal-box">
        <h2>Update Progress</h2>

        <form method="POST">
            <input type="hidden" name="tree_id" value="<?= $id ?>">

            <label>Remarks</label>
            <input type="text" name="remarks" required>

            <button type="submit" name="update_remarks">
                Save Update
            </button>
        </form>
    </div>
</div>

<script>
function openApprove(){
    document.getElementById("approveModal").style.display = "flex";
}

function openRemarks(){
    document.getElementById("remarksModal").style.display = "flex";
}

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', e => {
        if (e.target === modal) modal.style.display = 'none';
    });
});
</script>


</body>
</html>