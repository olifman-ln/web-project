<?php
include 'db_connection.php';

// Fetch house details
$query = "
    SELECT h.id, h.title, h.location, h.price, h.rooms, h.bathrooms, h.description,
           hd.additional_features, hd.images, hd.property_type, hd.square_footage, hd.floor_level, hd.pet_friendly, hd.available_from
    FROM houses h
    LEFT JOIN house_details hd ON h.id = hd.house_id
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>House Details - EthioRent</title>
    <link rel="stylesheet" href="tenant.css">
</head>
<body>
    <div class="dashboard-main">
        <h2>Available House Details</h2>
        <div class="house-grid">
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <div class="house-card">
                    <img src="<?php echo $row['images'] ?? 'default.jpg'; ?>" alt="House Image">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
                    <p><strong>Price:</strong> ETB <?php echo $row['price']; ?>/mo</p>
                    <p><strong>Rooms:</strong> <?php echo $row['rooms']; ?> | <strong>Baths:</strong> <?php echo $row['bathrooms']; ?></p>
                    <p><strong>Property Type:</strong> <?php echo $row['property_type']; ?></p>
                    <p><strong>Size:</strong> <?php echo $row['square_footage']; ?> sq ft | <strong>Floor:</strong> <?php echo $row['floor_level']; ?></p>
                    <p><strong>Pet Friendly:</strong> <?php echo $row['pet_friendly'] ? 'Yes' : 'No'; ?></p>
                    <p><strong>Available From:</strong> <?php echo $row['available_from']; ?></p>
                    <p><strong>Features:</strong> <?php echo $row['additional_features']; ?></p>
                    <p><?php echo $row['description']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
