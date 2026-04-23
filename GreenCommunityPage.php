<?php
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Community</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;    
        }

        .gc-wrapper {
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #2f4f2f;
            margin-bottom: 10px;
        }

        .gc-intro {
            text-align: center;
            font-size: 16px;
            color: #555;
            margin-bottom: 40px;
        }

        .gc-list {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .gc-card {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
            text-align: center;
            margin-bottom: 40px;
        }

        .gc-image {
            width: 100%;
            height: auto;
            margin-bottom: 16px;
        }

        .gc-image img {
            width: 30%;
            height: auto;
            margin: 0 auto;
            object-fit: cover;
        }

        .gc-card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .gc-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .gc-button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }

        .gc-button:hover {
            background-color: #218838;
        }

        @media screen and (max-width: 640px) {
            .gc-image img {
                width: 100%;   /* make image fill the card width */
                height: auto;  /* keep aspect ratio */
            }

            .gc-card {
                padding: 20px; /* reduce padding for smaller screens */
            }

            .gc-card h3 {
                font-size: 18px;
            }

            .gc-card p {
                font-size: 14px;
            }

            .gc-button {
                font-size: 14px;
                padding: 8px 16px;
            }
        }
    </style>
</head>

<body>
    <div class="gc-wrapper">
        <h1>Welcome to Green Community</h1>
        <p class="gc-intro">
            A dedicated space within URent that empowers users to take part in sustainability-driven solutions, innovation and collaboration.
        </p>

        <div class="gc-list">
            <div class="gc-card">
                <div class="gc-image">
                    <img src="pictures/estimator.jpg" alt="Eco-Impact Estimator">
                </div>
                <h3>Eco-Impact Estimator</h3>
                <p>See how your rentals help the environment. The page shows CO₂ saved and the monthly impact based on monthly rental history.</p>
                <a href="eco-impact.php" class="gc-button">Get Started</a>
            </div>

            <div class="gc-card">
                <div class="gc-image">
                    <img src="pictures/repairzone.jpg" alt="Green Repair Zone">
                </div>
                <h3>Green Repair Zone</h3>
                <p>DIY repair guides, recycled crafts videos, and community help users fix or repurpose their unused items instead of throwing them away.</p>
                <a href="repairZone.php" class="gc-button">Get Started</a>
            </div>

            <div class="gc-card">
                <div class="gc-image">
                    <img src="pictures/challengeIcon.png" alt="Sustainability Challenges">
                </div>
                <h3>Sustainability Challenges</h3>
                <p>A campaign to boost engagement. Users can earn more eco points when they join the challenges.</p>
                <a href="ViewChallenge.php" class="gc-button">Get Started</a>
            </div>

            <div class="gc-card">
                <div class="gc-image">
                    <img src="pictures/donationHub.jpg" alt="Donation Hub">
                </div>
                <h3>Donation Hub</h3>
                <p>Users can donate useable or permanently unused items.</p>
                <a href="donationpage.php" class="gc-button">Get Started</a>
            </div>
        </div>
    </div>

</body>
</html>