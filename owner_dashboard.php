<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>House Owner Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #e3f2fd;
      margin: 0;
      padding: 0;
      color: #333333;
    }

    header {
      background-color: white;
      color:black;
      padding: 20px;
      text-align: center;
      position: relative;
    }

    .toggle-menu {
      position: absolute;
      right: 20px;
      top: 20px;
      background: #ffffff;
      color: #337ab7;
      padding: 8px 12px;
      border: none;
      cursor: pointer;
      display: none;
    }

    @media screen and (max-width: 768px) {
      .toggle-menu {
        display: block;
      }
    }

    .dashboard-container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    .dashboard-title h2 {
      text-align: center;
      color: #337ab7;
      margin-bottom: 30px;
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s, background-color 0.2s;
      text-decoration: none;
      color: #333333;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .card.clicked {
      background-color: #e3f2fd;
    }

    .card h3 {
      margin-top: 0;
      color: #337ab7;
    }

    .card p {
      color: #555555;
    }

    .card-grid.collapsed {
      display: none;
    }
  </style>
</head>
<body>

  <header>
    <h1>House Owner Dashboard</h1>
    <button class="toggle-menu" onclick="toggleCards()">☰ Menu</button>
  </header>

  <div class="dashboard-container">
    <div class="dashboard-title">
      <h2>Manage your properties and interactions</h2>
    </div>

    <div class="card-grid" id="cardGrid">
      <a href="posthouse.php" class="card">
        <h3>Post a House</h3>
        <p>Form for property details (location, price, upload photos).</p>
      </a>
      <a href="manage_list.php" class="card">
        <h3>Manage Listings</h3>
        <p>Edit/delete listings, track admin approval status.</p>
      </a>
      <a href="inbox.php" class="card">
        <h3>Inbox / Notifications</h3>
        <p>View booking requests and tenant messages.</p>
      </a>
      <a href="payment_history.php" class="card">
        <h3>Payment History</h3>
        <p>Track received payments.</p>
      </a>
      <a href="owner_profile.php" class="card">
        <h3>Owner Profile</h3>
        <p>Update contact info or business details.</p>
      </a>
    </div>
  </div>

  <!-- JavaScript for interactivity -->
  <script>
    function toggleCards() {
      const grid = document.getElementById("cardGrid");
      grid.classList.toggle("collapsed");
    }

    // Optional: highlight clicked card
    const cards = document.querySelectorAll(".card");
    cards.forEach(card => {
      card.addEventListener("click", function(event) {
        cards.forEach(c => c.classList.remove("clicked"));
        this.classList.add("clicked");
      });
    });
  </script>

</body>
</html>
