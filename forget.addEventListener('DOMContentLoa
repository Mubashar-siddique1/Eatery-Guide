document.addEventListener('DOMContentLoaded', function() {
    // Initialize form field animations
    const formGroups = document.querySelectorAll('.form-group');
    
    formGroups.forEach(group => {
        const input = group.querySelector('input');
        const label = group.querySelector('label');
        
        // Check if input has value on page load
        if (input.value !== '') {
            label.style.top = '-15px';
            label.style.left = '40px';
            label.style.fontSize = '0.8rem';
            label.style.color = '#ff6b6b';
            group.querySelector('.underline').style.width = 'calc(100% - 40px)';
        }
        
        input.addEventListener('focus', function() {
            label.style.top = '-15px';
            label.style.left = '40px';
            label.style.fontSize = '0.8rem';
            label.style.color = '#ff6b6b';
            group.querySelector('.underline').style.width = 'calc(100% - 40px)';
            group.querySelector('.input-icon').style.color = '#ff6b6b';
        });
        
        input.addEventListener('blur', function() {
            if (input.value === '') {
                label.style.top = '15px';
                label.style.left = '40px';
                label.style.fontSize = '1rem';
                label.style.color = '#6c757d';
                group.querySelector('.underline').style.width = '0';
                group.querySelector('.input-icon').style.color = '#6c757d';
            }
        });
    });
    
    // Form submission
    const passwordForm = document.getElementById('passwordForm');
    const successMessage = document.querySelector('.success-message');
    const emailDisplay = document.querySelector('.email-display');
    
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.btn-reset');
            const submitText = submitBtn.querySelector('span');
            const submitIcon = submitBtn.querySelector('i');
            const originalText = submitText.textContent;
            const originalIconClass = submitIcon.className;
            const email = document.getElementById('email').value;
            
            // Show loading state
            submitText.textContent = 'Sending...';
            submitIcon.className = 'fas fa-spinner fa-spin';
            submitBtn.disabled = true;
            
            // Simulate sending reset link
            setTimeout(() => {
                // Show success message
                emailDisplay.textContent = email;
                successMessage.classList.add('active');
                passwordForm.style.opacity = '0';
                passwordForm.style.pointerEvents = 'none';
                
                // Reset button (though form is hidden)
                submitText.textContent = originalText;
                submitIcon.className = originalIconClass;
                submitBtn.disabled = false;
            }, 1500);
        });
    }
    
    // Resend email functionality
    const resendBtn = document.querySelector('.btn-resend');
    if (resendBtn) {
        resendBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const icon = document.createElement('i');
            icon.className = 'fas fa-spinner fa-spin';
            this.innerHTML = '';
            this.appendChild(document.createTextNode('Resending...'));
            this.appendChild(icon);
            this.disabled = true;
            
            // Simulate resend
            setTimeout(() => {
                this.innerHTML = '';
                this.appendChild(document.createTextNode('Resend Email'));
                this.disabled = false;
                
                // Show confirmation
                const checkIcon = document.createElement('i');
                checkIcon.className = 'fas fa-check';
                this.innerHTML = '';
                this.appendChild(document.createTextNode('Sent!'));
                this.appendChild(checkIcon);
                
                // Reset after delay
                setTimeout(() => {
                    this.innerHTML = '';
                    this.appendChild(document.createTextNode('Resend Email'));
                }, 2000);
            }, 1000);
        });
    }
    
    // Initialize animations
    initAnimations();
});

function initAnimations() {
    // Create floating background circles
    const bgCircles = document.querySelector('.password-bg-circles');
    if (bgCircles) {
        for (let i = 0; i < 8; i++) {
            const circle = document.createElement('div');
            circle.classList.add('floating-circle');
            
            // Random properties
            const size = Math.random() * 20 + 10;
            const posX = Math.random() * 100;
            const posY = Math.random() * 100;
            const delay = Math.random() * 5;
            const duration = Math.random() * 10 + 10;
            const opacity = Math.random() * 0.3 + 0.1;
            
            circle.style.width = `${size}px`;
            circle.style.height = `${size}px`;
            circle.style.left = `${posX}%`;
            circle.style.top = `${posY}%`;
            circle.style.animationDelay = `${delay}s`;
            circle.style.animationDuration = `${duration}s`;
            circle.style.opacity = opacity;
            
            bgCircles.appendChild(circle);
        }
    }
    
    // Check for elements in viewport
    const animatedElements = document.querySelectorAll('.slide-up');
    
    animatedElements.forEach(el => {
        if (isElementInViewport(el)) {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            observer.observe(el);
        }
    });
}

function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}