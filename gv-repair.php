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

.card{
    display: grid;
    grid-template-columns: repeat(2,1fr);
    gap: 1.8rem;
    margin: 2rem 0;
}

.content{
    background: var(--mint-color);
    border-radius: var(--radius-s);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: 0.3s;
}

.content:hover{
    transform: translateY(-4px);
}

.card-header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.2rem;
}

.user-info{
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.username{
    font-size: var(--s);
    font-weight: var(--weight-semibold);
}

.meta{
    font-size: 0.75rem;
    color: #777;
}

.status-badge{
    font-size: 0.75rem;
    padding: 6px 12px;
    border-radius: var(--radius-s);
    font-weight: var(--weight-semibold);
}

.status-badge.approved{
    color: var(--green-color);
    background: rgba(81,143,63,0.15);
}

.status-badge.pending{
    color: #b28704;
    background: rgba(255,193,7,0.18);
}

.status-badge.rejected{
    color: #c62828;
    background: rgba(244,67,54,0.15);
}

.card-image img{
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-body{
    padding: 1.2rem;
}

.card-body h3{
    margin-bottom: 1.6rem;
}

.card-body p{
    font-size: var(--s);
    color: #555;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.view-btn{
    position:relative;
    overflow: hidden;
    min-height: 20px;
    font-family: "Montserrat", sans-serif;
    background-color: transparent;
    border: 3px solid var(--green-color);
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
    color: var(--green-color);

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

.no-records{
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 1rem;
    color: var(--olive-green-color);
    opacity: 0.85;
}

.no-records p{
    font-size: 1.1rem;
    font-weight: var(--weight-medium);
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

    .card{
        grid-template-columns: 1fr;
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

            <h1>Manage Content</h1> <br>

            <h2>Community Contributions</h2>

            <?php
            include("conn.php");

            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $search = $_GET['search'] ?? '';
            $status = $_GET['status'] ?? '';

            $start = ($page - 1)* $limit;

            $where = [];

            if($search !== ''){
                $where[] = "(r.repair_id LIKE '%$search%')";
            }

            if ($status !== ''){
                $where[] = "r.status = '$status'";
            }

            $whereSQL = count($where) ? "WHERE " . implode(" AND ",$where) : "";

            $countSQL = "SELECT COUNT(*) AS total 
                         FROM repair r
                         JOIN user u ON r.user_id = u.user_id
                         $whereSQL";
            $countResult = mysqli_query($con, $countSQL);
            $totalRows = mysqli_fetch_assoc($countResult)['total'];
            $totalPages = ceil($totalRows / $limit);

            $sql = "SELECT r.*,
                           u.username
                    FROM repair r
                    JOIN user u ON r.user_id = u.user_id
                    $whereSQL
                    ORDER BY r.date DESC
                    LIMIT $start, $limit
                    ";
            $result = mysqli_query($con, $sql);
            $hasRecords = mysqli_num_rows($result) > 0;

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
                    <input type="search" name="search" placeholder="Search content by repair id" value ="<?= htmlspecialchars($search) ?>">
                    <button>Search</button>
                </div>

                <div>
                    Filter by:
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="Pending" <?= $status == 'Pending' ? 'selected' : '' ?>>Pending</option>

                        <option value="Approved" <?= $status == 'Approved' ? 'selected' : ''?>>Approved</option>

                        <option value="Rejected" <?= $status == 'Rejected' ? 'selected' : ''?>>Rejected</option>
                    </select>
                </div>

                <input type="hidden" name = "page" value="1">
            </form>

            <br>

            <?php if($hasRecords): ?>

            <div class="card">
                <?php while ($row = mysqli_fetch_assoc($result)):?>
                    <div class="content">

                        <div class="card-header">
                            <div class="user-info">
                                <p class="username"><?= htmlspecialchars($row['username']); ?></p>

                                <p class="user_id"><?= htmlspecialchars($row['user_id']); ?></p>

                                <p class="meta">
                                    Repair ID: <?= $row['repair_id']; ?>

                                    <?= date("d M Y", strtotime($row['date'])); ?>
                                </p>
                            </div>

                            <span class="status-badge <?= strtolower(str_replace(' ', '-', $row['status'])); ?>">
                            <?= $row['status']; ?>
                            </span>

                        </div>

                        <div class="card-image">
                            <img src="repair/<?= htmlspecialchars($row['image']); ?>" alt="Repair Image">
                        </div>

                        <div class="card-body">
                            <h3><?= htmlspecialchars($row['project_title']); ?></h3>

                            <a href="gv-viewRepair.php?id=<?= $row['repair_id']; ?>" class="view-btn">
                                View Details
                            </a>
                        </div>

                    </div>
                <?php endwhile; ?>

            </div>

            <?php else: ?>

                <div class="no-records">
                    <p>No records found</p>
                </div>

            <?php endif; ?>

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