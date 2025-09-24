// =======================
// Global Variables
// =======================
let bookmarks = JSON.parse(localStorage.getItem('bookmarks')) || [];
let currentArtworkId = null;

// =======================
// Section Navigation
// =======================
function showSection(section) {
    document.getElementById('gallerySection').classList.add('section-hidden');
    document.getElementById('commentsSection').classList.add('section-hidden');
    document.getElementById('bookmarksSection').classList.add('section-hidden');
    
    if (section === 'gallery') {
        document.getElementById('gallerySection').classList.remove('section-hidden');
    } else if (section === 'comments') {
        document.getElementById('commentsSection').classList.remove('section-hidden');
    } else if (section === 'bookmarks') {
        document.getElementById('bookmarksSection').classList.remove('section-hidden');
        renderBookmarks();
    }
    
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.classList.remove('red-text');
        link.classList.add('text-gray-600');
    });
    if (event) {
        event.target.classList.remove('text-gray-600');
        event.target.classList.add('red-text');
    }
}

// =======================
// Artwork Popup
// =======================
function openArtworkPopup(artworkId) {
    currentArtworkId = artworkId;

    const card = document.querySelector(`[data-artwork-id="${artworkId}"]`);
    if (!card) return;

    // Ambil data dari HTML
    const title = card.querySelector('.artwork-info h3').textContent;
    const artist = card.querySelector('.artwork-info span:first-of-type').textContent;
    const time = card.querySelector('.artwork-info span:last-of-type').textContent;
    const imageSrc = card.querySelector('img').src;

    // Set popup
    document.getElementById('popupTitle').textContent = title;
    document.getElementById('popupArtist').textContent = artist;
    document.getElementById('popupTime').textContent = time;
    document.getElementById('popupMainImage').src = imageSrc;

    // Set bookmark state
    const bookmarkBtn = document.getElementById('popupBookmarkBtn');
    const bookmarkIcon = bookmarkBtn.querySelector('i');
    if (bookmarks.includes(artworkId)) {
        bookmarkIcon.classList.remove('far');
        bookmarkIcon.classList.add('fas');
        bookmarkBtn.classList.add('bookmarked');
    } else {
        bookmarkIcon.classList.remove('fas');
        bookmarkIcon.classList.add('far');
        bookmarkBtn.classList.remove('bookmarked');
    }

    document.getElementById('artworkPopup').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeArtworkPopup() {
    document.getElementById('artworkPopup').classList.remove('active');
    document.body.style.overflow = 'auto';
    currentArtworkId = null;
}

// =======================
// Change Main Image in Popup
// =======================
function changeMainImage(src) {
    document.getElementById('popupMainImage').src = src;
}

// =======================
// Bookmark
// =======================
function toggleBookmark(event, artworkId) {
    event.stopPropagation();
    const card = document.querySelector(`[data-artwork-id="${artworkId}"]`);
    if (!card) return;

    const icon = card.querySelector('.action-button i');
    const index = bookmarks.indexOf(artworkId);

    if (index > -1) {
        // Remove bookmark
        bookmarks.splice(index, 1);
        icon.classList.remove('fas');
        icon.classList.add('far');
        card.querySelector('.action-button').classList.remove('bookmarked');
    } else {
        // Add bookmark
        bookmarks.push(artworkId);
        icon.classList.remove('far');
        icon.classList.add('fas');
        card.querySelector('.action-button').classList.add('bookmarked');
    }

    // Update localStorage
    localStorage.setItem('bookmarks', JSON.stringify(bookmarks));

    // Update popup button if open
    if (currentArtworkId === artworkId) {
        const popupBtn = document.getElementById('popupBookmarkBtn');
        const popupIcon = popupBtn.querySelector('i');
        if (index > -1) {
            popupIcon.classList.remove('fas');
            popupIcon.classList.add('far');
            popupBtn.classList.remove('bookmarked');
        } else {
            popupIcon.classList.remove('far');
            popupIcon.classList.add('fas');
            popupBtn.classList.add('bookmarked');
        }
    }
}

function renderBookmarks() {
    const container = document.getElementById('bookmarksContainer');
    const emptyState = document.getElementById('emptyBookmarks');
    container.innerHTML = '';

    if (bookmarks.length === 0) {
        emptyState.classList.remove('hidden');
    } else {
        emptyState.classList.add('hidden');
        bookmarks.forEach(id => {
            const card = document.querySelector(`[data-artwork-id="${id}"]`);
            if (card) container.appendChild(card.cloneNode(true));
        });
    }
}

// =======================
// Modals: Upload, Profile, Report, Comments
// =======================
function openUploadModal() { document.getElementById('uploadModal').classList.remove('hidden'); }
function closeUploadModal() { document.getElementById('uploadModal').classList.add('hidden'); }
function handleUpload(event) { event.preventDefault(); alert('Karya berhasil diupload!'); closeUploadModal(); }

function openEditProfileModal() { 
    document.getElementById('editProfileModal').classList.remove('hidden'); 
    document.getElementById('profileMenu').classList.add('hidden');
}
function closeEditProfileModal() { document.getElementById('editProfileModal').classList.add('hidden'); }
function handleEditProfile(event) { event.preventDefault(); alert('Profil berhasil diperbarui!'); closeEditProfileModal(); }

function openReportModal() { 
    document.getElementById('reportModal').classList.remove('hidden'); 
    document.getElementById('profileMenu').classList.add('hidden');
}
function closeReportModal() { document.getElementById('reportModal').classList.add('hidden'); }
function handleReport(event) { event.preventDefault(); alert('Laporan berhasil dikirim!'); closeReportModal(); }

function openCommentsModal(event) { if(event) event.stopPropagation(); document.getElementById('commentsModal').classList.remove('hidden'); }
function closeCommentsModal() { document.getElementById('commentsModal').classList.add('hidden'); }

// =======================
// Profile Menu Toggle
// =======================
function toggleProfileMenu() {
    document.getElementById('profileMenu').classList.toggle('hidden');
}

// =======================
// Close Modals on Click Outside
// =======================
window.onclick = function(event) {
    if (event.target.classList.contains('bg-black')) {
        event.target.classList.add('hidden');
    }
    if (event.target.id === 'artworkPopup') {
        closeArtworkPopup();
    }
}

// =======================
// Close Popup with Escape Key
// =======================
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeArtworkPopup();
    }
});

// =======================
// Initialize Bookmark States
// =======================
document.addEventListener('DOMContentLoaded', function() {
    bookmarks.forEach(id => {
        const card = document.querySelector(`[data-artwork-id="${id}"]`);
        if (card) {
            const icon = card.querySelector('.action-button i');
            icon.classList.remove('far');
            icon.classList.add('fas');
            card.querySelector('.action-button').classList.add('bookmarked');
        }
    });
});
