document.addEventListener('DOMContentLoaded', function() {
    // Form submission
    const loginForm = document.getElementById('loginForm');
    
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const remember = document.getElementById('remember').checked;
        
        // Simple validation
        if (!email || !password) {
            showError('Please fill in all fields');
            return;
        }
        
        // Simulate login process
        simulateLogin(email, password, remember);
    });
    
    // Toggle password visibility
    window.togglePassword = function() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.toggle-password');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
        }
    };
    
    // Social login buttons
    const socialButtons = document.querySelectorAll('.social-btn');
    socialButtons.forEach(button => {
        button.addEventListener('click', function() {
            const type = this.classList.contains('google') ? 'Google' : 
                         this.classList.contains('facebook') ? 'Facebook' : 'Twitter';
            
            showMessage(`Redirecting to ${type} login...`);
        });
    });
    
    // Forgot password link
    const forgotPassword = document.querySelector('.forgot-password');
    forgotPassword.addEventListener('click', function(e) {
        e.preventDefault();
        showMessage('Password reset link will be sent to your email if registered.');
    });
    
    // Sign up link
    const signUpLink = document.querySelector('.signup-link a');
    signUpLink.addEventListener('click', function(e) {
        e.preventDefault();
        showMessage('Redirecting to sign up page...');
    });
    
    // Floating labels for inputs
    const floatLabels = document.querySelectorAll('.floating input');
    floatLabels.forEach(input => {
        // Add placeholder with a space to prevent jumping
        if (!input.placeholder) input.placeholder = ' ';
        
        // Check if input has value on page load (for remember me functionality)
        if (input.value) {
            input.previousElementSibling.classList.add('active');
        }
    });
});

function simulateLogin(email, password, remember) {
    const loginBtn = document.querySelector('.login-btn');
    const originalText = loginBtn.innerHTML;
    
    // Show loading state
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    loginBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // This is just a simulation - in a real app, you would validate with your backend
        if (email.includes('@') && password.length >= 6) {
            showSuccess('Login successful! Redirecting...');
            
            // In a real app, you would redirect to the dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.html'; // This would be your dashboard page
            }, 1500);
        } else {
            showError('Invalid email or password. Please try again.');
            loginBtn.innerHTML = originalText;
            loginBtn.disabled = false;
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

// Add some dynamic effects to the bars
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