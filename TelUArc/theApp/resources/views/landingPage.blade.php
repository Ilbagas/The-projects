<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>telUArc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/landingPage.css') }}">
</head>
<body class="bg-white">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-14">
                <h1 class="text-xl font-bold red-text">telUArc</h1>
                
                <nav class="hidden md:flex space-x-6">
                    <button onclick="showSection('gallery')" class="nav-link red-text font-medium">Beranda</button>
                    <button onclick="showSection('comments')" class="nav-link text-gray-600 hover:text-red-600">Komentar</button>
                    <button onclick="showSection('bookmarks')" class="nav-link text-gray-600 hover:text-red-600">
                        <i class="far fa-bookmark mr-1"></i> Bookmark
                    </button>
                </nav>
                
                <div class="flex items-center space-x-3">
                    <button onclick="openUploadModal()" class="red-bg text-white px-3 py-1.5 rounded text-sm">
                        <i class="fas fa-plus mr-1"></i> Upload
                    </button>
                    
                    <div class="relative">
                        <button onclick="toggleProfileMenu()" class="w-8 h-8 rounded-full overflow-hidden">
                            <img src="https://picsum.photos/seed/user1/32/32" alt="Profile">
                        </button>
                        
                        <div id="profileMenu" class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded shadow-lg py-1">
                            <a href="#" onclick="openEditProfileModal()" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-user mr-2"></i> Edit Profil
                            </a>
                            <a href="#" onclick="openReportModal()" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-flag mr-2"></i> Report
                            </a>
                            <hr class="my-1">
                            <a href="#" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Gallery Section -->
    <section id="gallerySection" class="section-content">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="masonry-grid">
                <!-- Artwork Items -->
                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="1" onclick="openArtworkPopup(1)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art1/300/400" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 1)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 1)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Sunset Dreams</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Bagas</span>
                                <span>2 jam</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="2" onclick="openArtworkPopup(2)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art2/300/350" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 2)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 2)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="fas fa-heart red-text"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Digital Landscape</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Altap</span>
                                <span>5 jam</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="3" onclick="openArtworkPopup(3)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art3/300/450" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 3)" class="action-button bookmarked">
                                        <i class="fas fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 3)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Abstract Emotions</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Gyebran</span>
                                <span>1 hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="4" onclick="openArtworkPopup(4)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art4/300/380" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 4)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 4)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Urban Sketches</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Rara</span>
                                <span>2 hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="5" onclick="openArtworkPopup(5)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art5/300/420" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 5)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 5)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Nature's Beauty</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Vanes</span>
                                <span>3 hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="6" onclick="openArtworkPopup(6)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art6/300/360" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 6)" class="action-button bookmarked">
                                        <i class="fas fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 6)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">City Lights</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Bagas</span>
                                <span>4 hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="7" onclick="openArtworkPopup(7)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art7/300/390" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 7)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 7)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="fas fa-heart red-text"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Ocean Waves</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Altap</span>
                                <span>5 hari</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="masonry-item">
                    <div class="artwork-card bg-white border border-gray-200 rounded overflow-hidden" data-artwork-id="8" onclick="openArtworkPopup(8)">
                        <div class="relative">
                            <img src="https://picsum.photos/seed/art8/300/440" alt="Artwork" class="w-full">
                            <div class="artwork-overlay">
                                <div class="artwork-actions">
                                    <button onclick="toggleBookmark(event, this, 8)" class="action-button">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                    <button onclick="openCommentsModal(event, 8)" class="action-button">
                                        <i class="far fa-comment"></i>
                                    </button>
                                    <button class="action-button">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="artwork-info">
                            <h3 class="font-medium text-sm mb-1">Mountain View</h3>
                            <div class="flex items-center justify-between text-xs text-gray-600">
                                <span>Gyebran</span>
                                <span>1 minggu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comments Section -->
    <section id="commentsSection" class="section-content section-hidden">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <h2 class="text-lg font-semibold mb-4">Komentar</h2>
            
            <!-- Filter -->
            <div class="flex items-center space-x-4 mb-6 text-sm">
                <select class="border border-gray-300 rounded px-2 py-1">
                    <option>Semua</option>
                    <option>Komentar Saya</option>
                </select>
                <input type="text" placeholder="Cari..." class="border border-gray-300 rounded px-2 py-1 flex-1 max-w-xs">
            </div>

            <!-- Comments List -->
            <div class="space-y-4">
                <div class="border border-gray-200 rounded p-4">
                    <div class="flex space-x-3">
                        <img src="https://picsum.photos/seed/art1/100/100" alt="Artwork" class="w-20 h-20 rounded object-cover">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <h3 class="font-medium text-sm">Sunset Dreams</h3>
                                    <p class="text-xs text-gray-600">Bagas • 2 jam</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <div class="flex space-x-2">
                                    <img src="https://picsum.photos/seed/user2/32/32" alt="User" class="w-8 h-8 rounded-full">
                                    <div class="flex-1">
                                        <div class="bg-gray-50 rounded p-2">
                                            <p class="text-sm font-medium">Altap</p>
                                            <p class="text-sm">Bagus sekali!</p>
                                        </div>
                                        <div class="flex items-center space-x-3 mt-1 text-xs text-gray-500">
                                            <span>2 jam</span>
                                            <button class="hover:text-red-600">
                                                <i class="far fa-heart"></i> 5
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3 flex items-center space-x-2">
                                <img src="https://picsum.photos/seed/user1/32/32" alt="User" class="w-8 h-8 rounded-full">
                                <input type="text" placeholder="Balas..." class="flex-1 border border-gray-300 rounded px-2 py-1 text-sm">
                                <button class="red-bg text-white px-3 py-1 rounded text-sm">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bookmarks Section -->
    <section id="bookmarksSection" class="section-content section-hidden">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold">
                    <i class="far fa-bookmark mr-2"></i> Bookmark Saya
                </h2>
                <button onclick="clearAllBookmarks()" class="text-sm text-red-600 hover:text-red-700">
                    <i class="fas fa-trash mr-1"></i> Hapus Semua
                </button>
            </div>

            <div id="bookmarksContainer" class="masonry-grid">
                <!-- Bookmarked items will be dynamically inserted here -->
            </div>

            <!-- Empty State -->
            <div id="emptyBookmarks" class="empty-bookmarks hidden">
                <i class="far fa-bookmark"></i>
                <h3 class="text-lg font-medium text-gray-600 mb-2">Belum ada bookmark</h3>
                <p class="text-gray-500">Klik ikon bookmark pada karya untuk menyimpannya di sini</p>
            </div>
        </div>
    </section>

    <!-- Artwork Popup -->
    <div id="artworkPopup" class="artwork-popup">
        <div class="popup-content">
            <button onclick="closeArtworkPopup()" class="absolute top-4 right-4 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 z-10">
                <i class="fas fa-times text-gray-600"></i>
            </button>
            
            <div class="p-6">
                <!-- Image Gallery -->
                <div class="image-gallery mb-6">
                    <div>
                        <img id="popupMainImage" src="" alt="Artwork" class="main-image">
                    </div>
                    <div class="side-images">
                        <img id="popupSideImage1" src="" alt="Artwork" class="side-image" onclick="changeMainImage(this.src)">
                        <img id="popupSideImage2" src="" alt="Artwork" class="side-image" onclick="changeMainImage(this.src)">
                    </div>
                </div>
                
                <!-- Artwork Info -->
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 id="popupTitle" class="text-2xl font-bold mb-2"></h2>
                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                            <div class="flex items-center space-x-2">
                                <img id="popupArtistAvatar" src="" alt="Artist" class="w-8 h-8 rounded-full">
                                <span id="popupArtist"></span>
                            </div>
                            <span id="popupTime"></span>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button id="popupBookmarkBtn" onclick="toggleBookmark(event, this, 0)" class="action-button">
                            <i class="far fa-bookmark"></i>
                        </button>
                        <button onclick="openCommentsModal(event, 0)" class="action-button">
                            <i class="far fa-comment"></i>
                        </button>
                        <button class="action-button">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-6">
                    <h3 class="font-semibold mb-2">Deskripsi</h3>
                    <p id="popupDescription" class="text-gray-700 leading-relaxed"></p>
                </div>
                
                <!-- Tags -->
                <div class="mb-6">
                    <h3 class="font-semibold mb-2">Tag</h3>
                    <div id="popupTags" class="flex flex-wrap gap-2">
                        <!-- Tags will be inserted here -->
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="flex items-center space-x-6 text-sm text-gray-600 border-t pt-4">
                    <div class="flex items-center space-x-1">
                        <i class="far fa-heart"></i>
                        <span id="popupLikes">0</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <i class="far fa-comment"></i>
                        <span id="popupComments">0</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <i class="far fa-eye"></i>
                        <span id="popupViews">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-4 w-full max-w-md border border-gray-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold">Upload Karya</h2>
                <button onclick="closeUploadModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form onsubmit="handleUpload(event)">
                <div class="mb-3">
                    <div class="border-2 border-dashed border-gray-300 rounded p-6 text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Pilih gambar</p>
                        <input type="file" class="hidden" accept="image/*">
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Judul">
                </div>
                <div class="mb-3">
                    <textarea class="w-full border border-gray-300 rounded px-3 py-2 text-sm" rows="2" placeholder="Deskripsi"></textarea>
                </div>
                <button type="submit" class="w-full red-bg text-white py-2 rounded text-sm font-medium">
                    Upload
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-4 w-full max-w-md border border-gray-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold">Edit Profil</h2>
                <button onclick="closeEditProfileModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form onsubmit="handleEditProfile(event)">
                <div class="mb-3 text-center">
                    <img src="https://picsum.photos/seed/user1/80/80" alt="Profile" class="w-20 h-20 rounded-full mx-auto mb-2">
                    <button type="button" class="text-sm red-text">Ganti Foto</button>
                </div>
                <div class="mb-3">
                    <input type="text" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="Gyebran Artist">
                </div>
                <div class="mb-3">
                    <input type="text" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="gyebran">
                </div>
                <div class="mb-3">
                    <textarea class="w-full border border-gray-300 rounded px-3 py-2 text-sm" rows="2">Digital artist</textarea>
                </div>
                <button type="submit" class="w-full red-bg text-white py-2 rounded text-sm font-medium">
                    Simpan
                </button>
            </form>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-4 w-full max-w-md border border-gray-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold">Laporkan</h2>
                <button onclick="closeReportModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form onsubmit="handleReport(event)">
                <div class="mb-3">
                    <select class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        <option>Pilih jenis</option>
                        <option>Spam</option>
                        <option>Konten tidak pantas</option>
                    </select>
                </div>
                <div class="mb-3">
                    <textarea class="w-full border border-gray-300 rounded px-3 py-2 text-sm" rows="3" placeholder="Deskripsi"></textarea>
                </div>
                <button type="submit" class="w-full red-bg text-white py-2 rounded text-sm font-medium">
                    Kirim
                </button>
            </form>
        </div>
    </div>

    <!-- Comments Modal -->
    <div id="commentsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-4 w-full max-w-lg border border-gray-200">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold">Komentar</h2>
                <button onclick="closeCommentsModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="mb-3">
                <img src="https://picsum.photos/seed/art1/400/200" alt="Artwork" class="w-full rounded">
            </div>
            
            <div class="space-y-3 mb-3 max-h-60 overflow-y-auto">
                <div class="flex space-x-2">
                    <img src="https://picsum.photos/seed/user2/32/32" alt="User" class="w-8 h-8 rounded-full">
                    <div class="flex-1">
                        <div class="bg-gray-50 rounded p-2">
                            <p class="text-sm font-medium">Altap</p>
                            <p class="text-sm">Bagus sekali!</p>
                        </div>
                        <div class="flex items-center space-x-3 mt-1 text-xs text-gray-500">
                            <span>2 jam</span>
                            <button class="hover:text-red-600">
                                <i class="far fa-heart"></i> 5
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <img src="https://picsum.photos/seed/user3/32/32" alt="User" class="w-8 h-8 rounded-full">
                    <div class="flex-1">
                        <div class="bg-gray-50 rounded p-2">
                            <p class="text-sm font-medium">Rara</p>
                            <p class="text-sm">Suka!</p>
                        </div>
                        <div class="flex items-center space-x-3 mt-1 text-xs text-gray-500">
                            <span>1 jam</span>
                            <button class="hover:text-red-600">
                                <i class="far fa-heart"></i> 3
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-2">
                <img src="https://picsum.photos/seed/user1/32/32" alt="User" class="w-8 h-8 rounded-full">
                <input type="text" placeholder="Tulis komentar..." class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm">
                <button class="red-bg text-white px-3 py-2 rounded text-sm">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/landingPage.js') }}"></script>
</body>
</html>