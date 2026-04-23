<?php
session_start();
include("conn.php");
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';


// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$start = ($page - 1) * $limit;

if (!empty($search)) {
    $countResult = mysqli_query(
        $con,
        "SELECT COUNT(*) AS total FROM user 
         WHERE user_id LIKE '%$search%' 
            OR username LIKE '%$search%'"
    );
    $sql = "SELECT * FROM user 
            WHERE user_id LIKE '%$search%' 
               OR username LIKE '%$search%'
            LIMIT $start, $limit";
} else {
    $countResult = mysqli_query($con, "SELECT COUNT(*) AS total FROM user");
    $sql = "SELECT * FROM user LIMIT $start, $limit";
}

$totalRow = mysqli_fetch_assoc($countResult); 
$totalRecords = (int)$totalRow['total'];
$totalPages = max(1, (int)ceil($totalRecords / $limit));


$result = mysqli_query($con, $sql);
if (!empty($search) && mysqli_num_rows($result) === 0) {
    echo "<script>alert('User not found. Please try again');</script>";
}


$fromRecord = $totalRecords ? ($start + 1) : 0;
$toRecord = min($start + $limit, $totalRecords);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>URent - Manage Users</title>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="navbar.css">

<style>
:root{
  --dark-green-color: #2f4F2F;
  --green-color: #518f3f;
  --olive-green-color: #6B8E23;
  --light-green-color: #9DBD7F;
  --mint-green-color: #DDE8D5;
  --cream-color: #F8FAF6;

  --s: 0.9rem;
  --m: 1rem;
  --l: 1.5rem;
  --xl: 2rem;

  --weight-normal: 400;
  --weight-medium: 500;
  --weight-semibold: 600;
  --weight-bold: 700;
}

body {
  font-family: "Montserrat", sans-serif;
  margin: 0px;
  padding: 0;
  background-color: var(--cream-color);
}

.wrapper {
  width: min(1200px, 100% - 3rem);
  margin: 10px auto 40px;
}

h1 {
  margin-bottom: 30px;
  color: var(--dark-green-color);
  font-size: 2.5rem;
  font-weight: 700;
}

.controls {
  display: flex;
  justify-content: space-between;
  margin-bottom: 45px;
  flex-wrap: wrap;
  gap: 15px;
}

input[type="text"], select {
  padding: 14px;
  font-size: 1.2rem;
  width: 350px;
  border: 2px solid #ccc;
  border-radius: 6px;
}

/* ===== Donation-style table ===== */
table{
  width: 100%;
  border-collapse: collapse;
  background: var(--cream-color);
}

th, td{
  padding: 1rem;
}

th{
  background: var(--light-green-color);
  font-size: 1.2rem;
  color: var(--dark-green-color);
  font-weight: var(--weight-semibold);
}

tr:nth-of-type(2n){
  background: var(--mint-green-color);
}

td{
  text-align: center;
  font-size: var(--m);
  color: #333;
}

/* ===== Donation-style button ===== */
.view-btn{
  position:relative;
  overflow: hidden;
  min-height: 20px;
  font-family: "Montserrat", sans-serif;
  background-color: transparent;
  border: 3px solid var(--cream-color);
  padding: 10px 10px;
  cursor: pointer;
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
  background: linear-gradient(rgba(255,255,255,0), rgba(255,255,255,1) 50%, rgba(255,255,255,0));
  opacity: 0.4;
  transform: rotate(30deg);
  transition: 0.4s all;
}

.view-btn:hover{
  background-color: var(--cream-color);
  color: var(--light-green-color);
}

.view-btn:hover:after{
  left: calc(100% + 20px);
}

/* ===== Mobile table ===== */
@media screen and (max-width: 640px){
  th{ display: none; }

  td{
    display: grid;
    grid-template-columns: 15ch auto;
    padding: 0.5rem 1rem;
    text-align: left;
  }

  td:first-child{ padding-top: 2rem; }
  td:last-child{
    display: flex;
    justify-content: center;
    padding-bottom: 2rem;
  }

  td::before{
    font-weight: var(--weight-bold);
    
    color: var(--dark-green-color);
  }

  td:nth-of-type(1)::before{ content:"User ID"; }
  td:nth-of-type(2)::before{ content:"Username"; }
  td:nth-of-type(3)::before{ content:"Email Address"; }
  td:nth-of-type(4)::before{ content:"Phone Number"; }
  td:nth-of-type(5)::before{ content:"Account Status"; }
  td:nth-of-type(6)::before{ content:"Action"; }

  .view-btn{
    width: 100%;
    justify-content: center;
    padding: 12px;
    font-size: var(--s);
    margin-top: 0.5rem;
    border-width: 2px;
  }
}

/* ===== Pagination ===== */
.pagination{
  margin-top: 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  font-size: 1.2rem;
}

.pagination button{
  padding: 8px 14px;
  border-radius: 4px;
  border: 1px solid #ccc;
  background: white;
  cursor: pointer;
}

.pagination button:hover{
  background-color: var(--mint-green-color);
}
.no-data::before {
  content: none !important;
}

</style>
</head>

<body>

<?php include("navbar.php"); ?>

<div class="wrapper">
<h1>Manage Users</h1>

<div class="controls">
  <input type="text" placeholder="🔍 Search user by name or ID">
  <select>
    <option value="5" <?= $limit === 5 ? 'selected' : '' ?>>Show 5 entries</option>
    <option value="10" <?= $limit === 10 ? 'selected' : '' ?>>Show 10 entries</option>
  </select>
</div>

<table>
<tr>
  <th>User ID</th>
  <th>Username</th>
  <th>Email Address</th>
  <th>Phone Number</th>
  <th>Account Status</th>
  <th>Action</th>
</tr>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
  <td><?= htmlspecialchars($row['user_id']); ?></td>
  <td><?= htmlspecialchars($row['username']); ?></td>
  <td><?= htmlspecialchars($row['email']); ?></td>
  <td><?= isset($row['phone_number']) ? htmlspecialchars($row['phone_number']) : '-'; ?></td>
  <td style="color: <?= $row['status'] === 'Active' ? 'green' : 'black'; ?>;"> 
    <?= htmlspecialchars($row['status']); ?> 
  </td> 
  <td>
    <a href="View_details_in_Manage_User.php?user_id=<?= htmlspecialchars($row['user_id']); ?>" class="view-btn">View More</a>
  </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
  <td colspan="6" class="no-data" style="text-align:center;font-weight:600;">
    No user found
  </td>
</tr>
<?php endif; ?>

</table>

<div class="pagination">
  <div>
    Displaying <?= $fromRecord; ?> to <?= $toRecord; ?> of <?= $totalRecords; ?> records
  </div>
  <div>
    <a href="?page=1"><button>First</button></a>
    <a href="?page=<?= max(1, $page-1); ?>"><button>&lt;</button></a>
    <span>Page <?= $page; ?> of <?= $totalPages; ?></span>
    <a href="?page=<?= min($totalPages, $page+1); ?>"><button>&gt;</button></a>
    <a href="?page=<?= $totalPages; ?>"><button>Last</button></a>
  </div>
</div>

</div>

<script src="navbar.js" defer></script>

<script>
document.querySelector('input[type="text"]').addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        e.preventDefault();
        window.location.href = "?search=" + encodeURIComponent(this.value.trim());
    }
});
</script>

</body>
</html>
