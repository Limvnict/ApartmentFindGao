<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'landlord') {
    echo "<script>
            alert('Access denied.');
            window.location.href='../index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Listing</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="nav">
        <a href="landlord_dashboard.php" class="nav-logo">ApartFind Gao</a>
        <div class="links">
            <a href="landlord_dashboard.php" class="link">Dashboard</a>
            <a href="../functions/logout.php" class="link">Sign Out</a>
        </div>
    </nav>
    <div class="page">
        <div class="phead">
            <div>
                <h1>Add New Listing</h1>
                <p>Post a new apartment for rent</p>
            </div>
        </div>
        <div class="c">
            <div class="cbody">
                <form action="../functions/apartment_add.php" method="POST" enctype="multipart/form-data">
                    <div class="formg">
                        <label for="">Apartment Name</label>
                        <input  type="text" name="Apt_name" placeholder="Gao Apt" required>
                    </div>
                    <div class="formg">
                        <label for="">Address</label>
                        <input  type="text" name="location" placeholder="Ugac Norte" required>
                    </div>
                    <div class="formg">
                        <div class="formg">
                            <label for="">Monthly Rent</label>
                            <input  type="number" name="price" placeholder="10000" required>
                        </div>  
                        <div class="formg">
                            <label for="">Unit Type</label>
                            <select  name="type" required>
                                <option value= "Studio">Studio</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Condominium">Condominium</option>
                                <option value="Penthouse">Penthouse</option>
                            </select>
                        </div>
                        <div class="formg">
                            <label for="">Bedrooms</label>
                            <input  type="number" name="bedrooms">
                        </div>
                        <div class="formg">
                            <label for="">Bathrooms</label>
                            <input  type="number" name="bathrooms">
                        </div>
                    </div>
                    <div class="formg">
                        <label for="">Status</label>
                        <select class="form" name="status">
                            <option value="Available">Available</option>
                            <option value="Reserved">Reserved</option>
                            <option value="Occupied">Occupied</option>
                        </select>
                    </div>
                    <div class="formg">
                        <label for="">Floor Area</label>
                        <input  type="number" name="sqm">
                    </div>
                    <div class="formg">
                        <label for="">Description</label>
                        <textarea class="control" name="description"></textarea>
                    </div>
                    <div class="formg">
                        <label for="">Conveniences</label>
                        <input class="control" type="text" name="convi">
                    </div>
                    <div class="formg">
                        <label for="">Apartment Picture</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                    <div>
                        <a href="landlord_dashboard.php" class="btn-outline">Cancel</a>
                        <button type="submit" name="add_apartment" class="btn-outline">Add Listing</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html> 