<?php
    session_start();
    include("conn.php");
    include("navbar.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Items</title>
    
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="manage_items.css">
</head>
<body>
    <!-- read all features (search / filter/ pagination) -->
    <?php
        // 5 rows per page by default
        $row_per_page = 5;
        // pager form inputs 
        $page = isset($_POST['page']) ? (int)$_POST['page'] : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
        if ($page < 1) $page = 1;
        $q = isset($_POST['q']) ? trim($_POST['q']) : (isset($_GET['q']) ? trim($_GET['q']) : '');
        $status = isset($_POST['status']) ? trim($_POST['status']) : (isset($_GET['status']) ? trim($_GET['status']) : '');

        // get distinct statuses for the filter select options
        $status_options = array();
        $res_status = mysqli_query($con, "SELECT DISTINCT status FROM item");
        if ($res_status) {
            while ($r = mysqli_fetch_assoc($res_status)) {
                $s = trim($r['status']);
                if ($s !== '') $status_options[] = $s;
            }
            mysqli_free_result($res_status);
        }
        // build a where clause so that it can fetch what the user's search / filter and match items into rows
        $where_parts = array();
        if ($q !== '') {
            $esc = mysqli_real_escape_string($con, $q);
            $where_parts[] = "(i.item_id LIKE '%" . $esc . "%' OR i.item_name LIKE '%" . $esc . "%')";
        }
        if ($status !== '') {
            $escs = mysqli_real_escape_string($con, $status);
            $where_parts[] = "i.status = '" . $escs . "'";
        }
        $where_sql = !empty($where_parts) ? ' WHERE ' . implode(' AND ', $where_parts) : '';

        // compute total matching rows so we can display it in the controls
        $count_res2 = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM item i" . $where_sql);
        $total = 0;
        if ($count_res2) {
            $crow2 = mysqli_fetch_assoc($count_res2);
            $total = isset($crow2['cnt']) ? (int)$crow2['cnt'] : 0;
            mysqli_free_result($count_res2);
        }
    ?>
    
    <!-- title -->
    <h2 class="header-text">Manage Item Requests</h2>
    <!-- controls (search / filter / pagination) -->
    <form method="post" class="controls" id="controls-form">
        <div class="left">
            <label>Showing <strong id="controls-total-server"><?php echo (int)$total; ?></strong> entries</label>
        </div>
        <div class="center">
            <input type="search" id="table-search" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search item by id or name" />
        </div>
        <div class="right">
            <label>Filter by:
                <select id="filter-status" name="status" onchange="this.form.submit()">
                    <option value="">Status</option>
                    <?php foreach($status_options as $so){ $sel = ($so === $status) ? ' selected' : ''; echo "<option value=\"" . htmlspecialchars($so) . "\"$sel>" . htmlspecialchars($so) . "</option>"; } ?>
                </select>
            </label>
        </div>
    </form>
    <!-- table container -->
    <div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>Item ID</th>
                <th>Item Name</th>
                <th>Item Price</th>
                <th>Status</th>
                <th>Category</th>
                <th>User ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
            // pagination (server-side): $where_sql and $total were computed earlier
                $offset = ($page - 1) * $row_per_page;
                $total_pages = $total > 0 ? (int)ceil($total / $row_per_page) : 1;
                if ($page > $total_pages) $page = $total_pages;
                $offset = ($page - 1) * $row_per_page;

            $sql_item = "SELECT i.*, c.category_name, u.user_id AS owner_id
                         FROM item i
                         LEFT JOIN category c ON i.category_id = c.category_id
                         LEFT JOIN `user` u ON i.user_id = u.user_id
                         " . $where_sql . "
                         ORDER BY i.item_id ASC
                         LIMIT " . (int)$row_per_page . " OFFSET " . (int)$offset;
            $result = mysqli_query($con, $sql_item);
            $cards = '';
            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id = $row['item_id'];
                        $name = $row['item_name'];
                        $price = $row['price'];
                        // format price with RM prefix
                        if ($price === null || $price === '') {
                            $price_display = '';
                        } else {
                            if (is_numeric($price)) {
                                $price_display = 'RM ' . number_format((float)$price, 2);
                            } else {
                                $price_display = 'RM ' . $price;
                            }
                        }
                        $row_status = $row['status'];
                        // category_name comes from the joined table; fall back to category_id if missing
                        $category = isset($row['category_name']) && $row['category_name'] !== '' ? 
                            $row['category_name'] : ($row['category'] ?? 
                            $row['category_id'] ?? '');
                        // owner_id comes from joined user table; fall back to item.user_id
                        $owner = $row['owner_id'] ?? ($row['user_id'] ?? '');
                        
                        echo "<tr>";
                        echo "<td>" .$row['item_id']. "</td>";
                        echo "<td>" .$row['item_name']. "</td>";
                        echo "<td>" . htmlspecialchars($price_display) . "</td>";
                        echo "<td>" . htmlspecialchars($row_status) . "</td>";
                        echo "<td>" .$category. "</td>";
                        echo "<td>" .$owner. "</td>";
                        $viewUrl = 'view_items.php?item_id=' . urlencode($id) . '&return=manage_items.php';
                        echo "<td class='actions'><a class='view-btn' href='" . htmlspecialchars($viewUrl, ENT_QUOTES) . "'>View details</a></td>";
                        echo "</tr>";

                        // build card markup (used on small screens)
                        $cards .= '<div class="card">';
                        $cards .= '<div class="card-field"><label>Item ID</label><div class="card-value">' . $id . '</div></div>';
                        $cards .= '<div class="card-field"><label>Item Name</label><div class="card-value">' . $name . '</div></div>';
                        $cards .= '<div class="card-field"><label>Price</label><div class="card-value">' . htmlspecialchars($price_display) . '</div></div>';
                        $cards .= '<div class="card-field"><label>Status</label><div class="card-value">' . htmlspecialchars($row_status) . '</div></div>';
                        $cards .= '<div class="card-field"><label>Category</label><div class="card-value">' . $category . '</div></div>';
                        $cards .= '<div class="card-field"><label>User ID</label><div class="card-value">' . $owner . '</div></div>';
                        $cards .= '<div class="card-actions"><a class="card-btn" href="view_items.php?item_id=' . urlencode($id) . '&return=manage_items.php">View details</a></div>';
                        $cards .= '</div>';
                    }
                    mysqli_free_result($result);
                } else {
                    echo "<tr><td colspan='7' class='empty'>No items found.</td></tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='empty'>Error: " . mysqli_error($conn) . "</td></tr>";
            }
        ?>
        </tbody>
    </table>
    </div>
    <script>
        // Ensure fixed navbar does not cover page content.
        (function(){
            function adjustPadding(){
                var hdr = document.querySelector('header');
                if(!hdr) return;
                var h = hdr.offsetHeight || hdr.getBoundingClientRect().height || 0;
                // clear any previous inline top padding then set computed value
                document.body.style.paddingTop = '';
                // small delay to allow fonts/layout to settle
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
    <?php
        // output card list (visible on small screens via CSS)
        echo '<div class="card-list">' . $cards . '</div>';
    ?>
    <div class="pager">
        <div id="display-info" class="pager-left">
            <?php
                $start_record = $total > 0 ? ($offset + 1) : 0;
                $end_record = $total > 0 ? min($offset + $row_per_page, $total) : 0;
                echo "Displaying " . $start_record . " to " . $end_record . " of " . $total . " records";
            ?>
        </div>
        <div class="pager-right" style="text-align:right;">
            <?php
                // pager using POST: create a hidden form and submit via JS so controls remain POST
                ?>
                <form id="pager-form" method="post" style="display:none;">
                    <input type="hidden" name="q" value="<?php echo htmlspecialchars($q); ?>" />
                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($status); ?>" />
                    <input type="hidden" name="per_page" value="<?php echo htmlspecialchars($row_per_page); ?>" />
                    <input type="hidden" name="page" id="pager-page" value="1" />
                </form>
                <?php
                function pager_link_js($p){
                    return "<a href=\"#\" onclick=\"document.getElementById('pager-page').value=$p;document.getElementById('pager-form').submit();return false;\">";
                }
                if ($page > 1) {
                    $prev = $page - 1;
                    echo pager_link_js(1) . "First</a> &nbsp;";
                    echo pager_link_js($prev) . "&lt; Prev</a> &nbsp;";
                } else {
                    echo "First &nbsp; &lt; Prev &nbsp;";
                }
                echo " Page " . $page . " of " . $total_pages . " ";
                if ($page < $total_pages) {
                    $next = $page + 1;
                    echo " &nbsp; " . pager_link_js($next) . "Next &gt;</a> ";
                    echo " &nbsp; " . pager_link_js($total_pages) . "Last</a> ";
                } else {
                    echo " &nbsp; Next &gt; &nbsp; Last";
                }
            ?>
        </div>
    </div>
</div>
    <!-- auto-submit search input after delay -->
    <script>
    (function(){
        var search = document.getElementById('table-search');
        var form = document.getElementById('controls-form');
        if(!search || !form) return;
        var timeout;
        search.addEventListener('input', function(){
            clearTimeout(timeout);
            timeout = setTimeout(function(){ form.submit(); }, 700);
        });
    })();
    </script>
</body>
</html>