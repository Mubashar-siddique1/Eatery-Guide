document.addEventListener('DOMContentLoaded', function() {
    // Form input animations
    const formGroups = document.querySelectorAll('.form-group');
    
    formGroups.forEach(group => {
        const input = group.querySelector('input, textarea');
        const label = group.querySelector('label');
        
        // Check if input has value on page load
        if (input.value !== '') {
            label.style.top = '-20px';
            label.style.fontSize = '0.8rem';
            label.style.color = '#ff6b6b';
            group.querySelector('.underline').style.width = '100%';
        }
        
        input.addEventListener('focus', function() {
            label.style.top = '-20px';
            label.style.fontSize = '0.8rem';
            label.style.color = '#ff6b6b';
            group.querySelector('.underline').style.width = '100%';
        });
        
        input.addEventListener('blur', function() {
            if (input.value === '') {
                label.style.top = '10px';
                label.style.fontSize = '1rem';
                label.style.color = '#6c757d';
                group.querySelector('.underline').style.width = '0';
            }
        });
    });
    
    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', function() {
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Toggle current item
            item.classList.toggle('active');
        });
    });
    
    // Form submission
    const contactForm = document.getElementById('contactForm');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('.btn-submit');
        const originalText = submitBtn.querySelector('span').textContent;
        const originalIcon = submitBtn.querySelector('i').className;
        
        // Show loading state
        submitBtn.querySelector('span').textContent = 'Sending...';
        submitBtn.querySelector('i').className = 'fas fa-spinner fa-spin';
        submitBtn.disabled = true;
        
        // Simulate form submission
        setTimeout(() => {
            // Show success state
            submitBtn.querySelector('span').textContent = 'Message Sent!';
            submitBtn.querySelector('i').className = 'fas fa-check';
            submitBtn.style.backgroundColor = '#28a745';
            
            // Reset form
            contactForm.reset();
            formGroups.forEach(group => {
                const label = group.querySelector('label');
                label.style.top = '10px';
                label.style.fontSize = '1rem';
                label.style.color = '#6c757d';
                group.querySelector('.underline').style.width = '0';
            });
            
            // Reset button after 3 seconds
            setTimeout(() => {
                submitBtn.querySelector('span').textContent = originalText;
                submitBtn.querySelector('i').className = originalIcon;
                submitBtn.style.backgroundColor = '#ff6b6b';
                submitBtn.disabled = false;
            }, 3000);
        }, 1500);
    });
    
    // Initialize animations
    initAnimations();
    
    // Re-run animations when scrolling
    window.addEventListener('scroll', function() {
        initAnimations();
    });
});

function initAnimations() {
    const animatedElements = document.querySelectorAll('.slide-up, .fade-in');
    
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

// Initialize Google Map
function initMap() {
    const mapElement = document.getElementById('contactMap');
    if (mapElement) {
        const map = new google.maps.Map(mapElement, {
            center: { lat: 31.5204, lng: 72.9237 }, // Coordinates for Burewala
            zoom: 15,
            styles: [
                {
                    "featureType": "poi",
                    "elementType": "labels",
                    "stylers": [
                        {
                            "visibility": "off"
                        }
                    ]
                }
            ]
        });
        
        new google.maps.Marker({
            position: { lat: 31.5204, lng: 72.9237 },
            map: map,
            title: "Arid University",
            icon: {
                url: "images/map-marker.png",
                scaledSize: new google.maps.Size(40, 40)
            }
        });
    }
}

// Load Google Maps API
function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap`;
    script.defer = true;
    script.async = true;
    document.head.appendChild(script);
}

// Load maps when needed
if (document.getElementById('contactMap')) {
    loadGoogleMaps();
}