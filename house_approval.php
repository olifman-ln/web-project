<?php
// Include database connection
include('db.php');

// Fetch house listings from the database with 'Pending' status
$query = "SELECT * FROM houses WHERE status = 'Pending'";
$result = mysqli_query($conn, $query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle approval or rejection
    $house_id = intval($_POST['house_id']);
$action = mysqli_real_escape_string($conn, $_POST['action']);

    $house_id = $_POST['house_id'];
    $action = $_POST['action'];

    if ($action == 'approve') {
        $update_query = "UPDATE houses SET status = 'Approved' WHERE id = $house_id";
    } elseif ($action == 'reject') {
        $update_query = "UPDATE houses SET status = 'Rejected' WHERE id = $house_id";
    }

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Listing status updated successfully'); window.location.href='house_approval.php';</script>";
    } else {
        echo "<script>alert('Error updating status');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Approval - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

header {
    background-color: #ffffff;
    color: black;
    padding: 10px 20px;
    text-align: center;
}

h1 {
    margin: 0;
    font-size: 2em;
}

/* Search and Filter Section */
.search-filter {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.search-filter input,
.search-filter select {
    padding: 10px;
    font-size: 1rem;
    border: 1px solid #ddd;
    border-radius: 5px;
}

/* Table Styles */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background-color: white;
}

table th,
table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #ffffff;
    color: black;
}

table td img {
    width: 50px;
    height: auto;
    border-radius: 5px;
}
#pagination button {
    padding: 8px 12px;
    margin: 0 5px;
    border: none;
    background-color: #3498db;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

#pagination button:hover {
    background-color: #2980b9;
}

/* Button Styles */
button {
    padding: 8px 16px;
    font-size: 1rem;
    cursor: pointer;
    border: none;
    border-radius: 5px;
}

button.approve-btn {
    background-color: #28a745;
    color: white;
}

button.reject-btn {
    background-color: #dc3545;
    color: white;
}

button:hover {
    opacity: 0.9;
}

/* Table Row Hover */
tr:hover {
    background-color: #f1f1f1;
}

/* Responsive Styles */
@media (max-width: 1200px) {
    .search-filter {
        flex-direction: column;
        align-items: center;
    }

    .search-filter input,
    .search-filter select {
        width: 100%;
        margin-bottom: 10px;
    }
    
    table th, table td {
        font-size: 0.9rem;
        padding: 10px 12px;
    }
}

@media (max-width: 768px) {
    header {
        padding: 15px;
    }

    h1 {
        font-size: 1.5em;
    }

    table th, table td {
        font-size: 0.8rem;
        padding: 8px 10px;
    }

    .search-filter {
        flex-direction: column;
        align-items: stretch;
    }

    .search-filter input,
    .search-filter select {
        width: 100%;
        margin-bottom: 10px;
    }

    table {
        overflow-x: auto;
        display: block;
        white-space: nowrap;
    }
}

@media (max-width: 480px) {
    table {
        font-size: 0.75rem;
    }

    table th, table td {
        padding: 6px 8px;
    }

    button {
        padding: 6px 12px;
        font-size: 0.9rem;
    }

    .search-filter input,
    .search-filter select {
        font-size: 0.85rem;
    }

    h1 {
        font-size: 1.25em;
    }

    .search-filter {
        margin-top: 10px;
    }
}

    </style>

</head>
<body>
    <!-- Admin Dashboard Header -->
    <header>
        <h1>Admin Dashboard - House Approval</h1>
        <!-- Search and Filter Section -->
        <div class="search-filter">
            <input type="text" id="search" placeholder="Search by house title or location..." onkeyup="searchTable()">
            <select id="statusFilter" onchange="filterTable()">
                <option value="">Filter by Status</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>
    </header>

    <!-- House Approval Table -->
    <table id="houseTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Bedrooms</th>
                <th>Views</th>
                <th>Location</th>
                <th>Owner ID</th>
                <th>Status</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Actions</th>

            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td> <!-- Display house ID -->
                <td><?php echo $row['title']; ?></td>
                <td><?php echo substr($row['description'], 0, 100); ?>...</td> <!-- Show part of the description -->
                <td><?php echo "₵" . number_format($row['price']); ?></td>
                <td><?php echo $row['bedrooms']; ?></td>
                <td><?php echo $row['views']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['owner_id']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td>
    <form method="POST" class="action-form" onsubmit="return confirmAction('approve');" style="display:inline-block;">
        <input type="hidden" name="house_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="action" value="approve">
        <button type="submit" class="approve-btn" title="Approve"><i class="fas fa-check-circle"></i></button>

    </form>
    <form method="POST" class="action-form" onsubmit="return confirmAction('reject');" style="display:inline-block;">
        <input type="hidden" name="house_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="action" value="reject">
        <button type="submit" class="reject-btn" title="Reject"><i class="fas fa-times-circle"></i></button>

    </form>
</td>

                <td>
                    <img src="images/<?php echo $row['image']; ?>" alt="House Image" width="50">
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
    <form method="POST" style="display:inline-block;">
        <input type="hidden" name="house_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="action" value="approve">
        <button type="submit" class="approve-btn">Approve</button>
    </form>
    <form method="POST" style="display:inline-block;">
        <input type="hidden" name="house_id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="action" value="reject">
        <button type="submit" class="reject-btn">Reject</button>
    </form>
</td>

            </tr>
            <?php } ?>
        </tbody>
    </table>
    <div id="pagination" style="text-align:center; margin-top:20px;"></div>


    <!-- JavaScript to handle search, filter, and actions -->
    <script>
        function searchTable() {
            let input = document.getElementById("search");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("houseTable");
            let rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName("td");
                let title = cells[1].textContent || cells[1].innerText; // Title is now in column 1 (index 1)
                let location = cells[6].textContent || cells[6].innerText; // Location is in column 6 (index 6)

                if (title.toUpperCase().indexOf(filter) > -1 || location.toUpperCase().indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }

        // Filter function to filter by approval status
        function filterTable() {
            let filter = document.getElementById("statusFilter").value;
            let table = document.getElementById("houseTable");
            let rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                let status = rows[i].getElementsByTagName("td")[8].textContent || rows[i].getElementsByTagName("td")[8].innerText; // Status is in column 8 (index 8)
                if (filter === "" || status === filter) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }
        function confirmAction(action) {
    return confirm("Are you sure you want to " + action + " this house listing?");
    
    const rowsPerPage = 10;
    let currentPage = 1;

    function paginateTable() {
        const table = document.getElementById("houseTable");
        const rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");
        const totalPages = Math.ceil(rows.length / rowsPerPage);

        for (let i = 0; i < rows.length; i++) {
            rows[i].style.display = (i >= (currentPage - 1) * rowsPerPage && i < currentPage * rowsPerPage) ? "" : "none";
        }

        const pagination = document.getElementById("pagination");
        pagination.innerHTML = "";
        for (let i = 1; i <= totalPages; i++) {
            pagination.innerHTML += `<button onclick="goToPage(${i})" ${i === currentPage ? 'style="font-weight:bold;"' : ''}>${i}</button>`;
        }
    }

    function goToPage(page) {
        currentPage = page;
        paginateTable();
    }

    window.onload = function () {
        paginateTable();
    };


}
    </script>
    



</body>
</html>
