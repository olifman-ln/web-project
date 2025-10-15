
<?php
include 'db.php';

// Get house ID
$houseId = intval($_GET['user_id']);

// Get house details with owner info
$sql = "SELECT h.*, u.name AS owner_name, u.id AS owner_id
        FROM houses h
        JOIN users u ON h.owner_id = u.id
        WHERE h.id = $houseId";
$result = $conn->query($sql);
$house = $result->fetch_assoc();
?>

<!-- House Info -->
<h2><?= $house['title'] ?></h2>
<p><?= $house['description'] ?></p>
<p>Price: <?= $house['price'] ?> ETB</p>
<p>Location: <?= $house['location'] ?></p>

<!-- Booking Form -->
<h3>Request Booking</h3>
<form action="submit-booking.php" method="POST">
    <input type="hidden" name="house_id" value="<?= $house['id'] ?>">
    <input type="hidden" name="owner_id" value="<?= $house['owner_id'] ?>">
    <textarea name="message" placeholder="Optional message..."></textarea>
    <button type="submit">Submit Booking Request</button>
</form>














<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
    <link rel="stylesheet" href="details.css">
  </head>
<body>
    <div class="center-nav">
        <a href="index.html" class="nav-link">Home</a>
        <a href="about.html" class="nav-link">About Us</a>
        <a href="contact.html" class="nav-link">Contact Us</a>
        </div>
    <section id="house-details" class="hidden">
        <!-- Header with Back Button 
        <div class="details-header">
            <button onclick="showSection('#search')" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Listings
            </button>
            <h1 class="property-title"></h1>
        </div>
    
        <!-- Image Gallery 
        <div class="gallery-container">
            <div class="main-gallery">
                <img src="image/house1.jpeg" alt="Main view" class="main-image" id="mainImage">
                <h1 class="property-title">Hawasa modern house for rent</h1>
            </div>
            </div>
    
        <!-- Property Details 
        <div class="property-details">
            <div class="price-section">
                <h1>Hawasa modern house for rent</h1>
                <span class="price">ETB 15,000/month</span>
            </div>
    
            <!-- Key Features 
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-bed"></i>
                    <div>
                        <span class="feature-value">3:</span>
                        <span class="feature-label">Bedrooms</span>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-bath"></i>
                    <div>
                        <span class="feature-value">2:</span>
                        <span class="feature-label">Bathrooms</span>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-expand"></i>
                   </div>
            </div>
    
            <!-- Amenities 
            <div class="amenities-section">
                <h2>Property Features</h2>
                <ul class="amenities-list">
                    <li><i class="fas fa-wifi"></i> High-speed WiFi</li>
                    <li><i class="fas fa-parking"></i> Free Parking</li>
                    <li><i class="fas fa-swimming-pool"></i> Swimming Pool</li>
                    <li><i class="fas fa-utensils"></i> Fully Equipped Kitchen</li>
                </ul>
            </div>
    
            <!-- Description 
            <div class="description-section">
                <h2>About This Property</h2>
                <p class="property-description">
                    Modern 3 bedroom apartment located in the heart of Hawasa. 
                    <br>
                    Features floor-to-ceiling windows, smart home system and 
                    Perfect for professionals looking for luxury living.
                </p>
            </div>
    
            <!-- Action Buttons 
            <div class="action-buttons">
                <button class="btn-primary" onclick="showBookingForm()">
                   <a href="booking.html"><i class="book"></i><h1>Book Now</h1></a>
                </button>
                <button class="save">
                    <i class="fav"></i> <h1>Save to Favorites</h1>
                </button>
            </div>
        </div>
    </section>
</body>
</html>-->