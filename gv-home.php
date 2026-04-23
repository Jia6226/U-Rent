<?php
session_start();
include ("conn.php");
include 'navbar.php'; 

$gv_id = $_SESSION['gv_id'];
$treeQuery = "SELECT * FROM tree 
              WHERE gv_id='$gv_id' 
              AND status IN ('Pending','In Progress')ORDER BY date DESC";
$treeResult = mysqli_query($con, $treeQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">


    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #ffffffff;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr; 
            grid-template-rows: auto auto auto; 
            grid-gap: 20px;
            padding: 20px;
        }

        .profile, .quick-access, .tree {
            background-color: #ebfaecff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        button {
            padding: 10px 15px;
            margin: 5px 0;
            background-color: #8ceaa0e4;
            color: black;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .placeholder-box {
            background-color: #ffffffff;
            padding: 15px;
            margin: 10px 0;
            border-radius: 6px;
        }

        .profile {
            grid-column: 1; 
        }

        .quick-access {
            grid-column: 2; 
        }

        .tree {
            grid-column: 1 / span 2;
        }

        .sc-list {
            display: flex;
            flex-direction: row;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 10px;
            scroll-behavior: smooth;
        }

        .sc-list::-webkit-scrollbar {
            height: 8px;
        }

        .sc-list::-webkit-scrollbar-thumb {
            background-color: #9DBD7F;
            border-radius: 4px;
        }

        .sc-card {
            flex: 0 0 280px;
            max-width: 280px;
            display: flex;
            flex-direction: column;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
            font-family: 'Montserrat', sans-serif;
        }

        .sc-image {
            width: 100%;
            aspect-ratio: 1 / 1;     
            overflow: hidden;         
            border-radius: 10px;
            background: #f2f2f2;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sc-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sc-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin: 12px 0 10px;
        }

        .tree-details {
            display: grid;
            grid-template-columns: auto 1fr;
            row-gap: 8px;
            column-gap: 10px;
            font-size: 14px;
            margin-top: 10px;
        }

        .tree-details span {
            font-weight: 600;
            color: #333;
        }

        .tree-details p {
            margin: 0;
            color: #555;
        }

        .sc-card button {
            display: block;
            margin-top: 12px;
            width: 100%;
            margin-top: 15px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
        }

        .profile button:hover,
        .quick-access button:hover,
        .sc-card button:hover {
            background-color: #518f3f;
            color: white;
        }


        @media screen and (max-width: 640px) {
            .container {
                grid-template-columns: 1fr;  
                grid-gap: 15px;
                padding: 10px;
            }

            .profile, .quick-access {
                grid-column: 1;
            }

            .tree {
                grid-column: 1;
                overflow-x: auto;
                white-space: nowrap;
            }

            .tree-details {
                font-size: 13px;
            }

            .sc-list {
                flex-direction: row; 
                gap: 10px;
            }

            .sc-card {
                flex: 0 0 200px;      
                padding: 20px;         
                font-size: 14px;
            }

            .sc-image {
                aspect-ratio: 1 / 1;
            }

            .sc-image img {
                width: 100%;           
                height: 100%;          
                object-fit: cover;
            }

            .sc-card h3 {
                font-size: 18px;
            }

            .sc-card p {
                font-size: 14px;
            }

            .sc-button {
                font-size: 14px;
                padding: 8px 16px;
                margin-top: 10px;
            }

            button {
                padding: 8px 12px;
                font-size: 14px;
            }

            h2, h3 {
                font-size: 18px;
            }

            p {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="profile">
            <h2><?php echo $_SESSION['name'];?><br>
            <?php echo $_SESSION['gv_id']; ?></h2>
            <button onclick="window.location.href='gv-profile.php'">Edit Profile</button>
        </div>

        <div class="quick-access">
            <h3>Quick Access</h3><br>
            <button onclick="window.location.href='gv-donation.php'">View Donation</button>
            <button onclick="window.location.href='gv-repair.php'">View Community Contributions</button>
            <button onclick="window.location.href='gv-tree.php'">Update Tree Status</button>
        </div>

        <div class="tree">
            <h3>Tree Updates</h3><br>

            <div class="sc-list">
            <?php while ($tree = mysqli_fetch_assoc($treeResult)) { ?>

                <div class="sc-card">

                    <div class="sc-image">
                        <img src="tree/<?php echo $tree['image']; ?>" alt="<?php echo $tree['tree_type']; ?>">
                    </div>

                    <h3><?php echo $tree['tree_type']; ?></h3>

                    <div class="tree-details">
                        <span>Tree ID:</span>
                        <p><?php echo $tree['tree_id']; ?></p>
                        
                        <span>Planted Date:</span>
                        <p>
                            <?php 
                                if (!empty($tree['date'])) {
                                    echo date("j F Y", strtotime($tree['date'])); 
                                } else{
                                    echo "-";
                                }
                            ?>
                        </p>

                        <span>Location:</span>
                        <p><?php echo $tree['location']; ?></p>

                        <span>Status:</span>
                        <p><?php echo $tree['status']; ?></p>

                    </div>

                    <button onclick="window.location.href='gv-viewTree.php?id=<?php echo $tree['tree_id']; ?>'">
                        Update Status
                    </button>

                </div>


            <?php } ?>
            </div>
        </div>

    </div>
</body>
</html>