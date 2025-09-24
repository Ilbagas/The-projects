 document.addEventListener('DOMContentLoaded', function() {
            // Cart Modal Functionality
            const cartIcon = document.getElementById('cart-icon');
            const cartModal = document.getElementById('cart-modal');
            const cartOverlay = document.getElementById('cart-overlay');
            const cartClose = document.getElementById('cart-close');
            
            // Open cart modal
            cartIcon.addEventListener('click', function() {
                cartModal.classList.add('active');
                cartOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent scrolling when cart is open
            });
            
            // Close cart modal
            function closeCart() {
                cartModal.classList.remove('active');
                cartOverlay.classList.remove('active');
                document.body.style.overflow = ''; // Enable scrolling again
            }
            
            cartClose.addEventListener('click', closeCart);
            cartOverlay.addEventListener('click', closeCart);
            
            // Close cart when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && cartModal.classList.contains('active')) {
                    closeCart();
                }
            });
            
            // Payment Modal Functionality (Belum Bayar)
            const paymentIcon = document.getElementById('payment-icon');
            const paymentModal = document.getElementById('payment-modal');
            const paymentOverlay = document.getElementById('payment-overlay');
            const paymentClose = document.getElementById('payment-close');
            const paymentBadge = document.querySelector('.payment-badge');
            
            // Open payment modal
            paymentIcon.addEventListener('click', function() {
                paymentModal.classList.add('active');
                paymentOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent scrolling when payment modal is open
            });
            
            // Close payment modal
            function closePayment() {
                paymentModal.classList.remove('active');
                paymentOverlay.classList.remove('active');
                document.body.style.overflow = ''; // Enable scrolling again
            }
            
            paymentClose.addEventListener('click', closePayment);
            paymentOverlay.addEventListener('click', closePayment);
            
            // Close payment when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && paymentModal.classList.contains('active')) {
                    closePayment();
                }
            });
            
            // Profile dropdown functionality
            const editProfileBtn = document.querySelector('.dropdown-btn:not(.logout)');
            const logoutBtn = document.querySelector('.dropdown-btn.logout');
            
            editProfileBtn.addEventListener('click', function() {
                // In a real application, this would redirect to the edit profile page
                // window.location.href = '/edit-profile';
                
                // Show alert for demo purposes
                alert('Menuju ke halaman edit profil...');
            });
            
            logoutBtn.addEventListener('click', function() {
                // In a real application, this would log the user out
                // Show confirmation dialog
                if (confirm('Apakah Anda yakin ingin keluar dari akun?')) {
                    alert('Anda telah keluar dari akun.');
                }
            });
            
            // About button functionality
            const aboutBtn = document.getElementById('about-btn');
            
            aboutBtn.addEventListener('click', function() {
                // In a real application, this would redirect to the about page
                // window.location.href = '/about';
                
                // Show alert for demo purposes
                alert('Menuju ke halaman tentang kami selengkapnya...');
            });
            
            // Add to cart functionality
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            const notificationBadge = document.querySelector('.notification-badge');
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update cart count
                    let currentCount = parseInt(notificationBadge.textContent);
                    notificationBadge.textContent = currentCount + 1;
                    
                    // Show a visual feedback
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    button.style.backgroundColor = '#4caf50';
                    button.style.color = 'white';
                    
                    // Reset button after 1 second
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-shopping-cart"></i>';
                        button.style.backgroundColor = 'transparent';
                        button.style.color = '#00bcd4';
                    }, 1000);
                });
            });
            
            // Quantity buttons in cart
            const quantityBtns = document.querySelectorAll('.quantity-btn');
            
            quantityBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const quantityValue = this.parentElement.querySelector('.quantity-value');
                    let currentValue = parseInt(quantityValue.textContent);
                    
                    if (this.querySelector('.fa-minus')) {
                        if (currentValue > 1) {
                            quantityValue.textContent = currentValue - 1;
                        }
                    } else if (this.querySelector('.fa-plus')) {
                        quantityValue.textContent = currentValue + 1;
                    }
                    
                    // Update cart total (simplified for demo)
                    updateCartTotal();
                });
            });
            
            // Update cart total
            function updateCartTotal() {
                // This is a simplified version for demo purposes
                // In a real application, you would calculate based on actual prices and quantities
                const cartTotal = document.getElementById('cart-total');
                cartTotal.textContent = 'Rp 3.646.000'; // Static value for demo
            }
            
            // Payment buttons functionality
            const payButtons = document.querySelectorAll('.btn-pay');
            const cancelButtons = document.querySelectorAll('.btn-cancel');
            const paymentCheckoutBtn = document.querySelector('.payment-checkout');
            
            payButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // In a real application, this would redirect to the payment page
                    // window.location.href = '/payment';
                    
                    // Show alert for demo purposes
                    alert('Menuju ke halaman pembayaran...');
                });
            });
            
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // In a real application, this would cancel the order
                    // Show confirmation dialog
                    if (confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')) {
                        // Remove the payment item
                        const paymentItem = this.closest('.payment-item');
                        paymentItem.style.opacity = '0';
                        paymentItem.style.transform = 'translateX(20px)';
                        
                        setTimeout(() => {
                            paymentItem.remove();
                            
                            // Update payment badge
                            let currentCount = parseInt(paymentBadge.textContent);
                            if (currentCount > 0) {
                                paymentBadge.textContent = currentCount - 1;
                                
                                // If no more unpaid items, show empty message
                                if (currentCount - 1 === 0) {
                                    const paymentItems = document.getElementById('payment-items');
                                    paymentItems.innerHTML = `
                                        <div class="payment-empty">
                                            <i class="fas fa-credit-card"></i>
                                            <p>Tidak ada pesanan yang belum dibayar</p>
                                        </div>
                                    `;
                                    
                                    // Hide payment footer
                                    document.querySelector('.payment-footer').style.display = 'none';
                                }
                            }
                        }, 300);
                    }
                });
            });
            
            paymentCheckoutBtn.addEventListener('click', function() {
                // In a real application, this would redirect to the payment page for all items
                // window.location.href = '/payment-all';
                
                // Show alert for demo purposes
                alert('Menuju ke halaman pembayaran untuk semua pesanan...');
            });
            
            // Animasi untuk kategori
            const categoryItems = document.querySelectorAll('.category-item');
            categoryItems.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('animate');
                }, index * 100);
            });
            
            // Animasi untuk section header produk
            const sectionHeader = document.querySelector('.section-header');
            
            // Animasi untuk product cards
            const productCards = document.querySelectorAll('.product-card');
            
            // Animasi untuk about us section
            const aboutContent = document.querySelector('.about-content');
            
            // Animasi untuk footer columns
            const footerColumns = document.querySelectorAll('.footer-column');
            
            // Intersection Observer untuk animasi saat scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.target === sectionHeader) {
                            entry.target.classList.add('animate');
                        } else if (entry.target === aboutContent) {
                            entry.target.classList.add('animate');
                        } else if (entry.target.classList.contains('product-card')) {
                            const index = Array.from(productCards).indexOf(entry.target);
                            setTimeout(() => {
                                entry.target.classList.add('animate');
                            }, index * 100);
                        } else if (entry.target.classList.contains('footer-column')) {
                            entry.target.classList.add('animate');
                        }
                    }
                });
            }, observerOptions);
            
            // Mengamati elemen-elemen yang akan dianimasikan
            observer.observe(sectionHeader);
            productCards.forEach(card => observer.observe(card));
            observer.observe(aboutContent);
            footerColumns.forEach(column => observer.observe(column));
            
            // Poster Slider Functionality
            const slides = document.querySelectorAll('.slide');
            const indicators = document.querySelectorAll('.indicator');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            let currentSlide = 0;
            let slideInterval;
            
            // Function to show a specific slide
            function showSlide(index) {
                // Hide all slides
                slides.forEach(slide => {
                    slide.classList.remove('active');
                });
                
                // Remove active class from all indicators
                indicators.forEach(indicator => {
                    indicator.classList.remove('active');
                });
                
                // Show the selected slide
                slides[index].classList.add('active');
                indicators[index].classList.add('active');
                
                // Update current slide index
                currentSlide = index;
            }
            
            // Function to go to the next slide
            function nextSlide() {
                let index = currentSlide + 1;
                if (index >= slides.length) {
                    index = 0;
                }
                showSlide(index);
            }
            
            // Function to go to the previous slide
            function prevSlide() {
                let index = currentSlide - 1;
                if (index < 0) {
                    index = slides.length - 1;
                }
                showSlide(index);
            }
            
            // Function to start the automatic slide show
            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
            }
            
            // Function to stop the automatic slide show
            function stopSlideShow() {
                clearInterval(slideInterval);
            }
            
            // Event listeners for navigation buttons
            nextBtn.addEventListener('click', () => {
                nextSlide();
                stopSlideShow();
                startSlideShow(); // Restart the slideshow after manual navigation
            });
            
            prevBtn.addEventListener('click', () => {
                prevSlide();
                stopSlideShow();
                startSlideShow(); // Restart the slideshow after manual navigation
            });
            
            // Event listeners for indicators
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    showSlide(index);
                    stopSlideShow();
                    startSlideShow(); // Restart the slideshow after manual navigation
                });
            });
            
            // Pause the slideshow when hovering over the slider
            const sliderContainer = document.querySelector('.slider-container');
            sliderContainer.addEventListener('mouseenter', stopSlideShow);
            sliderContainer.addEventListener('mouseleave', startSlideShow);
            
            // Start the automatic slide show
            startSlideShow();
        });