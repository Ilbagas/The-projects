<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - TokoKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="index.html" class="logo">
                    <i class="fas fa-store"></i> TokoKu
                </a>
                
                <div class="search-container">
                    <input type="text" class="search-input" placeholder="Cari produk, merek, atau kategori">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <div class="nav-icons">
                    <div class="nav-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    <div class="nav-icon">
                        <i class="fas fa-credit-card"></i>
                        <span class="payment-badge">2</span>
                    </div>
                    <div class="nav-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </div>
                    <button class="profile-btn">
                        <i class="fas fa-user-circle"></i>
                        <span>Profil Saya</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <div class="breadcrumb-nav">
                <a href="index.html" class="breadcrumb-item">Beranda</a>
                <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
                <span class="breadcrumb-active">Semua Produk</span>
            </div>
        </div>
    </div>
    
    <!-- Product Page Content -->
    <div class="container">
        <div class="product-page">
            <div class="content-header">
                <h1 class="content-title">Semua Produk</h1>
                <div class="sort-container">
                    <div class="view-options">
                        <button class="view-btn active">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                    <span class="sort-label">Urutkan:</span>
                    <select class="sort-select">
                        <option>Cyanmerch 1</option>
                        <option>Cyanmerch 2</option>
                        <option>Baju SI</option>
                        <option>Seragam Telkom</option>
                        <option>PDH SI</option>
                    </select>
                </div>
            </div>
            
            <!-- Product Grid -->
            <div class="product-grid">
                <!-- Product 1 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Smartwatch" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Smartwatch Premium dengan Fitur Kesehatan Lengkap</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 1.299.000
                            <span class="product-original-price">Rp 1.599.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge">-20%</span>
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Headphone" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Headphone Wireless Noise Cancelling</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <span class="rating-text">(5.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 899.000
                            <span class="product-original-price">Rp 1.199.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 - Fashion -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sepatu" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Fashion</div>
                        <h3 class="product-name">Sepatu Sneakers Casual Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 549.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 4 - Rumah & Dekorasi -->
                <div class="product-card">
                    <span class="product-badge">-25%</span>
                    <img src="https://images.unsplash.com/photo-1492707892479-7bc8d5a91ee3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Lampu" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Rumah & Dekorasi</div>
                        <h3 class="product-name">Lampu Hias LED Modern</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 299.000
                            <span class="product-original-price">Rp 399.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 5 - Olahraga & Outdoor -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sepeda" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Olahraga & Outdoor</div>
                        <h3 class="product-name">Sepeda Gunung Full Suspension</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 4.999.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 6 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1593642632823-8f785ba67e45?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Smartphone" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Smartphone Flagship dengan Kamera Canggih</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 8.999.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 7 - Fashion -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1564078246271-1d859c065b4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tas" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Fashion</div>
                        <h3 class="product-name">Tas Ransel Laptop Anti Air</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 399.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 8 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge">-15%</span>
                    <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Kamera" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Kamera Digital Mirrorless 4K</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.7)</span>
                        </div>
                        <div class="product-price">
                            Rp 5.999.000
                            <span class="product-original-price">Rp 6.999.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 9 - Rumah & Dekorasi -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tanaman" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Rumah & Dekorasi</div>
                        <h3 class="product-name">Tanaman Hias Artificial Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 199.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 10 - Fashion -->
                <div class="product-card">
                    <span class="product-badge">-20%</span>
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Jam Tangan" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Fashion</div>
                        <h3 class="product-name">Jam Tangan Analog Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 1.599.000
                            <span class="product-original-price">Rp 1.999.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 11 - Olahraga & Outdoor -->
                <div class="product-card">
                    <span class="product-badge">-20%</span>
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tas Ransel" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Olahraga & Outdoor</div>
                        <h3 class="product-name">Tas Ransel Hiking 50L</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 799.000
                            <span class="product-original-price">Rp 999.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 12 - Elektronik -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1564417634887-4c17f2a7cd7c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Laptop" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Laptop Gaming dengan Performa Tinggi</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 15.999.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 13 - Fashion -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Kacamata" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Fashion</div>
                        <h3 class="product-name">Kacamata Sunglasses Polarized</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 799.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 14 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tablet" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Tablet Pro dengan Layar 12.9 Inci</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 12.999.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 15 - Rumah & Dekorasi -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Karpet" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Rumah & Dekorasi</div>
                        <h3 class="product-name">Karpet Bulu Premium Ukuran Besar</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 1.299.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 16 - Fashion -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1523381294911-8d3cead13437?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Jaket" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Fashion</div>
                        <h3 class="product-name">Jaket Kulit Asli Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 2.499.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 17 - Olahraga & Outdoor -->
                <div class="product-card">
                    <span class="product-badge new">Baru</span>
                    <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Sleeping Bag" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Olahraga & Outdoor</div>
                        <h3 class="product-name">Sleeping Bag Waterproof</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 599.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 18 - Elektronik -->
                <div class="product-card">
                    <span class="product-badge">-10%</span>
                    <img src="https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Speaker" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Elektronik</div>
                        <h3 class="product-name">Speaker Bluetooth Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 899.000
                            <span class="product-original-price">Rp 999.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 19 - Rumah & Dekorasi -->
                <div class="product-card">
                    <span class="product-badge">-15%</span>
                    <img src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Gorden" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Rumah & Dekorasi</div>
                        <h3 class="product-name">Gorden Blackout Premium</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <span class="rating-text">(4.0)</span>
                        </div>
                        <div class="product-price">
                            Rp 499.000
                            <span class="product-original-price">Rp 589.000</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 20 - Olahraga & Outdoor -->
                <div class="product-card">
                    <img src="https://images.unsplash.com/photo-1542831371-29b0f74f9713?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Tenda" class="product-image">
                    <div class="product-info">
                        <div class="product-category">Olahraga & Outdoor</div>
                        <h3 class="product-name">Tenda Camping Kapasitas 4 Orang</h3>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-text">(4.5)</span>
                        </div>
                        <div class="product-price">
                            Rp 1.299.000
                        </div>
                        <div class="product-actions">
                            <button class="btn-secondary">Beli Sekarang</button>
                            <button class="btn-cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="pagination">
                <button class="page-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <span class="page-info">...</span>
                <button class="page-btn">5</button>
                <button class="page-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sort functionality
            const sortSelect = document.querySelector('.sort-select');
            
            sortSelect.addEventListener('change', function() {
                // In a real application, this would sort the products
                console.log('Sort by:', this.value);
            });
            
            // View options functionality
            const viewBtns = document.querySelectorAll('.view-btn');
            
            viewBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    viewBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // In a real application, this would change the view
                    console.log('View changed:', this.querySelector('i').className);
                });
            });
            
            // Pagination functionality
            const pageBtns = document.querySelectorAll('.page-btn:not(:disabled)');
            
            pageBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!this.classList.contains('active')) {
                        document.querySelector('.page-btn.active').classList.remove('active');
                        this.classList.add('active');
                        
                        // In a real application, this would load the corresponding page
                        console.log('Page changed:', this.textContent);
                    }
                });
            });
            
            // Add to cart functionality
            const addToCartButtons = document.querySelectorAll('.btn-cart');
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Show a visual feedback
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    this.style.backgroundColor = '#4caf50';
                    this.style.color = 'white';
                    
                    // Reset button after 1 second
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.backgroundColor = 'transparent';
                        this.style.color = '#00bcd4';
                    }, 1000);
                    
                    // In a real application, this would add the product to the cart
                    console.log('Product added to cart');
                });
            });
            
            // Buy now functionality
            const buyNowButtons = document.querySelectorAll('.btn-secondary');
            
            buyNowButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // In a real application, this would proceed to checkout
                    console.log('Buy now clicked');
                });
            });
        });
    </script>
</body>
</html>