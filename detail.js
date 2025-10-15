// Fetch house details based on the house ID from URL
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const houseId = urlParams.get('house_id');
    if (houseId) {
        fetchHouseDetails(houseId);
    }
};

// Fetch house details from the backend
function fetchHouseDetails(houseId) {
    const houseDetailsContainer = document.getElementById('house-details');
    houseDetailsContainer.innerHTML = '<p>Loading...</p>';

    // Send request to backend to fetch house details
    fetch(`get_house_details.php?house_id=${houseId}`)
        .then(response => response.json())
        .then(data => {
            houseDetailsContainer.innerHTML = '';

            if (data) {
                houseDetailsContainer.innerHTML = `
                    <h2>${data.name}</h2>
                    <img src="${data.images}" alt="${data.name}">
                    <p><strong>Property Type:</strong> ${data.property_type}</p>
                    <p><strong>Location:</strong> ${data.location}</p>
                    <p><strong>Price:</strong> $${data.price}</p>
                    <p><strong>Square Footage:</strong> ${data.square_footage} sq ft</p>
                    <p><strong>Floor Level:</strong> ${data.floor_level}</p>
                    <p><strong>Available From:</strong> ${data.available_from}</p>
                    <p><strong>Additional Features:</strong> ${data.additional_features}</p>
                    <button class="btn-book" onclick="bookHouse(${data.id})">Book This House</button>
                `;
            } else {
                houseDetailsContainer.innerHTML = '<p>House not found.</p>';
            }
        })
        .catch(error => {
            houseDetailsContainer.innerHTML = '<p>Error loading house details.</p>';
            console.error('Error fetching house details:', error);
        });
}

// Function to handle booking action
function bookHouse(houseId) {
    if (confirm('Do you want to book this house?')) {
        // Redirect to booking page or backend booking logic
        window.location.href = `book_house.php?house_id=${houseId}`;
    }
}
