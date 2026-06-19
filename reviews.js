// Review Management System
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the review system
    initReviewSystem();
});

function initReviewSystem() {
    // DOM Elements
    const reviewForm = document.getElementById('reviewForm');
    const ratingStars = document.querySelectorAll('.rating-input i');
    const ratingText = document.querySelector('.rating-text');
    const uploadTrigger = document.getElementById('uploadTrigger');
    const photoUpload = document.getElementById('photoUpload');
    const uploadedPhotos = document.getElementById('uploadedPhotos');
    const reviewsList = document.getElementById('reviewsList');
    const noReviews = document.getElementById('noReviews');
    const filterRestaurant = document.getElementById('filterRestaurant');
    const filterRating = document.getElementById('filterRating');
    const loadMoreBtn = document.getElementById('loadMore');
    const deleteModal = document.getElementById('deleteModal');
    const cancelDeleteBtn = document.querySelector('.btn-cancel');
    const confirmDeleteBtn = document.querySelector('.btn-confirm-delete');
    const closeModalBtn = document.querySelector('.close-modal');
    
    // State variables
    let currentRating = 0;
    let reviews = JSON.parse(localStorage.getItem('reviews')) || [];
    let reviewToDelete = null;
    let displayedReviews = 5;
    
    // Initialize the page
    initRatingSystem();
    initPhotoUpload();
    renderReviews();
    setupEventListeners();
    
    function initRatingSystem() {
        // Set up star rating interaction
        ratingStars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                highlightStars(rating);
                updateRatingText(rating);
            });
            
            star.addEventListener('mouseout', function() {
                highlightStars(currentRating);
                updateRatingText(currentRating);
            });
            
            star.addEventListener('click', function() {
                currentRating = parseInt(this.getAttribute('data-rating'));
                highlightStars(currentRating);
                updateRatingText(currentRating);
            });
        });
    }
    
    function highlightStars(rating) {
        ratingStars.forEach(star => {
            const starRating = parseInt(star.getAttribute('data-rating'));
            if (starRating <= rating) {
                star.classList.add('active');
                star.classList.remove('far');
                star.classList.add('fas');
            } else {
                star.classList.remove('active');
                star.classList.remove('fas');
                star.classList.add('far');
            }
        });
    }
    
    function updateRatingText(rating) {
        const texts = [
            'Select a rating',
            'Poor',
            'Fair',
            'Good',
            'Very Good',
            'Excellent'
        ];
        ratingText.textContent = texts[rating];
    }
    
    function initPhotoUpload() {
        // Set up photo upload functionality
        uploadTrigger.addEventListener('click', function() {
            photoUpload.click();
        });
        
        photoUpload.addEventListener('change', function(e) {
            const files = e.target.files;
            handlePhotoUpload(files);
        });
    }
    
    function handlePhotoUpload(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (!file.type.match('image.*')) continue;
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const photoDiv = document.createElement('div');
                photoDiv.className = 'uploaded-photo';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                
                const removeBtn = document.createElement('div');
                removeBtn.className = 'remove-photo';
                removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                removeBtn.addEventListener('click', function() {
                    photoDiv.remove();
                });
                
                photoDiv.appendChild(img);
                photoDiv.appendChild(removeBtn);
                uploadedPhotos.appendChild(photoDiv);
            };
            
            reader.readAsDataURL(file);
        }
        
        // Reset the file input
        photoUpload.value = '';
    }
    
    function setupEventListeners() {
        // Form submission
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitReview();
        });
        
        // Filter changes
        filterRestaurant.addEventListener('change', renderReviews);
        filterRating.addEventListener('change', renderReviews);
        
        // Load more button
        loadMoreBtn.addEventListener('click', function() {
            displayedReviews += 5;
            renderReviews();
        });
        
        // Delete modal
        cancelDeleteBtn.addEventListener('click', closeDeleteModal);
        confirmDeleteBtn.addEventListener('click', confirmDelete);
        closeModalBtn.addEventListener('click', closeDeleteModal);
        
        // Close modal when clicking outside
        window.addEventListener('click', function(e) {
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });
    }
    
    function submitReview() {
        const restaurant = document.getElementById('restaurantSelect').value;
        const title = document.getElementById('reviewTitle').value;
        const content = document.getElementById('reviewContent').value;
        
        if (currentRating === 0) {
            alert('Please select a rating');
            return;
        }
        
        // Get uploaded photos
        const photoElements = document.querySelectorAll('.uploaded-photo img');
        const photos = Array.from(photoElements).map(img => img.src);
        
        // Create new review
        const newReview = {
            id: Date.now().toString(),
            restaurant: restaurant,
            restaurantName: getRestaurantName(restaurant),
            title: title,
            content: content,
            rating: currentRating,
            photos: photos,
            date: new Date().toISOString(),
            reviewer: 'Current User', // In a real app, this would come from authentication
            helpful: 0,
            notHelpful: 0,
            userHasVoted: false
        };
        
        // Add to reviews array
        reviews.unshift(newReview);
        
        // Save to localStorage
        localStorage.setItem('reviews', JSON.stringify(reviews));
        
        // Reset form
        reviewForm.reset();
        currentRating = 0;
        highlightStars(0);
        updateRatingText(0);
        uploadedPhotos.innerHTML = '';
        
        // Re-render reviews
        displayedReviews = 5;
        renderReviews();
        
        // Show success message
        alert('Review submitted successfully!');
    }
    
    function getRestaurantName(restaurantId) {
        const restaurants = {
            'shah-jahan': 'Shah Jahan Grill Multan',
            'sonehri': 'Sonehri Restaurant Sahiwal',
            'salt-n-pepper': 'Salt n Pepper'
        };
        return restaurants[restaurantId] || 'Unknown Restaurant';
    }
    
    function renderReviews() {
        const restaurantFilter = filterRestaurant.value;
        const ratingFilter = filterRating.value;
        
        // Filter reviews
        let filteredReviews = reviews.filter(review => {
            if (restaurantFilter !== 'all' && review.restaurant !== restaurantFilter) {
                return false;
            }
            
            if (ratingFilter !== 'all' && review.rating !== parseInt(ratingFilter)) {
                return false;
            }
            
            return true;
        });
        
        // Check if there are any reviews
        if (filteredReviews.length === 0) {
            reviewsList.style.display = 'none';
            noReviews.style.display = 'block';
            loadMoreBtn.style.display = 'none';
            return;
        } else {
            reviewsList.style.display = 'block';
            noReviews.style.display = 'none';
        }
        
        // Limit to displayed reviews
        const reviewsToShow = filteredReviews.slice(0, displayedReviews);
        
        // Clear the list
        reviewsList.innerHTML = '';
        
        // Add reviews to the list
        reviewsToShow.forEach(review => {
            const reviewElement = createReviewElement(review);
            reviewsList.appendChild(reviewElement);
        });
        
        // Show/hide load more button
        if (filteredReviews.length > displayedReviews) {
            loadMoreBtn.style.display = 'block';
        } else {
            loadMoreBtn.style.display = 'none';
        }
    }
    
    function createReviewElement(review) {
        const reviewDiv = document.createElement('div');
        reviewDiv.className = 'review-card';
        reviewDiv.setAttribute('data-id', review.id);
        
        // Format date
        const reviewDate = new Date(review.date);
        const formattedDate = reviewDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        // Create stars HTML
        let starsHtml = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= review.rating) {
                starsHtml += '<i class="fas fa-star"></i>';
            } else {
                starsHtml += '<i class="far fa-star"></i>';
            }
        }
        
        // Create photos HTML
        let photosHtml = '';
        if (review.photos && review.photos.length > 0) {
            photosHtml = '<div class="review-photos">';
            review.photos.forEach(photo => {
                photosHtml += `<div class="review-photo"><img src="${photo}" alt="Review photo"></div>`;
            });
            photosHtml += '</div>';
        }
        
        // Get reviewer initial for avatar
        const reviewerInitial = review.reviewer.charAt(0).toUpperCase();
        
        reviewDiv.innerHTML = `
            <div class="review-header">
                <div class="reviewer-info">
                    <div class="reviewer-avatar">${reviewerInitial}</div>
                    <div class="reviewer-details">
                        <h4>${review.reviewer}</h4>
                        <div class="restaurant-name">${review.restaurantName}</div>
                        <div class="review-stars">${starsHtml}</div>
                    </div>
                </div>
                <div class="review-date">${formattedDate}</div>
            </div>
            <div class="review-content">
                <h3>${review.title}</h3>
                <p>${review.content}</p>
                ${photosHtml}
            </div>
            <div class="review-actions">
                <div class="helpful-actions">
                    <span>Was this review helpful?</span>
                    <button class="btn-helpful ${review.userHasVoted === 'helpful' ? 'active' : ''}" data-action="helpful">
                        <i class="fas fa-thumbs-up"></i> ${review.helpful}
                    </button>
                    <button class="btn-helpful ${review.userHasVoted === 'notHelpful' ? 'active' : ''}" data-action="notHelpful">
                        <i class="fas fa-thumbs-down"></i> ${review.notHelpful}
                    </button>
                </div>
                <button class="btn-delete">Delete</button>
            </div>
        `;
        
        // Add event listeners for helpful buttons
        const helpfulButtons = reviewDiv.querySelectorAll('.btn-helpful');
        helpfulButtons.forEach(button => {
            button.addEventListener('click', function() {
                const action = this.getAttribute('data-action');
                handleHelpfulVote(review.id, action);
            });
        });
        
        // Add event listener for delete button
        const deleteButton = reviewDiv.querySelector('.btn-delete');
        deleteButton.addEventListener('click', function() {
            openDeleteModal(review.id);
        });
        
        return reviewDiv;
    }
    
    function handleHelpfulVote(reviewId, action) {
        const reviewIndex = reviews.findIndex(review => review.id === reviewId);
        
        if (reviewIndex === -1) return;
        
        const review = reviews[reviewIndex];
        
        // Check if user has already voted
        if (review.userHasVoted) {
            if (review.userHasVoted === action) {
                // User is removing their vote
                if (action === 'helpful') {
                    review.helpful--;
                } else {
                    review.notHelpful--;
                }
                review.userHasVoted = false;
            } else {
                // User is changing their vote
                if (action === 'helpful') {
                    review.helpful++;
                    review.notHelpful--;
                } else {
                    review.helpful--;
                    review.notHelpful++;
                }
                review.userHasVoted = action;
            }
        } else {
            // User is voting for the first time
            if (action === 'helpful') {
                review.helpful++;
            } else {
                review.notHelpful++;
            }
            review.userHasVoted = action;
        }
        
        // Save to localStorage
        localStorage.setItem('reviews', JSON.stringify(reviews));
        
        // Re-render reviews
        renderReviews();
    }
    
    function openDeleteModal(reviewId) {
        reviewToDelete = reviewId;
        deleteModal.style.display = 'flex';
    }
    
    function closeDeleteModal() {
        reviewToDelete = null;
        deleteModal.style.display = 'none';
    }
    
    function confirmDelete() {
        if (!reviewToDelete) return;
        
        // Remove the review
        reviews = reviews.filter(review => review.id !== reviewToDelete);
        
        // Save to localStorage
        localStorage.setItem('reviews', JSON.stringify(reviews));
        
        // Re-render reviews
        displayedReviews = 5;
        renderReviews();
        
        // Close modal
        closeDeleteModal();
    }
}