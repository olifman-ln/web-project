<?php
include('db.php')
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Post a House</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #ffffff;
      margin: 0;
      padding: 0;
      color: #333333;
    }

    header {
      background-color: #337ab7;
      color: #ffffff;
      padding: 20px;
      text-align: center;
    }

    .form-container {
      max-width: 700px;
      margin: 40px auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #337ab7;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #555555;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    input[type="file"] {
      margin-bottom: 20px;
    }

    button {
      background-color: #337ab7;
      color: #ffffff;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #2b659a;
    }
  </style>
</head>
<body>

  <header>
    <h1>Post a New House</h1>
  </header>

  <div class="form-container">
    <h2>Fill in the property details</h2>
    <form action="post_house.php"method="POST" enctype="multipart/form-data">
      
      <label for="title">Title</label>
      <input type="text" id="title" name="title" placeholder="e.g. 2 Bedroom Apartment" required>

      <label for="location">Location</label>
      <input type="text" id="location" name="location" placeholder="e.g. Bole, Addis Ababa" required>

      <label for="price">Monthly Rent (ETB)</label>
      <input type="number" id="price" name="price" required>

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" placeholder="Describe the house features..." required></textarea>

      <label for="photo">Upload Photo</label>
      <input type="file" id="photo" name="photo" accept="image/*" required>

      <button type="submit">post house</button>
    </form>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.querySelector('form');
      const photoInput = document.getElementById('photo');
      const priceInput = document.getElementById('price');
      const fileTypes = ['image/jpeg', 'image/png', 'image/jpg'];
      const maxFileSize = 2 * 1024 * 1024; // 2MB
  
      // 🖼️ Image preview
      photoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
          if (!fileTypes.includes(file.type)) {
            alert("Only JPEG and PNG images are allowed.");
            this.value = "";
            return;
          }
  
          if (file.size > maxFileSize) {
            alert("Image must be less than 2MB.");
            this.value = "";
            return;
          }
  
          const reader = new FileReader();
          reader.onload = function (e) {
            let preview = document.getElementById('image-preview');
            if (!preview) {
              preview = document.createElement('img');
              preview.id = 'image-preview';
              preview.style.maxWidth = '100%';
              preview.style.marginTop = '10px';
              photoInput.insertAdjacentElement('afterend', preview);
            }
            preview.src = e.target.result;
          };
          reader.readAsDataURL(file);
        }
      });
  
      // ✅ Form validation
      form.addEventListener('submit', function (e) {
        const title = document.getElementById('title').value.trim();
        const location = document.getElementById('location').value.trim();
        const price = priceInput.value.trim();
        const desc = document.getElementById('description').value.trim();
        const photo = photoInput.files[0];
  
        if (!title || !location || !price || !desc || !photo) {
          alert("Please fill in all required fields.");
          e.preventDefault();
          return;
        }
  
        if (isNaN(price) || Number(price) <= 0) {
          alert("Please enter a valid positive rent price.");
          e.preventDefault();
          return;
        }
  
        if (!fileTypes.includes(photo.type)) {
          alert("Invalid image type. Only JPG and PNG allowed.");
          e.preventDefault();
          return;
        }
  
        if (photo.size > maxFileSize) {
          alert("Image must be less than 2MB.");
          e.preventDefault();
          return;
        }
  
        // Optional: Success alert (for now)
        alert("Form submitted successfully!");
      });
    });
  </script>
  

</body>
</html>
