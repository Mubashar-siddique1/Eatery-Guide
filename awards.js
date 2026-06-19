document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            tabBtns.forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // In a real app, you would load data for the selected year
            const year = this.getAttribute('data-year');
            console.log(`Loading awards data for ${year}...`);
            
            // Simulate loading
            document.querySelector('.awards-content').style.opacity = '0.5';
            
            setTimeout(() => {
                document.querySelector('.awards-content').style.opacity = '1';
                alert(`Now showing awards for ${year}`);
            }, 500);
        });
    });
    
    // In a real app, you would have API calls to fetch award winners
    // and dynamically populate the page based on the selected year
});