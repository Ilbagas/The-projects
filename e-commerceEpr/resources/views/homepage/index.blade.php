<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoKu - Belanja Online Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/homePage.css') }}">
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="#" class="logo">
                    <i class="fas fa-store"></i> TokoKu
                </a>
                
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Cari produk, merek, atau kategori">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="nav-icons">
                    <div class="nav-icon" id="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    <div class="nav-icon" id="payment-icon">
                        <i class="fas fa-credit-card"></i>
                        <span class="payment-badge">2</span>
                    </div>
                    <div class="nav-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </div>
                    <div class="profile-dropdown">
                        <button class="profile-btn">
                            <i class="fas fa-user-circle"></i>
                            <span>Profil Saya</span>
                        </button>
                        <div class="dropdown-menu">
                            <div class="dropdown-header">
                                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Profile" class="dropdown-avatar">
                                <div class="dropdown-user-info">
                                    <h3>John Doe</h3>
                                    <p>john.doe@example.com</p>
                                </div>
                            </div>
                            <div class="dropdown-body">
                                <div class="user-detail">
                                    <span class="detail-label">No. Telepon</span>
                                    <span class="detail-value">08123456789</span>
                                </div>
                                <div class="user-detail">
                                    <span class="detail-label">Alamat</span>
                                    <span class="detail-value">Jl. Contoh No. 123, Jakarta Selatan</span>
                                </div>
                            </div>
                            <div class="dropdown-footer">
                                <button class="dropdown-btn">
                                    <i class="fas fa-edit"></i> Edit Profil
                                </button>
                                <button class="dropdown-btn logout">
                                    <i class="fas fa-sign-out-alt"></i> Keluar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Poster Slider -->
    <section class="poster-slider">
        <div class="slider-container">
            <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
                <div class="slide-content">
                    <div class="slide-text">
                        <h3 class="slide-title">Promo Elektronik Terbaru</h3>
                        <p class="slide-description">Dapatkan diskon hingga 50% untuk semua produk elektronik pilihan</p>
                    </div>
                    <a href="#" class="btn-primary">Belanja Sekarang</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
                <div class="slide-content">
                    <div class="slide-text">
                        <h3 class="slide-title">Fashion Week Special</h3>
                        <p class="slide-description">Koleksi terbaru dengan diskon hingga 40% untuk item fashion pilihan</p>
                    </div>
                    <a href="#" class="btn-primary">Belanja Sekarang</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1544787219-7f47ccb76574?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
                <div class="slide-content">
                    <div class="slide-text">
                        <h3 class="slide-title">Home & Living Sale</h3>
                        <p class="slide-description">Percantik rumah Anda dengan produk dekorasi berkualitas harga terjangkau</p>
                    </div>
                    <a href="#" class="btn-primary">Belanja Sekarang</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
                <div class="slide-content">
                    <div class="slide-text">
                        <h3 class="slide-title">Sports & Outdoor</h3>
                        <p class="slide-description">Perlengkapan olahraga dan outdoor dengan kualitas terbaik</p>
                    </div>
                    <a href="#" class="btn-primary">Belanja Sekarang</a>
                </div>
            </div>
            
            <div class="slider-nav">
                <button class="slider-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
                <button class="slider-btn next-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
            
            <div class="slider-indicators">
                <div class="indicator active" data-slide="0"></div>
                <div class="indicator" data-slide="1"></div>
                <div class="indicator" data-slide="2"></div>
                <div class="indicator" data-slide="3"></div>
            </div>
        </div>
    </section>
    
    <!-- Cart Modal -->
    <div class="cart-overlay" id="cart-overlay"></div>
    <div class="cart-modal" id="cart-modal">
        <div class="cart-header">
            <h3 class="cart-title">Keranjang Belanja</h3>
            <button class="cart-close" id="cart-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="cart-items" id="cart-items">
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Smartwatch" class="cart-item-image">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">Smartwatch Premium dengan Fitur Kesehatan Lengkap</h4>
                    <div class="cart-item-price">Rp 1.299.000</div>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="quantity-value">1</span>
                        <button class="quantity-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Headphone" class="cart-item-image">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">Headphone Wireless Noise Cancelling</h4>
                    <div class="cart-item-price">Rp 899.000</div>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="quantity-value">2</span>
                        <button class="quantity-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sepatu" class="cart-item-image">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">Sepatu Sneakers Casual Premium</h4>
                    <div class="cart-item-price">Rp 549.000</div>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="quantity-value">1</span>
                        <button class="quantity-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cart-total">Rp 3.646.000</span>
            </div>
            <button class="cart-checkout">Checkout</button>
        </div>
    </div>
    
    <!-- Payment Modal (Belum Bayar) -->
    <div class="payment-overlay" id="payment-overlay"></div>
    <div class="payment-modal" id="payment-modal">
        <div class="payment-header">
            <h3 class="payment-title">Pesanan Belum Dibayar</h3>
            <button class="payment-close" id="payment-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="payment-items" id="payment-items">
            <div class="payment-item">
                <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Laptop" class="payment-item-image">
                <div class="payment-item-details">
                    <h4 class="payment-item-name">Laptop Gaming 15" dengan RTX 3060</h4>
                    <div class="payment-item-price">Rp 15.999.000</div>
                    <span class="payment-item-status">Menunggu Pembayaran</span>
                    <div class="payment-item-date">Pesanan: #TRX-20231115-001 | Tanggal: 15 Nov 2023</div>
                    <div class="payment-item-actions">
                        <button class="btn-pay">Bayar Sekarang</button>
                        <button class="btn-cancel">Batalkan</button>
                    </div>
                </div>
            </div>
            
            <div class="payment-item">
                <img src="https://images.unsplash.com/photo-1539683250351-1e5e820955d6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Kamera" class="payment-item-image">
                <div class="payment-item-details">
                    <h4 class="payment-item-name">Kamera DSLR Professional Kit</h4>
                    <div class="payment-item-price">Rp 8.799.000</div>
                    <span class="payment-item-status">Menunggu Pembayaran</span>
                    <div class="payment-item-date">Pesanan: #TRX-20231114-023 | Tanggal: 14 Nov 2023</div>
                    <div class="payment-item-actions">
                        <button class="btn-pay">Bayar Sekarang</button>
                        <button class="btn-cancel">Batalkan</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="payment-footer">
            <div class="payment-total">
                <span>Total:</span>
                <span id="payment-total">Rp 24.798.000</span>
            </div>
            <button class="payment-checkout">Bayar Semua Pesanan</button>
        </div>
    </div>
    
    <!-- Categories Section -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Kategori Produk</h2>
            <div class="category-grid">
                <div class="category-item">
                    <div class="category-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="category-name">CyanMerch</div>
                </div>
                <div class="category-item">
                    <div class="category-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="category-name">CyanVendor</div>
                </div>
                <div class="category-item">
                    <div class="category-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="category-name">T-shirt</div>
                </div>
                <div class="category-item">
                    <div class="category-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="category-name">PDH Sistem Informasi</div>
                </div>
                <div class="category-item">
                    <div class="category-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <div class="category-name">PDH Telkom</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Products Section -->
    <section class="products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Flash Sale Hari Ini</h2>
                <a href="#" class="section-link">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="product-grid">
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Smartwatch" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Smartwatch Premium dengan Fitur Kesehatan Lengkap</h3>
                        <div class="product-price">Rp 1.299.000</div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Headphone" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Headphone Wireless Noise Cancelling</h3>
                        <div class="product-price">Rp 899.000</div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sepatu" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Sepatu Sneakers Casual Premium</h3>
                        <div class="product-price">Rp 549.000</div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1564078246271-1d859c065b4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tas" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Tas Ransel Laptop Anti Air</h3>
                        <div class="product-price">Rp 399.000</div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Kamera" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Kamera Digital Mirrorless 4K</h3>
                        <div class="product-price">Rp 5.999.000</div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart add-to-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Us Section -->
    <section class="about-us">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="about-title">Tentang Kami</h2>
                    <p class="about-description">
                        TokoKu adalah platform e-commerce terpercaya yang telah berdiri sejak 2020. Kami berkomitmen untuk menyediakan produk berkualitas dengan harga terjangkau bagi seluruh masyarakat Indonesia.
                    </p>
                    <p class="about-description">
                        Dengan tim yang berdedikasi dan pengalaman di bidang retail, kami terus berinovasi untuk memberikan pengalaman berbelanja yang aman, nyaman, dan menyenangkan.
                    </p>
                    <a href="#" class="about-btn" id="about-btn">Selengkapnya</a>
                </div>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80" alt="Tim TokoKu" class="about-image">
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Tentang TokoKu</h3>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Bantuan</h3>
                    <ul class="footer-links">
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Cara Pemesanan</a></li>
                        <li><a href="#">Pengiriman</a></li>
                        <li><a href="#">Pengembalian</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Kontak</h3>
                    <ul class="footer-links">
                        <li><a href="#">Hubungi Kami</a></li>
                        <li><a href="#">Lokasi Toko</a></li>
                        <li><a href="#">Status Pesanan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Ikuti Kami</h3>
                    <ul class="footer-links">
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">YouTube</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 TokoKu. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/homepage.js') }}"></script>
</body>
</html>