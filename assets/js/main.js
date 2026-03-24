document.addEventListener('DOMContentLoaded', function() {
    // Theme toggle functionality
    const themeBtn = document.querySelector('.theme-btn');
    if (themeBtn) {
        themeBtn.addEventListener('click', function() {
            document.documentElement.setAttribute('data-theme', 
                document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light');
        });
    }

    // Close message alert
    const closeMessage = document.querySelector('.close-message');
    if (closeMessage) {
        closeMessage.addEventListener('click', function() {
            const message = document.querySelector('.message');
            message.style.display = 'none';
        });
    }

    // Product quantity controls
    const decreaseBtns = document.querySelectorAll('.quantity-btn.decrease');
    const increaseBtns = document.querySelectorAll('.quantity-btn.increase');

    decreaseBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const input = this.nextElementSibling;
            const value = parseInt(input.value);
            if (value > parseInt(input.min)) {
                input.value = value - 1;
                
                // If part of a form, trigger form submission for cart updates
                const form = this.closest('form');
                if (form && form.classList.contains('quantity-form')) {
                    form.submit();
                }
            }
        });
    });

    increaseBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const value = parseInt(input.value);
            if (value < parseInt(input.max) || !input.max) {
                input.value = value + 1;
                
                // If part of a form, trigger form submission for cart updates
                const form = this.closest('form');
                if (form && form.classList.contains('quantity-form')) {
                    form.submit();
                }
            }
        });
    });

    // Password toggle
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            // Toggle icon
            const icon = this.querySelector('i');
            if (type === 'text') {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Product tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    if (tabBtns.length > 0) {
        tabBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Remove active class from all tabs and buttons
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
                
                // Add active class to current tab and button
                this.classList.add('active');
                document.querySelector(`.tab-content.${tabId}`).classList.add('active');
            });
        });
    }

    // Product gallery
    const thumbnails = document.querySelectorAll('.thumbnail');
    if (thumbnails.length > 0) {
        thumbnails.forEach(function(thumbnail) {
            thumbnail.addEventListener('click', function() {
                const mainImage = document.querySelector('.main-image img');
                const newSrc = this.querySelector('img').src;
                
                // Update main image
                mainImage.src = newSrc;
                
                // Update active thumbnail
                document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
                this.classList.add('active');
            });
        });
    }

    // Rating select
    const ratingStars = document.querySelectorAll('.rating-select i');
    if (ratingStars.length > 0) {
        ratingStars.forEach(function(star) {
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                highlightRating(rating);
            });
            
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                document.getElementById('rating').value = rating;
                highlightRating(rating);
            });
        });
        
        document.querySelector('.rating-select').addEventListener('mouseout', function() {
            const currentRating = parseInt(document.getElementById('rating').value) || 0;
            highlightRating(currentRating);
        });
        
        function highlightRating(rating) {
            ratingStars.forEach(function(star, index) {
                if (index < rating) {
                    star.classList.remove('far');
                    star.classList.add('fas');
                } else {
                    star.classList.remove('fas');
                    star.classList.add('far');
                }
            });
        }
    }

    // Write review toggle
    const writeReviewBtn = document.querySelector('.write-review-btn');
    const cancelReviewBtn = document.querySelector('.cancel-review');
    const reviewForm = document.querySelector('.review-form');
    
    if (writeReviewBtn && reviewForm) {
        writeReviewBtn.addEventListener('click', function() {
            reviewForm.style.display = 'block';
            this.style.display = 'none';
        });
    }
    
    if (cancelReviewBtn && reviewForm) {
        cancelReviewBtn.addEventListener('click', function() {
            reviewForm.style.display = 'none';
            writeReviewBtn.style.display = 'block';
        });
    }

    // Shop view toggle
    const gridViewBtn = document.querySelector('.view-btn.grid');
    const listViewBtn = document.querySelector('.view-btn.list');
    const productsGrid = document.querySelector('.products-grid');
    
    if (gridViewBtn && listViewBtn && productsGrid) {
        gridViewBtn.addEventListener('click', function() {
            productsGrid.classList.remove('view-list');
            productsGrid.classList.add('view-grid');
            gridViewBtn.classList.add('active');
            listViewBtn.classList.remove('active');
            
            // Save preference to localStorage
            localStorage.setItem('shop-view', 'grid');
        });
        
        listViewBtn.addEventListener('click', function() {
            productsGrid.classList.remove('view-grid');
            productsGrid.classList.add('view-list');
            listViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            
            // Save preference to localStorage
            localStorage.setItem('shop-view', 'list');
        });
        
        // Load saved preference
        const savedView = localStorage.getItem('shop-view');
        if (savedView === 'list') {
            listViewBtn.click();
        }
    }

    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    if (menuToggle && adminSidebar) {
        menuToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('open');
        });
    }
});