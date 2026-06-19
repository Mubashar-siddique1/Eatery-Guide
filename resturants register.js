document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('restaurantRegisterForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const restaurantName = document.getElementById('restaurantName').value;
        const ownerName = document.getElementById('ownerName').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        const cuisineType = document.getElementById('cuisineType').value;
        const license = document.getElementById('license').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        // Validate form
        if (password !== confirmPassword) {
            alert('Passwords do not match!');
            return;
        }
        
        if (!restaurantName || !ownerName || !email || !phone || !address || !cuisineType || !license) {
            alert('Please fill in all required fields');
            return;
        }
        
        // In a real application, you would send this data to your backend
        console.log('Restaurant Registration Data:', {
            restaurantName,
            ownerName,
            email,
            phone,
            address,
            cuisineType,
            license,
            password // Note: In production, you would hash this before sending
        });
        
        // Show success message
        alert('Restaurant registration submitted successfully! Our team will review your application and contact you shortly.');
        form.reset();
    });
});

function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const toggleIcon = document.querySelector(`#${fieldId} + .toggle-password`);
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}