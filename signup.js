document.addEventListener('DOMContentLoaded', function() {
    // Form submission
    const signupForm = document.getElementById('signupForm');
    
    signupForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const firstName = document.getElementById('firstName').value;
        const lastName = document.getElementById('lastName').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const foodPreference = document.getElementById('foodPreference').value;
        const agreeTerms = document.getElementById('agreeTerms').checked;
        
        // Validate form
        if (!firstName || !lastName || !email || !password || !confirmPassword || !agreeTerms) {
            showError('Please fill in all required fields');
            return;
        }
        
        if (password !== confirmPassword) {
            showError('Passwords do not match');
            return;
        }
        
        if (password.length < 8) {
            showError('Password must be at least 8 characters');
            return;
        }
        
        // Simulate signup process
        simulateSignup(firstName, lastName, email, password, foodPreference);
    });
    
    // Toggle password visibility
    window.togglePassword = function(fieldId) {
        const passwordInput = document.getElementById(fieldId);
        const toggleIcon = passwordInput.nextElementSibling;
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
        }
    };
    
    // Social signup buttons
    const socialButtons = document.querySelectorAll('.social-btn');
    socialButtons.forEach(button => {
        button.addEventListener('click', function() {
            const type = this.classList.contains('google') ? 'Google' : 'Facebook';
            showMessage(`Redirecting to ${type} sign up...`);
        });
    });
    
    // Rotating testimonials
    const testimonials = document.querySelectorAll('.testimonial');
    let currentTestimonial = 0;
    
    function rotateTestimonials() {
        testimonials[currentTestimonial].classList.remove('active');
        currentTestimonial = (currentTestimonial + 1) % testimonials.length;
        testimonials[currentTestimonial].classList.add('active');
    }
    
    // Rotate every 5 seconds
    setInterval(rotateTestimonials, 5000);
    
    // Animate bars on hover
    const bars = document.querySelectorAll('.bar');
    bars.forEach((bar, index) => {
        bar.addEventListener('mouseover', () => {
            bar.style.transform = 'scaleY(2)';
            bar.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
        });
        
        bar.addEventListener('mouseout', () => {
            bar.style.transform = 'scaleY(1)';
            bar.style.backgroundColor = 'rgba(255, 255, 255, 0.7)';
        });
    });
});

function simulateSignup(firstName, lastName, email, password, foodPreference) {
    const signupBtn = document.querySelector('.signup-btn');
    const originalText = signupBtn.innerHTML;
    
    // Show loading state
    signupBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    signupBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // This is just a simulation - in a real app, you would send data to your backend
        if (email.includes('@')) {
            showSuccess('Account created successfully! Redirecting...');
            
            // In a real app, you would redirect to the dashboard or welcome page
            setTimeout(() => {
                window.location.href = 'welcome.html'; // This would be your welcome page
            }, 1500);
        } else {
            showError('Invalid email address. Please try again.');
            signupBtn.innerHTML = originalText;
            signupBtn.disabled = false;
        }
    }, 1500);
}

function showMessage(message) {
    // Create or find message element
    let messageEl = document.querySelector('.message');
    if (!messageEl) {
        messageEl = document.createElement('div');
        messageEl.className = 'message';
        document.body.appendChild(messageEl);
    }
    
    messageEl.textContent = message;
    messageEl.style.display = 'block';
    messageEl.style.opacity = '1';
    
    // Hide after 3 seconds
    setTimeout(() => {
        messageEl.style.opacity = '0';
        setTimeout(() => {
            messageEl.style.display = 'none';
        }, 500);
    }, 3000);
}

function showError(message) {
    const messageEl = document.createElement('div');
    messageEl.className = 'message error';
    messageEl.textContent = message;
    document.body.appendChild(messageEl);
    
    setTimeout(() => {
        messageEl.style.opacity = '1';
    }, 10);
    
    setTimeout(() => {
        messageEl.style.opacity = '0';
        setTimeout(() => {
            messageEl.remove();
        }, 500);
    }, 3000);
}

function showSuccess(message) {
    const messageEl = document.createElement('div');
    messageEl.className = 'message success';
    messageEl.textContent = message;
    document.body.appendChild(messageEl);
    
    setTimeout(() => {
        messageEl.style.opacity = '1';
    }, 10);
    
    setTimeout(() => {
        messageEl.style.opacity = '0';
        setTimeout(() => {
            messageEl.remove();
        }, 500);
    }, 3000);
}