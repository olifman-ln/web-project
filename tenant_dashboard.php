<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - EthioRent</title>
    <link rel="stylesheet" href="tenant.css">
</head>
<body>
    <button class="mobile-menu-toggle" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
    </button>

    <div class="tenant-dashboard">
        <!-- Sidebar -->
        <nav class="dashboard-sidebar">
            <div class="logo">Tenant Dashboard</div>
            <div class="nav-menu">
                <a href="#search" class="">
                    <i class="fas fa-search"></i> <a href="tenant_dashboard.html" class="link">Search</a>
                </a>
             <a href="#booking" class="nav-item">
           <a href="booking.html" class="link">Bookings</a>
        </a>
           <a href="#payments" class="nav-item">
            <i class="fas fa-wallet"></i> <a href="payment.html" class="link">payments</a>
                </a>
                <a href="#profile" class="nav-item">
                    <i class="fas fa-user"></i> <a href="tenantprofile.html" class="link">Profile</a>
                </a>
            </div>
        </nav>
<!-- Main Content -->
        <main class="dashboard-main">
            <!-- Search Section -->
            <section id="search">
                <div class="search-filters">
                    <input type="text" placeholder="Location" aria-label="Search location">
                    <input type="number" placeholder="Max Price (ETB)" aria-label="Maximum pric">
                    <select aria-label="Number of rooms">
                        <option>Any Rooms</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3+</option>
                    </select>
                    <button class="search-btn">
                        <br>
                        <i class="fas fa-search"></i> Update Search
                    </button>
                </div>
                <!-- House Listings Grid -->
                <div class="house-grid">
                <!-- House Card 1 -->
                <article class="house-card" role="article">
                <img src="image/house1.jpeg" alt="Modern apartment in Bole" class="house-image">
                <div class="house-details">
                <h3>Suitable House For Life</h3>
                <p class="price">ETB 15,000/mo</p>
                <div class="amenities">
                <span><i class="fas fa-bed"></i> 3 Bed</span>
                <span><i class="fas fa-bath"></i> 2 Bath</span>
                </div>
                <button class="view-details">
                <i class="fas fa-info-circle"></i>View Details
                    </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                    <img src="image/house3.jpg" alt="Modern apartment in Bole" class="house-image">
                    <div class="house-details">
                    <h3>Suitable House For Life</h3>
                    <p class="price">ETB 15,000/mo</p>
                    <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house7.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house1.jpeg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Hawasa</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> <a href="Hdetails.html">View Details</a>
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house1.jpg.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Addis Ababa</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house11.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Hossana</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 2 Room</span>
                                <span><i class="fas fa-bath"></i></span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house12.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Ambo</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Room</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house13.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Hossana</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house8.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <h3>Addis Ababa</h3>
                            <p class="price">ETB 15,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                                <span><i class="fas fa-bath"></i> 2 Bath</span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>
                    <article class="house-card" role="article">
                        <img src="image/house9.jpg" alt="Modern apartment in Bole" class="house-image">
                        <div class="house-details">
                            <h3>Suitable House For Life</h3>
                            <p class="price">ETB 6,000/mo</p>
                            <div class="amenities">
                                <span><i class="fas fa-bed"></i>2 Room</span>
                                <span><i class="fas fa-bath"></i> </span>
                            </div>
                            <button class="view-details">
                                <i class="fas fa-info-circle"></i> View Details
                            </button>
                        </div>
                    </article>

                    <!-- Add more house cards -->
                </div>
            </section>
        </main>
    </div>

    <script>
        // Mobile Menu Toggle
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.querySelector('.dashboard-sidebar');

        menuToggle.addEventListener('click', () => {
            sidebar.style.left = sidebar.style.left === '0px' ? '-100%' : '0px';
        });

        // Active Navigation
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.nav-item').forEach(i => {
                    i.classList.remove('active');
                });
                this.classList.add('active');
                sidebar.style.left = '-100%'; // Close mobile menu
            });
        });

        // Smooth Scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>