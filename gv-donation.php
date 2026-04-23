<?php
session_start();
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<style>
    :root{
    /* colors */
    --dark-green-color: #2f4F2F;
    --green-color: #518f3f;
    --olive-green-color: #6B8E23;
    --light-green-color: #9DBD7F;
    --mint-green-color: #DDE8D5;
    --cream-color: #F8FAF6;
    
    /* font size */
    --s: 0.9rem;
    --m: 1rem;
    --l: 1.5rem;
    --xl: 2rem;

    /* font weight */
    --weight-normal: 400;
    --weight-medium: 500;
    --weight-semibold: 600;
    --weight-bold: 700;

    /* border radius */
    --radius-s: 15px;
    --radius-m: 30px;
    --radius-circle: 50%;
}

.table-controls{
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    margin: 1.5rem 0;
    flex-wrap: wrap;
    font-family: "Montserrat", sans-serif;
}

.search-group{
    display: flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    width: 480px;
    margin: 0 auto;
}

.search-group i{
    position: absolute;
    left: 14px;
    color: var(--light-green-color);
    font-size: 0.9rem;
}

.search-group input[type="search"]{
    padding: 0.6rem 1.2rem 0.8rem 2.5rem;
    border-radius: var(--radius-s);
    border: none;
    background: var(--mint-green-color);
    color: var(--dark-green-color);
    font-family: "Montserrat", sans-serif;
    font-weight: var(--weight-semibold);
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
}

.search-group button{
    padding: 0.2rem 1.8rem;
    font-size: var(--m);
}

.search-group button:hover{
    background: var(--dark-green-color);
    color: var(--cream-color);
}

table{
    width: 100%;
    border-collapse: collapse;
    background: var(--cream-color);
}

th,
td{
    padding: 1rem;
}

td{
    font-family: "Montserrat", sans-serif;
}

th{
    background: var(--light-green-color);
    font-size: 1.2rem;
}

tr:nth-of-type(2n){
    background: var(--mint-green-color);
}

.view-btn{
    position:relative;
    overflow: hidden;
    min-height: 20px;
    font-family: "Montserrat", sans-serif;
    background-color: transparent;
    border: 3px solid var(--cream-color);
    padding: 10px 10px;
    outline: none;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;

    font-size: var(--s);
    font-weight: var(--weight-bold);
    text-transform: uppercase;
    text-decoration: none;
    color: var(--dark-green-color);

    transition: 0.4s background-color;
}

.view-btn::after{
    content:'';
    position: absolute;
    left: -200px;
    width: 80px;
    height: 300px;
    background: linear-gradient(rgba(255,255,255,0), rgba(255,255,255,1) 50%, rgba(255,255,255,0), 100%); 
    opacity: 0.4;
    transform: rotate(30deg);
    transition: 0.4s all;
}

.view-btn:hover{
    background-color: var(--cream-color);
    color: var(--light-green-color);
    transition: 0.4s;
}

.view-btn:hover:after{
    left: calc(100% + 20px);
}

.table-footer{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1.5rem 0;
    font-family: "Montserrat", sans-serif;
    gap: 1rem;
    flex-wrap: wrap;
}

.page a{
    padding: 6px 10px;
    border-radius: var(--radius-s);
    border: 1px solid var(--light-green-color);
    text-decoration: none;
    color: var(--dark-green-color);
    font-size: var(--s);
    transition: 0.3s;
}

.page a:hover{
    background: var(--mint-green-color);
}

@media screen and (min-width: 641px) {
    .wrapper {
    width: min(1200px, 100% - 3rem);
    margin-inline: auto;
    }
    
    td{
        text-align: center;
    }
}

@media screen and (max-width: 640px) {
    .wrapper {
    width: min(900px, 100% - 3rem);
    margin-inline: auto;
    }

    h1{
        font-size: var(--l);
    }

    .table-controls{
        flex-direction: column;
        align-items: stretch;
    }

    .search-group{
        width: 100%;
    }

    .search-group input[type="search"]{
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.2rem;
        font-size: 0.85rem;
    }

    .search-group button{
        width: 100%;
    }

    .table-footer{
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        font-size: var(--s);
    }

    .page a{
        padding: 4px 6px;
        font-size: var(--s);
    }

    th {
        display: none;
        font-family: "Playfair Display", serif;
    }

    td{
        display: grid;
        grid-template-columns: 15ch auto;
        padding: 0.5rem 1rem;
    }

    td:first-child{
        padding-top: 2rem;
    }

    td:last-child{
        display: flex;
        justify-content: center;
        padding: 0 1rem;
        padding-bottom: 2rem;
    }

    td::before{
        font-weight: var(--weight-bold);
        text-transform: capitalize;
    }

    td:nth-of-type(1)::before{
        content:"donation id";
    }

    td:nth-of-type(2)::before{
        content:"item name";
    }

    td:nth-of-type(3)::before{
        content:"category";
    }

    td:nth-of-type(4)::before{
        content:"date";
    }

    td:nth-of-type(5)::before{
        content:"condition";
    }

    td:nth-of-type(6)::before{
        content:"status";
    }

    .view-btn{
        width: 100%;
        justify-content: center;
        padding: 12px;
        font-size: var(--s);
        margin-top: 0.5rem;
        border-width: 2px;
    }
}
</style>

<body>
    <main>
        <div class="wrapper">
            <br>

            <h1>Donation Hub Verification</h1>

            <?php
            include("conn.php");

            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';

            $start = ($page - 1)* $limit;

            $where = [];

            if($search !== ''){
                $where[] = "(donation_id LIKE '%$search%' OR item LIKE '%$search%')";
            }

            if ($status !== ''){
                $where[] = "status = '$status'";
            }

            $whereSQL = count($where) ? "WHERE " . implode(" AND ",$where) : "";

            $countSQL = "SELECT COUNT(*) AS total FROM donation $whereSQL";
            $countResult = mysqli_query($con, $countSQL);
            $totalRows = mysqli_fetch_assoc($countResult)['total'];
            $totalPages = ceil($totalRows / $limit);

            $sql = "SELECT * FROM donation $whereSQL LIMIT $start, $limit";
            $result = mysqli_query($con, $sql);

            ?>

            <form method="get" class="table-controls">
                <div>
                    Show
                    <select name="limit" onchange="this.form.submit()">
                        <option value="5" <?= $limit == 5 ? 'selected' : '' ?>>5</option>
                        <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                    </select>
                    entries
                </div>

                <div class="search-group">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="search" placeholder="Search donation by donation id" value ="<?= htmlspecialchars($search) ?>">
                    <button>Search</button>
                </div>

                <div>
                    Filter by:
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="Pending Verification" <?= $status == 'Pending Verification' ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= $status == 'Approved' ? 'selected' : ''?>>Approved</option>
                        <option value="Rejected" <?= $status == 'Rejected' ? 'selected' : ''?>>Rejected</option>
                    </select>
                </div>

                <input type="hidden" name = "page" value="1">
            </form>

            <br>

            <table>
                <tr>
                    <th>Donation ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Condition</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            <?php if ($totalRows > 0){ ?>
                <?php while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td><?= $row['donation_id'] ?></td>
                        <td><?= $row['item'] ?></td>
                        <td><?= $row['category'] ?></td>
                        <td><?= $row['date'] ?></td>
                        <td><?= $row['conditions'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>
                            <a href="gv-viewDonation.php?id=<?= $row['donation_id'] ?>"class="view-btn">View Details
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7">No records found</td>
                </tr>
            <?php } ?>
            </table>

            <div class="table-footer">
                <div>
                    Displaying <?= $totalRows ? ($start + 1) : 0 ?> to <?= min($start + $limit, $totalRows) ?> of <?= $totalRows ?> records
                </div>

                    <div class="page">
                        <?php if ($page > 1){ ?>
                            <a href="?page=1&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>">First</a>
                            <a href="?page=<?= $page - 1 ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>">&lt;</a>
                        <?php } ?>

                        Page <?= $page ?> of <?= $totalPages ?>

                        <?php if ($page < $totalPages){ ?>
                            <a href="?page=<?= $page + 1 ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>">&gt;</a>
                            <a href="?page=<?= $totalPages ?>&limit=<?= $limit ?>&search=<?= $search ?>&status=<?= $status ?>">Last</a>
                        <?php } ?>
                    </div>
                </div>
        </div>
    </main>
    
</body>
</html>