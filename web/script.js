// LIGHTBOX
const images = document.querySelectorAll(".grid-gallery img");
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightboxImg");
const closeBtn = document.querySelector(".close-lightbox");

images.forEach(img => {
    img.addEventListener("click", () => {
        lightbox.style.display = "flex";
        lightboxImg.src = img.src;
    });
});

closeBtn.addEventListener("click", () => {
    lightbox.style.display = "none";
});

lightbox.addEventListener("click", (e) => {
    if (e.target !== lightboxImg) {
        lightbox.style.display = "none";
    }
});

document.querySelectorAll('.cta-btn').forEach(btn => {
  btn.addEventListener('click', e => {
    e.preventDefault();
    window.open(btn.href, '_blank');
  });
});

const waBtn = document.getElementById('whatsapp-btn');
waBtn.addEventListener('click', () => {
  waBtn.textContent = '⏳ Membuka WhatsApp...';
  setTimeout(() => {
    window.open(waBtn.href, '_blank');
    waBtn.textContent = '🚀 Pesan Sekarang via WhatsApp';
  }, 300);
});

document.getElementById('orderForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const jenis = document.getElementById('jenis-produk').value;
      const desc = document.getElementById('deskripsi').value;
      const email = document.getElementById('email').value;
      const wa = document.getElementById('whatsapp').value;
      const pay = document.getElementById('pembayaran').value;

      const text = `Halo Pixora Studio! 👋%0ASaya ingin memesan jasa foto produk.%0A%0A📦 Jenis Produk: ${jenis}%0A📝 Deskripsi: ${desc}%0A📧 Email: ${email}%0A📱 WhatsApp: ${wa}%0A💳 Pembayaran: ${pay}`;

      window.open(`https://wa.me/6285142070127?text=${text}`, '_blank');
    });

function toggleMenu() {
    const menu = document.getElementById("dropdownMenu");
    menu.classList.toggle("show");
}

// klik luar nutup
window.addEventListener("click", function(e) {
    if (!e.target.closest('.user-dropdown')) {
        const menu = document.getElementById("dropdownMenu");
        if (menu) menu.classList.remove("show");
    }
});

// Fungsi Scroll Header
window.addEventListener("scroll", function() {
    const nav = document.querySelector(".navbar");
    if (window.scrollY > 50) {
        nav.classList.add("scrolled");
    } else {
        nav.classList.remove("scrolled");
    }
});

// Fungsi Dropdown Profil
function toggleMenu(e) {
    e.stopPropagation();
    document.getElementById("dropdownMenu").classList.toggle("show");
}

document.addEventListener("click", function() {
    const menu = document.getElementById("dropdownMenu");
    if(menu) menu.classList.remove("show");
});


function toggleDropdown() {
    document.getElementById("profileDropdown").classList.toggle("show");
}

// Tutup dropdown jika user klik di luar area profil
window.onclick = function(event) {
    if (!event.target.closest('.profile-container')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}
<script>
function toggleDropdown() {
    document.getElementById("myDropdown").classList.toggle("show");
}

// Menutup dropdown jika user klik di luar area profil
window.onclick = function(event) {
  if (!event.target.closest('.profile-container')) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    for (var i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains('show')) {
        openDropdown.classList.remove('show');
      }
    }
  }
}

function toggleDropdown() {
    var menu = document.getElementById("dropdownMenu");
    if (menu.style.display === "none") {
        menu.style.display = "block";
    } else {
        menu.style.display = "none";
    }
}
