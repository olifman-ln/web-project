document.addEventListener('DOMContentLoaded', () => {
    // Profile Picture Upload
    const profileUpload = document.getElementById('profileUpload');
    const profilePicture = document.querySelector('.profile-picture');
    
    profileUpload.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePicture.src = e.target.result;
                // Add API call to upload image
                console.log('Uploading new profile picture...');
            }
            reader.readAsDataURL(file);
        }
    });

    // Form Validation
    const profileForm = document.querySelector('form');
    const phoneInput = document.querySelector('input[type="tel"]');
    
    // Phone number validation (Ethiopian format)
    phoneInput.addEventListener('input', function(e) {
        const pattern = /^(?:\+251|0)(9\d{8})$/;
        if (!pattern.test(e.target.value)) {
            this.setCustomValidity('Please enter a valid Ethiopian phone number');
        } else {
            this.setCustomValidity('');
        }
    });

    // Password Validation
    const newPassword = document.querySelector('input[placeholder="Enter new password"]');
    const confirmPassword = document.querySelector('input[placeholder="Confirm new password"]');

    function validatePassword() {
        if (newPassword.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else {
            confirmPassword.setCustomValidity('');
        }
    }

    newPassword.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validatePassword);

    // Form Submission
    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = {
            name: profileForm.querySelector('input[type="text"]').value,
            email: profileForm.querySelector('input[type="email"]').value,
            phone: phoneInput.value,
            password: profileForm.querySelector('input[placeholder="Enter current password"]').value,
            newPassword: newPassword.value,
            notifications: {
                email: document.getElementById('emailNotifications').checked,
                sms: document.getElementById('smsNotifications').checked
            }
        };

        if (profileForm.checkValidity()) {
            try {
                // Simulate API call
                console.log('Saving changes:', formData);
                showToast('Profile updated successfully!', 'success');
            } catch (error) {
                showToast('Error updating profile', 'error');
            }
        }
    });

    // Toggle Password Visibility
    function setupPasswordToggle(input) {
        const wrapper = input.parentElement;
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'btn btn-link position-absolute end-0 top-50 translate-middle-y';
        toggle.innerHTML = '<i class="fas fa-eye"></i>';
        
        toggle.addEventListener('click', () => {
            const type = input.type === 'password' ? 'text' : 'password';
            input.type = type;
            toggle.innerHTML = type === 'password' ? 
                '<i class="fas fa-eye"></i>' : 
                '<i class="fas fa-eye-slash"></i>';
        });
        
        wrapper.appendChild(toggle);
    }

    document.querySelectorAll('input[type="password"]').forEach(setupPasswordToggle);

    // Delete Account Confirmation
    document.querySelector('.btn-outline-danger').addEventListener('click', (e) => {
        e.preventDefault();
        if (confirm('Are you sure you want to delete your account? This action cannot be undone!')) {
            // Handle account deletion
            console.log('Account deletion initiated');
        }
    });

    // Toast Notification
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type} border-0`;
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        new bootstrap.Toast(toast, { autohide: true, delay: 3000 }).show();
    }
});