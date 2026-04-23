<?php
session_start();
include 'conn.php';
include 'navbar.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('You must be logged in to donate.'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

$categories = [
    ['name' => 'Clothing', 'points' => 10],
    ['name' => 'Furniture', 'points' => 20],
    ['name' => 'Books', 'points' => 5],
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name   = trim($_POST['item_name']);
    $category    = trim($_POST['category']);
    if (strtolower($category) === 'others') {
        if (empty($_POST['other_category'])) {
            echo "<script>alert('Please specify the category.');</script>";
            exit();
        }
        $category = trim($_POST['other_category']); // SAVE custom value
    }

    $description = trim($_POST['description']);
    $condition   = trim($_POST['condition']); 

    // File upload
    if (!empty($_FILES['image']['name'])) {
        $allowed_types = ['jpg','jpeg','png','gif','mp4','mov'];
        $file_name     = $_FILES['image']['name'];
        $file_ext      = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_types)) {
            echo "<script>alert('Invalid file type. Allowed types: jpg, jpeg, png, gif, mp4, mov');</script>";
        } else {
            $target_dir = "donation/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            $new_filename = uniqid("donation_", true) . "." . $file_ext;
            $target_file  = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                
                // Generate donation_id
                $result = mysqli_query($con, "SELECT donation_id FROM donation ORDER BY donation_id DESC LIMIT 1");
                $row = mysqli_fetch_assoc($result);
                if ($row) {
                    $last_id = intval(substr($row['donation_id'], 1));
                    $new_id  = 'D' . str_pad($last_id + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $new_id = 'D001';
                }

                $status = "Pending Verification";

                // Insert into database
                $stmt = $con->prepare("INSERT INTO donation 
                    (donation_id, item, category, description, conditions, image, status, user_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssss", $new_id, $item_name, $category, $description, $condition, $new_filename, $status, $user_id);

                if ($stmt->execute()) {
                    echo "<script>alert('Donation submitted successfully!'); window.location.href=window.location.href;</script>";
                } else {
                    echo "<script>alert('Error: Could not save donation.');</script>";
                }

                $stmt->close();

            } else {
                echo "<script>alert('Error uploading file.');</script>";
            }
        }
    } else {
        echo "<script>alert('Please upload an image or video.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donate Items</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #ffffffff;
        margin: 0;
    }

    .container {
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    h2 {
        font-weight: bold;
        margin-bottom: 10px;
    }

    p {
        font-weight: 300;
    }

    .donation-hero {
        background-color: #f2f2f2;
        padding: 30px 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 30px;
    }

    #start-donating-btn {
        display: inline-block;
        padding: 15px 30px;
        background-color: #8ceaa0e4;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        font-size: 18px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 20px;
    }

    #start-donating-btn:hover {
        background-color: #70d18d;
    }

    form {
        background: #ebfaecff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    form label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }

    form input, form textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    form button {
        margin-top: 15px;
        padding: 12px 20px;
        border: none;
        background-color: #8ceaa0e4;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        transition: 0.3s;
    }

    form button:hover {
        background-color: #70d18d;
    }

    .categories {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .category-card {
        background-color: #ebfaecff;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        text-align: center;
        padding: 20px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .category-card:hover {
        background-color: #d9f3dd;
    }

    .category-card p {
        margin: 5px 0 0;
        font-weight: 300;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .categories {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>
<body>
<div class="container">
    <div class="donation-hero">
        <h2>Donate Your Used Items</h2>
        <p>Help students in need by donating your gently used items and earn points for every donation.</p>
        <button id="start-donating-btn">Start Donating</button>
    </div>

    <!-- FORM SECTION -->
    <div id="donation-form">
        <form method="POST" enctype="multipart/form-data">
            <label>Item Name</label>
            <input type="text" name="item_name" required>
            
            <label>Category</label>
            <select name="category" id="category" required>
                <option value="">-- Select Category --</option>
                <option value="Books">Books</option>
                <option value="Electronics">Electronics</option>
                <option value="Furniture">Furniture</option>
                <option value="Tools">Tools</option>
                <option value="Others">Others</option>
            </select>

            <!-- This appears ONLY if user selects Others -->
            <div id="other-category-box" style="display:none;">
                <label>Please specify</label>
                <input type="text" name="other_category" id="other_category" placeholder="Enter category">
            </div>
      
            <label>Description</label>
            <textarea name="description" required></textarea>
            
            <label>Condition</label>
            <input type="text" name="condition" required>
            
            <label>Image</label>
            <input type="file" name="image" required>
            
            <button type="submit">Submit</button>
        </form>
    </div>

    <!-- DONATION CATEGORIES -->
    <h3>Donation Categories</h3>
    <p style="font-size:14px; font-weight:300; color:#555; margin-bottom:15px;">
        Example: If you donate an item in one of these categories, you will earn the points listed.
    </p>

    <div class="categories">
        <?php foreach ($categories as $cat): ?>
            <div class="category-card">
                <h4 style="margin-bottom:5px;"><?php echo $cat['name']; ?></h4>
                <p style="font-size:13px; font-weight:300; color:#555;">
                    Earn <?php echo $cat['points']; ?> points
                </p>
            </div>
        <?php endforeach; ?>
    </div>

<script>
    const categorySelect = document.getElementById('category');
    const otherBox = document.getElementById('other-category-box');
    const otherInput = document.getElementById('other_category');

    categorySelect.addEventListener('change', function () {
    if (this.value === 'Others') {
        otherBox.style.display = 'block';
        otherInput.required = true;
    } else {
        otherBox.style.display = 'none';
        otherInput.required = false;
        otherInput.value = '';
    }
});
</script>

<script>
    const btn = document.getElementById('start-donating-btn');
    const form = document.getElementById('donation-form');

    btn.addEventListener('click', () => {
        form.scrollIntoView({ behavior: 'smooth' });
    });
</script>
</body>
</html>
