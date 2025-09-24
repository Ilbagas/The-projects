<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TokoKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashAdmin.css') }}">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-store"></i>
                    <span>TokoKu Admin</span>
                </div>
            </div>
            <div class="sidebar-menu">
                <a href="#" class="menu-item active" data-section="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="menu-item" data-section="products">
                    <i class="fas fa-box"></i>
                    <span>Manajemen Produk</span>
                </a>
                <a href="#" class="menu-item" data-section="posters">
                    <i class="fas fa-images"></i>
                    <span>Manajemen Poster</span>
                </a>
                <a href="#" class="menu-item" data-section="orders">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pesanan</span>
                </a>
                <a href="#" class="menu-item" data-section="offline-sales">
                    <i class="fas fa-cash-register"></i>
                    <span>Penjualan Offline</span>
                </a>
                <a href="#" class="menu-item" data-section="users">
                    <i class="fas fa-users"></i>
                    <span>Pengguna</span>
                </a>
                <a href="#" class="menu-item" data-section="settings">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <a href="index.html" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-title" id="page-title">Dashboard</div>
                <div class="header-user">
                    <div class="user-avatar">A</div>
                    <div class="user-info">
                        <div class="user-name">Admin</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <!-- Dashboard Section -->
                <div class="dashboard-section active" id="dashboard">
                    <!-- Stats Cards -->
                    <div class="stats-container">
                        <div class="stat-card">
                            <div class="stat-icon primary">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-value">128</div>
                                <div class="stat-label">Total Produk</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon success">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-value">342</div>
                                <div class="stat-label">Total Pesanan</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon warning">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-value">1,245</div>
                                <div class="stat-label">Total Pengguna</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon danger">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-info">
                                <div class="stat-value">Rp 45.2M</div>
                                <div class="stat-label">Total Pendapatan</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sales History -->
                    <div class="sales-history-container">
                        <div class="sales-history-header">
                            <div class="sales-history-title">History Penjualan</div>
                            <div class="filter-controls">
                                <button class="filter-control active" data-period="today">Hari Ini</button>
                                <button class="filter-control" data-period="week">Minggu Ini</button>
                                <button class="filter-control" data-period="month">Bulan Ini</button>
                                <button class="filter-control" data-period="all">Semua</button>
                            </div>
                        </div>
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Produk</th>
                                        <th>Model</th>
                                        <th>Warna</th>
                                        <th>Ukuran</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Bukti Transfer</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="sales-history-body">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                            
                            <!-- Pagination -->
                            <div class="pagination-container">
                                <div class="pagination-info" id="pagination-info">
                                    Menampilkan 1-10 dari 25 data
                                </div>
                                <div class="pagination" id="pagination">
                                    <!-- Pagination buttons akan diisi oleh JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Products Section -->
                <div class="dashboard-section" id="products">
                    <!-- Add Product Form -->
                    <div class="form-container">
                        <div class="form-title">Tambah Produk Baru</div>
                        <form id="add-product-form">
                            <div class="form-row">
                                <div class="form-col">
                                    <div class="form-group">
                                        <label class="form-label" for="product-name">Nama Produk</label>
                                        <input type="text" class="form-input" id="product-name" placeholder="Masukkan nama produk" required>
                                    </div>
                                </div>
                                <div class="form-col">
                                    <div class="form-group">
                                        <label class="form-label" for="product-category">Kategori</label>
                                        <select class="form-select" id="product-category" required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="elektronik">Elektronik</option>
                                            <option value="fashion">Fashion</option>
                                            <option value="rumah-dekorasi">Rumah & Dekorasi</option>
                                            <option value="olahraga-outdoor">Olahraga & Outdoor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-col">
                                    <div class="form-group">
                                        <label class="form-label" for="product-price">Harga (Rp)</label>
                                        <input type="number" class="form-input" id="product-price" placeholder="Masukkan harga produk" required>
                                    </div>
                                </div>
                                <div class="form-col">
                                    <div class="form-group">
                                        <label class="form-label" for="product-stock">Stok</label>
                                        <input type="number" class="form-input" id="product-stock" placeholder="Masukkan jumlah stok" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="product-description">Deskripsi</label>
                                <textarea class="form-textarea" id="product-description" placeholder="Masukkan deskripsi produk"></textarea>
                            </div>
                            
                            <!-- Product Variations -->
                            <div class="form-group">
                                <div class="variation-container">
                                    <div class="variation-tabs">
                                        <div class="variation-tab active" data-variation="colors">Warna</div>
                                        <div class="variation-tab" data-variation="models">Model</div>
                                        <div class="variation-tab" data-variation="sizes">Ukuran</div>
                                    </div>
                                    
                                    <!-- Colors Tab -->
                                    <div class="variation-content active" id="colors-content">
                                        <div class="variation-header">
                                            <div class="variation-title">Warna Produk</div>
                                            <div class="variation-count" id="colors-count">0/10</div>
                                            <button type="button" class="btn btn-primary btn-sm" id="add-color-btn">
                                                <i class="fas fa-plus"></i> Tambah Warna
                                            </button>
                                        </div>
                                        <div class="variation-list" id="colors-list">
                                            <div class="no-variation">Belum ada warna produk</div>
                                        </div>
                                        
                                        <div class="variation-form" id="color-form">
                                            <div class="color-picker-container">
                                                <label class="form-label">Pilih Warna</label>
                                                <div class="color-picker" id="color-picker">
                                                    <input type="color" class="color-input" id="color-input">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label" for="color-name">Nama Warna</label>
                                                <input type="text" class="form-input" id="color-name" placeholder="Masukkan nama warna">
                                            </div>
                                            <div class="variation-form-actions">
                                                <button type="button" class="btn btn-sm" id="cancel-color-btn">Batal</button>
                                                <button type="button" class="btn btn-primary btn-sm" id="save-color-btn">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Models Tab -->
                                    <div class="variation-content" id="models-content">
                                        <div class="variation-header">
                                            <div class="variation-title">Model Produk</div>
                                            <div class="variation-count" id="models-count">0/10</div>
                                            <button type="button" class="btn btn-primary btn-sm" id="add-model-btn">
                                                <i class="fas fa-plus"></i> Tambah Model
                                            </button>
                                        </div>
                                        <div class="variation-list" id="models-list">
                                            <div class="no-variation">Belum ada model produk</div>
                                        </div>
                                        
                                        <div class="variation-form" id="model-form">
                                            <div class="form-group">
                                                <label class="form-label" for="model-name">Nama Model</label>
                                                <input type="text" class="form-input" id="model-name" placeholder="Masukkan nama model">
                                            </div>
                                            <div class="variation-form-actions">
                                                <button type="button" class="btn btn-sm" id="cancel-model-btn">Batal</button>
                                                <button type="button" class="btn btn-primary btn-sm" id="save-model-btn">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Sizes Tab -->
                                    <div class="variation-content" id="sizes-content">
                                        <div class="variation-header">
                                            <div class="variation-title">Ukuran Produk</div>
                                            <div class="variation-count" id="sizes-count">0/10</div>
                                            <button type="button" class="btn btn-primary btn-sm" id="add-size-btn">
                                                <i class="fas fa-plus"></i> Tambah Ukuran
                                            </button>
                                        </div>
                                        <div class="variation-list" id="sizes-list">
                                            <div class="no-variation">Belum ada ukuran produk</div>
                                        </div>
                                        
                                        <div class="variation-form" id="size-form">
                                            <div class="form-group">
                                                <label class="form-label" for="size-name">Nama Ukuran</label>
                                                <input type="text" class="form-input" id="size-name" placeholder="Masukkan nama ukuran">
                                            </div>
                                            <div class="variation-form-actions">
                                                <button type="button" class="btn btn-sm" id="cancel-size-btn">Batal</button>
                                                <button type="button" class="btn btn-primary btn-sm" id="save-size-btn">Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Foto Produk (Maksimal 8)</label>
                                <div class="image-upload-container">
                                    <div class="image-upload-grid" id="product-images">
                                        <div class="image-upload-item">
                                            <input type="file" class="product-image-input" accept="image/*">
                                            <div class="image-upload-placeholder">
                                                <i class="fas fa-plus"></i>
                                                <div>Tambah Foto</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Produk
                            </button>
                        </form>
                    </div>
                    
                    <!-- Products Table -->
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Daftar Produk</div>
                            <button class="btn btn-primary btn-sm" id="refresh-products">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Foto</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Variasi</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="products-table-body">
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>Smartwatch Premium</td>
                                    <td>Elektronik</td>
                                    <td>
                                        <div class="variation-preview">
                                            <div class="variation-colors">
                                                <span class="color-dot" style="background-color: #000000; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px;"></span>
                                                <span class="color-dot" style="background-color: #ffffff; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px; border: 1px solid #e0e0e0;"></span>
                                                <span class="color-dot" style="background-color: #ff0000; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 1.299.000</td>
                                    <td>45</td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>Headphone Wireless</td>
                                    <td>Elektronik</td>
                                    <td>
                                        <div class="variation-preview">
                                            <div class="variation-colors">
                                                <span class="color-dot" style="background-color: #000000; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px;"></span>
                                                <span class="color-dot" style="background-color: #0000ff; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 899.000</td>
                                    <td>32</td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>Sepatu Sneakers</td>
                                    <td>Fashion</td>
                                    <td>
                                        <div class="variation-preview">
                                            <div class="variation-colors">
                                                <span class="color-dot" style="background-color: #ffffff; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px; border: 1px solid #e0e0e0;"></span>
                                                <span class="color-dot" style="background-color: #000000; width: 16px; height: 16px; border-radius: 50%; display: inline-block; margin-right: 4px;"></span>
                                                <span class="color-dot" style="background-color: #ff0000; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                                <span class="color-dot" style="background-color: #0000ff; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                                <span class="color-dot" style="background-color: #00ff00; width: 16px; height: 16px; border-radius: 50%; display: inline-block;"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp 549.000</td>
                                    <td>28</td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Posters Section -->
                <div class="dashboard-section" id="posters">
                    <!-- Add Poster Form -->
                    <div class="form-container">
                        <div class="form-title">Tambah Poster Baru</div>
                        <form id="add-poster-form">
                            <div class="form-group">
                                <label class="form-label" for="poster-title">Judul Poster</label>
                                <input type="text" class="form-input" id="poster-title" placeholder="Masukkan judul poster" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="poster-link">Link (Opsional)</label>
                                <input type="text" class="form-input" id="poster-link" placeholder="Masukkan link untuk poster">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Gambar Poster</label>
                                <div class="image-upload-container">
                                    <div class="image-upload-item" id="poster-upload">
                                        <input type="file" id="poster-image" accept="image/*">
                                        <div class="image-upload-placeholder">
                                            <i class="fas fa-plus"></i>
                                            <div>Upload Poster</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Poster
                            </button>
                        </form>
                    </div>
                    
                    <!-- Posters Table -->
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Daftar Poster</div>
                            <button class="btn btn-primary btn-sm" id="refresh-posters">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Poster</th>
                                    <th>Judul</th>
                                    <th>Link</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="posters-table-body">
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Poster" style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>Promo Akhir Tahun</td>
                                    <td>/promo-akhir-tahun</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Poster" style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px;">
                                    </td>
                                    <td>Produk Baru</td>
                                    <td>/produk-baru</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Orders Section -->
                <div class="dashboard-section" id="orders">
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Daftar Pesanan</div>
                            <button class="btn btn-primary btn-sm" id="refresh-orders">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th>Produk</th>
                                    <th>Model</th>
                                    <th>Warna</th>
                                    <th>Ukuran</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th>Bukti Transfer</th>
                                    <th>Status Pembayaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="orders-table-body">
                                <tr>
                                    <td>#12345</td>
                                    <td>John Doe</td>
                                    <td>2023-05-15</td>
                                    <td>Smartwatch Premium</td>
                                    <td>Premium</td>
                                    <td><span class="color-preview" style="background-color: #000000;"></span></td>
                                    <td><span class="size-preview">42mm</span></td>
                                    <td>1</td>
                                    <td>Rp 1.299.000</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1574169208507-84376144848b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Payment Proof" class="payment-proof">
                                    </td>
                                    <td>
                                        <select class="status-select payment-status">
                                            <option value="pending">Pending</option>
                                            <option value="approved" selected>Disetujui</option>
                                            <option value="rejected">Ditolak</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="status-select order-status">
                                            <option value="processed" selected>Diproses</option>
                                            <option value="shipped">Dikirim</option>
                                            <option value="completed">Selesai</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#12346</td>
                                    <td>Jane Smith</td>
                                    <td>2023-05-14</td>
                                    <td>Headphone Wireless</td>
                                    <td>Pro</td>
                                    <td><span class="color-preview" style="background-color: #0000ff;"></span></td>
                                    <td><span class="size-preview">-</span></td>
                                    <td>1</td>
                                    <td>Rp 899.000</td>
                                    <td>
                                        <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=100&q=80" alt="Payment Proof" class="payment-proof">
                                    </td>
                                    <td>
                                        <select class="status-select payment-status">
                                            <option value="pending">Pending</option>
                                            <option value="approved" selected>Disetujui</option>
                                            <option value="rejected">Ditolak</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="status-select order-status">
                                            <option value="processed">Diproses</option>
                                            <option value="shipped" selected>Dikirim</option>
                                            <option value="completed">Selesai</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#12347</td>
                                    <td>Robert Johnson</td>
                                    <td>2023-05-13</td>
                                    <td>Sepatu Sneakers</td>
                                    <td>Sport</td>
                                    <td><span class="color-preview" style="background-color: #ffffff; border: 1px solid #e0e0e0;"></span></td>
                                    <td><span class="size-preview">42</span></td>
                                    <td>1</td>
                                    <td>Rp 549.000</td>
                                    <td>
                                        <span class="no-proof">Belum ada</span>
                                    </td>
                                    <td>
                                        <select class="status-select payment-status">
                                            <option value="pending" selected>Pending</option>
                                            <option value="approved">Disetujui</option>
                                            <option value="rejected">Ditolak</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="status-select order-status">
                                            <option value="processed" selected>Diproses</option>
                                            <option value="shipped">Dikirim</option>
                                            <option value="completed">Selesai</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Offline Sales Section -->
                <div class="dashboard-section" id="offline-sales">
                    <div class="offline-sales-container">
                        <div class="offline-sales-header">
                            <div class="offline-sales-title">Penjualan Offline</div>
                        </div>
                        
                        <!-- Product Search and Filter -->
                        <div class="product-selector">
                            <div class="product-search">
                                <label class="form-label">Cari Produk</label>
                                <input type="text" class="form-input" id="product-search" placeholder="Masukkan nama produk">
                            </div>
                            <div class="category-filter">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" id="category-filter">
                                    <option value="">Semua Kategori</option>
                                    <option value="elektronik">Elektronik</option>
                                    <option value="fashion">Fashion</option>
                                    <option value="rumah-dekorasi">Rumah & Dekorasi</option>
                                    <option value="olahraga-outdoor">Olahraga & Outdoor</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Product List -->
                        <div class="product-list" id="product-list">
                            <!-- Products will be populated by JavaScript -->
                        </div>
                        
                        <!-- Selected Product -->
                        <div class="selected-product" id="selected-product" style="display: none;">
                            <div class="selected-product-header">
                                <div class="selected-product-title">Produk Dipilih</div>
                                <div class="selected-product-change" id="change-product">Ubah Produk</div>
                            </div>
                            <div class="selected-product-details">
                                <img src="" alt="Product" class="selected-product-image" id="selected-product-image">
                                <div class="selected-product-info">
                                    <div class="selected-product-name" id="selected-product-name"></div>
                                    <div class="selected-product-category" id="selected-product-category"></div>
                                    <div class="selected-product-price" id="selected-product-price"></div>
                                    
                                    <!-- Variation Options -->
                                    <div class="variation-options">
                                        <div class="variation-option">
                                            <label class="form-label">Model</label>
                                            <select class="form-select" id="selected-model">
                                                <!-- Options will be populated by JavaScript -->
                                            </select>
                                        </div>
                                        <div class="variation-option">
                                            <label class="form-label">Warna</label>
                                            <select class="form-select" id="selected-color">
                                                <!-- Options will be populated by JavaScript -->
                                            </select>
                                        </div>
                                        <div class="variation-option">
                                            <label class="form-label">Ukuran</label>
                                            <select class="form-select" id="selected-size">
                                                <!-- Options will be populated by JavaScript -->
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Quantity and Total Price -->
                                    <div class="quantity-price-container">
                                        <div class="quantity-input">
                                            <label class="form-label">Jumlah</label>
                                            <input type="number" class="form-input" id="selected-quantity" value="1" min="1">
                                        </div>
                                        <div class="total-price">
                                            <label class="form-label">Total Harga</label>
                                            <div id="total-price">Rp 0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Offline Sales Actions -->
                        <div class="offline-sales-actions">
                            <button type="button" class="btn btn-success" id="complete-sale">
                                <i class="fas fa-check"></i> Selesaikan Penjualan
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Users Section -->
                <div class="dashboard-section" id="users">
                    <div class="table-container">
                        <div class="table-header">
                            <div class="table-title">Daftar Pengguna</div>
                            <button class="btn btn-primary btn-sm" id="refresh-users">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>John Doe</td>
                                    <td>john@example.com</td>
                                    <td>2023-01-15</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Jane Smith</td>
                                    <td>jane@example.com</td>
                                    <td>2023-02-20</td>
                                    <td><span class="badge badge-success">Aktif</span></td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Settings Section -->
                <div class="dashboard-section" id="settings">
                    <div class="form-container">
                        <div class="form-title">Pengaturan Toko</div>
                        <form id="settings-form">
                            <div class="form-group">
                                <label class="form-label" for="store-name">Nama Toko</label>
                                <input type="text" class="form-input" id="store-name" value="TokoKu" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="store-email">Email Toko</label>
                                <input type="email" class="form-input" id="store-email" value="info@tokoku.com" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="store-phone">Nomor Telepon</label>
                                <input type="text" class="form-input" id="store-phone" value="08123456789" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="store-address">Alamat</label>
                                <textarea class="form-textarea" id="store-address" required>Jl. Contoh No. 123, Jakarta</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Pengaturan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal for Payment Proof -->
    <div class="modal-overlay" id="payment-proof-modal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Bukti Transfer</div>
                <button class="modal-close" id="close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <img src="" alt="Payment Proof" class="modal-image" id="modal-image">
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="download-proof">
                    <i class="fas fa-download"></i> Download
                </button>
                <button class="btn btn-danger" id="close-modal-btn">
                    Tutup
                </button>
            </div>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toast-message">Operasi berhasil</span>
    </div>
    
    <script src="{{ asset('js/dashAdmin.js') }}"></script>
</body>
</html>