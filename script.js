// Menunggu halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    
    // Fungsi untuk mengganti tab
    function switchTab(tabId) {
        // Sembunyikan semua tab
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Tampilkan tab yang dipilih
        const selectedTab = document.getElementById(tabId);
        if (selectedTab) {
            selectedTab.classList.add('active');
        }
        
        // Update status aktif di navigasi
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('data-tab') === tabId) {
                link.classList.add('active');
            }
        });
        
        // Simpan tab aktif di localStorage
        localStorage.setItem('activeTab', tabId);
    }
    
    // Event listener untuk navigasi
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const tabId = this.getAttribute('data-tab');
            switchTab(tabId);
        });
    });
    
    // Cek jika ada tab aktif yang disimpan di localStorage
    const savedTab = localStorage.getItem('activeTab');
    if (savedTab) {
        switchTab(savedTab);
    }
    
    // Animasi untuk cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Validasi form pencarian
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search_query"]');
            if (searchInput.value.trim() === '') {
                e.preventDefault();
                alert('Silakan masukkan kata kunci pencarian!');
                searchInput.focus();
            } else {
                localStorage.setItem('activeTab', 'search');
            }
        });
    }
    
    // ===== FUNGSI UNTUK FITUR BARU =====

// 1. Filter untuk Car Rental
function filterCars() {
    const typeFilter = document.getElementById('car-type').value;
    const transmissionFilter = document.getElementById('transmission').value;
    const carCards = document.querySelectorAll('.car-card');
    
    carCards.forEach(card => {
        const type = card.getAttribute('data-type');
        const transmission = card.getAttribute('data-transmission');
        let show = true;
        
        if (typeFilter && type !== typeFilter) {
            show = false;
        }
        
        if (transmissionFilter && transmission !== transmissionFilter) {
            show = false;
        }
        
        if (show) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}

// 2. Fungsi untuk Favorite
function addToFavorite(itemType, itemId) {
    // Simulasi: Simpan ke localStorage (untuk sementara)
    const favorites = JSON.parse(localStorage.getItem('travelstay_favorites')) || [];
    const newFavorite = { type: itemType, id: itemId, date: new Date().toISOString() };
    
    // Cek apakah sudah ada di favorit
    const exists = favorites.some(fav => fav.type === itemType && fav.id === itemId);
    
    if (!exists) {
        favorites.push(newFavorite);
        localStorage.setItem('travelstay_favorites', JSON.stringify(favorites));
        
        // Update badge
        updateFavoriteBadge();
        
        // Tampilkan notifikasi
        showNotification('Ditambahkan ke favorit!', 'success');
    } else {
        showNotification('Sudah ada di favorit', 'info');
    }
}

function updateFavoriteBadge() {
    const favorites = JSON.parse(localStorage.getItem('travelstay_favorites')) || [];
    const badge = document.getElementById('favorite-badge');
    if (badge) {
        badge.textContent = favorites.length;
    }
}

// 3. Fungsi untuk Messages
function sendMessage() {
    const input = document.getElementById('message-input');
    const message = input.value.trim();
    
    if (message) {
        const chatMessages = document.querySelector('.chat-messages');
        
        // Buat elemen pesan baru
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message sent';
        messageDiv.innerHTML = `
            <div class="message-content">${message}</div>
            <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
        `;
        
        chatMessages.appendChild(messageDiv);
        input.value = '';
        
        // Scroll ke bawah
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        // Simulasi balasan
        setTimeout(() => {
            const replyDiv = document.createElement('div');
            replyDiv.className = 'message received';
            replyDiv.innerHTML = `
                <div class="message-content">Terima kasih atas pesan Anda. Kami akan membalas segera.</div>
                <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
            `;
            chatMessages.appendChild(replyDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }, 1000);
    }
}

// 4. Fungsi untuk Profile
document.getElementById('profile-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        full_name: document.getElementById('full_name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value
    };
    
    // Simpan ke localStorage
    localStorage.setItem('travelstay_profile', JSON.stringify(formData));
    
    // Update tampilan
    document.getElementById('profile-name').textContent = formData.full_name || 'Pengguna TravelStay';
    document.getElementById('profile-email').textContent = formData.email || 'user@travelstay.com';
    
    showNotification('Profil berhasil diperbarui!', 'success');
});

// 5. Fungsi untuk Payment
document.querySelectorAll('.method-card').forEach(card => {
    card.addEventListener('click', function() {
        // Hapus active dari semua method
        document.querySelectorAll('.method-card').forEach(c => {
            c.classList.remove('active');
        });
        
        // Tambah active ke yang diklik
        this.classList.add('active');
        
        const method = this.getAttribute('data-method');
        
        // Sembunyikan semua form
        document.querySelectorAll('.payment-method-form').forEach(form => {
            form.classList.remove('active');
        });
        
        // Tampilkan form yang sesuai
        document.getElementById(`${method}-form`).classList.add('active');
    });
});

// Format input kartu kredit
document.getElementById('card-number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    value = value.replace(/(\d{4})/g, '$1 ').trim();
    e.target.value = value.substring(0, 19);
});

document.getElementById('expiry-date').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 4);
    }
    e.target.value = value.substring(0, 5);
});

// 6. Fungsi Notifikasi
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        z-index: 1000;
        animation: slideIn 0.3s ease;
    `;
    
    // Warna berdasarkan tipe
    const colors = {
        success: '#28a745',
        error: '#dc3545',
        info: '#17a2b8',
        warning: '#ffc107'
    };
    
    notification.style.backgroundColor = colors[type] || colors.info;
    
    document.body.appendChild(notification);
    
    // Hapus setelah 3 detik
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Animasi untuk notifikasi
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// 7. Load data dari localStorage saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Load profile data
    const profileData = JSON.parse(localStorage.getItem('travelstay_profile')) || {};
    if (profileData.full_name) {
        document.getElementById('full_name').value = profileData.full_name;
        document.getElementById('profile-name').textContent = profileData.full_name;
    }
    if (profileData.email) {
        document.getElementById('email').value = profileData.email;
        document.getElementById('profile-email').textContent = profileData.email;
    }
    if (profileData.phone) {
        document.getElementById('phone').value = profileData.phone;
    }
    
    // Update badge favorite
    updateFavoriteBadge();
    
    // Event listener untuk favorite tabs
    document.querySelectorAll('.favorite-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            // Hapus active dari semua tab
            document.querySelectorAll('.favorite-tab').forEach(t => {
                t.classList.remove('active');
            });
            
            // Tambah active ke yang diklik
            this.classList.add('active');
            
            // Sembunyikan semua content
            document.querySelectorAll('.favorite-items').forEach(content => {
                content.classList.remove('active');
            });
            
            // Tampilkan content yang sesuai
            const type = this.getAttribute('data-favorite-type');
            document.getElementById(`favorite-${type}s`).classList.add('active');
        });
    });
    
    // Event listener untuk contact list
    document.querySelectorAll('.contact').forEach(contact => {
        contact.addEventListener('click', function() {
            document.querySelectorAll('.contact').forEach(c => {
                c.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
});

    // Notifikasi sederhana
    console.log('Aplikasi TravelStay siap digunakan!');
    console.log('Fitur yang tersedia:');
    console.log('- Pencarian hotel dan villa');
    console.log('- Daftar hotel dan villa');
    console.log('- Riwayat pencarian');
    console.log('- Database MySQL untuk menyimpan data');
    
    // Efek ketik untuk hero text
    const tagline = document.querySelector('.tagline');
    if (tagline) {
        const originalText = tagline.textContent;
        tagline.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < originalText.length) {
                tagline.textContent += originalText.charAt(i);
                i++;
                setTimeout(typeWriter, 50);
            }
        };
        
        
        // Mulai efek ketik setelah 1 detik
        setTimeout(typeWriter, 1000);
    }
});