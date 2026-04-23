<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Impact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="eco_impact.css">

    <?php
    // local DB connection (safe include)
    include 'conn.php';
    include 'navbar.php';
    ?>
</head>
<body>
    <div class="container-banner">
        <h1>Welcome to Eco Impact</h1>
        <p>A simple overview of CO₂ saved for each item and totals impact based on monthly rental history.</p>
    </div>
    <section class="categories-section">
        <?php
            // Fetch categories and compute total CO2 saved per category (graceful fallback)
        $cats = [];
        $chartLabels = [];
        $chartData = [];
        if(isset($con)){
            // Check category existence
            $res = mysqli_query($con, "SHOW TABLES LIKE 'category'");
            if($res && mysqli_num_rows($res)>0){
                // left-join chain: category -> item -> record -> ecoimpact
                $sql = "SELECT c.category_id, c.category_name, COALESCE(SUM(e.total_co2_save),0) AS co2_saved
                        FROM category c
                        LEFT JOIN item i ON i.category_id = c.category_id
                        LEFT JOIN record r ON r.item_id = i.item_id
                        LEFT JOIN ecoimpact e ON e.record_id = r.record_id
                        GROUP BY c.category_id, c.category_name
                        ORDER BY co2_saved DESC
                        LIMIT 20";
                $q = mysqli_query($con, $sql);
                if($q){
                    while($r = mysqli_fetch_assoc($q)){
                        $r['co2_saved'] = (float)$r['co2_saved'];
                        $cats[] = $r;
                    }
                }
            }
        }
        // Build arrays for chart
        foreach($cats as $c){
                $chartLabels[] = $c['category_name'];
                $chartData[] = round((float)$c['co2_saved'],2);
            }
            ?>

        <div id="cat-list" class="categories">
            <?php foreach($cats as $c): ?>
                <article class="cat-card">
                    <div class="cat-thumb">IMG</div>
                    <div class="cat-info">
                        <h3><?php echo htmlspecialchars($c['category_name']); ?></h3>
                        <p>Saved: <strong><?php echo htmlspecialchars(round((float)$c['co2_saved'],2)); ?> kg CO₂ per Rental</strong></p>
                    </div>
                </article>
            <?php endforeach; ?>
            </div>

            <a id="view-more-btn" class="view-more" href="#">View More</a>
        </section>

        <section class="estimator">
            <h2>Monthly Eco-Impact Estimator</h2>
            <div>OUR Impact — Track your contributions to CO₂ savings.</div>

            
            <div class="chart">
                
                <div class="chart-wrap">
                    <h4>Monthly CO₂ Savings by Category</h4>
                    <canvas id="co2Chart" class="co2-canvas"></canvas>
                </div>
            </div>
            

            <div class="summary-cards">
                <?php
                // Try to compute totals from DB (safe checks)
                $total_co = 'N/A'; $total_rentals = 'N/A';
                if(isset($con)){
                    // total CO₂ saved (try ecoimpact table)
                    $tco = mysqli_query($con, "SELECT SUM(total_co2_save) AS s FROM ecoimpact");
                    if($tco){ $row = mysqli_fetch_assoc($tco); if($row['s']!==null) $total_co = round($row['s'],2).' kg'; }
                    // total rentals for current month from record table if exists
                    $tr = mysqli_query($con, "SHOW TABLES LIKE 'record'");
                    if($tr && mysqli_num_rows($tr)>0){
                        $q = mysqli_query($con, "SELECT COUNT(*) AS c FROM record WHERE MONTH(start_date)=MONTH(CURRENT_DATE()) AND YEAR(start_date)=YEAR(CURRENT_DATE())");
                        if($q){ $r = mysqli_fetch_assoc($q); $total_rentals = intval($r['c']); }
                    }
                }
                ?>

                <div class="summary">
                    <div>Total CO₂ Saved in <?php echo date('F'); ?></div>
                    <div class="num"><?php echo $total_co; ?></div>
                </div>
                <div class="summary">
                    <div>Total Rental in <?php echo date('F'); ?></div>
                    <div class="num"><?php echo $total_rentals; ?></div>
                </div>
            </div>
        </section>
    

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Pass PHP data to external chart.js via a global object
        window.ecoChartData = {
            labels: <?php echo json_encode($chartLabels); ?> || [],
            data: <?php echo json_encode($chartData); ?> || []
        };
    </script>
    <script src="chart.js"></script>
    
</body>
</html>