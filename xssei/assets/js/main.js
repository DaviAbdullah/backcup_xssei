/**
 * main.js – Xssei front-end interactivity
 * Mengelola counter karakter, modal, preview file, dan flash message.
 */

//fungsi untuk menginisialisasi counter karakter pada semua textarea dengan data-maxlength
function initCharCounters() {
    document.querySelectorAll('textarea[data-maxlength]').forEach(function(ta) {
        var max     = parseInt(ta.getAttribute('data-maxlength'), 10);
        var countEl = document.getElementById(ta.id + '_counter');
        if (!countEl) return;
        function update() {
            var left = max - ta.value.length;
            countEl.textContent = left + ' karakter tersisa';
            countEl.className = 'char-counter';
            if (left <= 50)  countEl.classList.add('warning');
            if (left <= 0)   countEl.classList.add('danger');
        }
        ta.addEventListener('input', update);
        update();
    });
}

//fungsi untuk membuka modal berdasarkan ID overlay
function openModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.add('open');
    document.body.style.overflow = 'hidden';
}

//fungsi untuk menutup modal berdasarkan ID overlay
function closeModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.remove('open');
    document.body.style.overflow = '';
}

//fungsi untuk menginisialisasi semua tombol buka/tutup modal di halaman
function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach(function(btn) {
        btn.addEventListener('click', function() { openModal(btn.getAttribute('data-modal-open')); });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function(btn) {
        btn.addEventListener('click', function() { closeModal(btn.getAttribute('data-modal-close')); });
    });
    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) closeModal(overlay.id);
        });
    });
}

//fungsi untuk menampilkan preview gambar sebelum diupload
function initImagePreview() {
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function(inp) {
        var previewId = inp.getAttribute('data-preview');
        var wrap      = document.getElementById(previewId);
        if (!wrap) return;
        inp.addEventListener('change', function() {
            wrap.innerHTML = '';
            Array.from(inp.files).forEach(function(file) {
                var div = document.createElement('div');
                div.className = 'file-preview-item';
                if (file.type.startsWith('image/')) {
                    var img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    div.appendChild(img);
                } else {
                    var span = document.createElement('div');
                    span.className = 'file-name';
                    span.textContent = '📎 ' + file.name;
                    div.appendChild(span);
                }
                wrap.appendChild(div);
            });
        });
    });
}

//fungsi untuk menghilangkan flash message secara otomatis setelah 4 detik
function initFlashMessages() {
    var alerts = document.querySelectorAll('.alert[data-auto-close]');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity .5s ease';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }, 4000);
    });
}

//fungsi untuk menginisialisasi konfirmasi hapus pada semua tombol delete
function initDeleteConfirm() {
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            var msg = el.getAttribute('data-confirm') || 'Yakin ingin menghapus?';
            if (!confirm(msg)) e.preventDefault();
        });
    });
}

//fungsi utama yang dijalankan saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    initCharCounters();
    initModals();
    initImagePreview();
    initFlashMessages();
    initDeleteConfirm();
});
