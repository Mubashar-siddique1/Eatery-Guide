document.addEventListener('DOMContentLoaded', function() {
    // Modal functionality
    const modal = document.getElementById('menuItemModal');
    const addBtn = document.getElementById('addMenuItem');
    const closeBtn = document.querySelector('.close-modal');
    
    addBtn.addEventListener('click', function() {
        modal.style.display = 'block';
    });
    
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    
});