document.addEventListener("DOMContentLoaded", () => {
    // === MOBILE MENU ===
    const toggleBtn = document.getElementById("mobile-menu-toggle");
    const mobileMenu = document.getElementById("mobile-menu");
    const hamburgerIcon = document.getElementById("hamburger-icon");
    const closeIcon = document.getElementById("close-icon");

    toggleBtn?.addEventListener("click", () => {
        mobileMenu?.classList.toggle("hidden");
        hamburgerIcon?.classList.toggle("hidden");
        closeIcon?.classList.toggle("hidden");
    });

    mobileMenu?.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", (e) => {
            const isInsideDropdown = link.closest("[id$='Dropdown']");
            if (!isInsideDropdown) {
                mobileMenu.classList.add("hidden");
                hamburgerIcon.classList.remove("hidden");
                closeIcon.classList.add("hidden");
            }
        });
    });

    mobileMenu?.addEventListener("click", (e) => {
        const isTextLink = e.target.closest("a");
        const isInsideContent = e.target.closest(".menu-content");
        const isDropdownTrigger = e.target.closest("[data-dropdown-target]");

        if (!isTextLink && !isInsideContent && !isDropdownTrigger) {
            mobileMenu.classList.add("hidden");
            hamburgerIcon.classList.remove("hidden");
            closeIcon.classList.add("hidden");
        }
    });

    // === DROPDOWN TOGGLE ===
    document.querySelectorAll("[data-dropdown-target]").forEach((button) => {
        button.addEventListener("click", () => {
            const targetId = button.getAttribute("data-dropdown-target");
            const dropdown = document.getElementById(targetId);

            if (!dropdown) return;

            // Tutup semua dropdown lain
            document.querySelectorAll("[id$='Dropdown']").forEach((el) => {
                if (el !== dropdown) el.classList.add("hidden");
            });

            // Toggle dropdown yang diklik
            dropdown.classList.toggle("hidden");
        });
    });

    // === KATEGORI BAR SCROLL EFFECT ===
    const kategoriBar = document.getElementById("kategoriBar");
    window.addEventListener("scroll", () => {
        const offsetTop = kategoriBar?.getBoundingClientRect().top;
        if (offsetTop <= 16) {
            kategoriBar.classList.add("rounded-xl");
        } else {
            kategoriBar.classList.remove("rounded-xl");
        }
    });

    // === AUDIO PLAYER ===
    const audio = document.getElementById("audioPlayer");
    const playPauseBtn = document.getElementById("playPauseBtn");
    const timeCounter = document.getElementById("timeCounter");
    const timeline = document.getElementById("timeline");
    const toggleLyricsBtn = document.getElementById("toggleLyricsBtn");
    const lyricsContainer = document.getElementById("lyricsContainer");

    if (audio) {
        audio.volume = 1;
        audio.muted = false;

        playPauseBtn?.addEventListener("click", () => {
            if (audio.readyState < 2) {
                console.warn("Audio belum siap diputar.");
                return;
            }
            if (audio.paused) {
                audio.play();
                updatePlayButton(true);
            } else {
                audio.pause();
                updatePlayButton(false);
            }
        });

        audio.addEventListener("canplaythrough", () => {
            console.log("Audio siap diputar");
        });

        audio.addEventListener("timeupdate", () => {
            const current = formatTime(audio.currentTime);
            const total = formatTime(audio.duration);
            timeCounter.textContent = `${current} / ${total}`;
            timeline.value = (audio.currentTime / audio.duration) * 100 || 0;
        });

        timeline?.addEventListener("input", () => {
            audio.currentTime = (timeline.value / 100) * audio.duration;
        });

        toggleLyricsBtn?.addEventListener("click", () => {
            lyricsContainer?.classList.toggle("hidden");
        });

        audio.addEventListener("error", (e) => {
            console.error("Gagal memuat audio:", e);
        });

        function formatTime(seconds) {
            const min = Math.floor(seconds / 60);
            const sec = Math.floor(seconds % 60);
            return `${String(min).padStart(2, "0")}:${String(sec).padStart(
                2,
                "0"
            )}`;
        }

        function updatePlayButton(isPlaying) {
            playPauseBtn.textContent = isPlaying ? "Pause" : "Play";
            playPauseBtn.classList.toggle("bg-green-500", isPlaying);
            playPauseBtn.classList.toggle("bg-blue-500", !isPlaying);
        }
    }

    // === TOGGLE TEXT ===
    const toggleButton = document.getElementById("toggleButton");
    const moreText = document.getElementById("moreText");

    toggleButton?.addEventListener("click", () => {
        const isHidden = moreText.classList.contains("hidden");
        moreText.classList.toggle("hidden");
        toggleButton.textContent = isHidden
            ? "Lihat Sedikit..."
            : "Lihat Lengkap...";
    });

    // === CAROUSEL ===
    const carousel = document.querySelector("#controls-carousel");
    const items = carousel?.querySelectorAll("[data-carousel-item]");
    const prevBtn = carousel?.querySelector("[data-carousel-prev]");
    const nextBtn = carousel?.querySelector("[data-carousel-next]");
    let currentIndex = 0;
    let autoSlideTimer;
    let touchStartX = 0;
    let touchEndX = 0;

    if (carousel && items.length > 0) {
        const totalItems = items.length;

        // Reset semua item ke posisi semula
        const resetItems = () => {
            items.forEach((item) => {
                item.classList.add("hidden");
                item.classList.remove("opacity-100", "translate-x-0");
                item.classList.add("translate-x-full");
            });
        };

        // Tampilkan item tertentu dengan animasi
        const showItem = (index) => {
            resetItems();
            items[index].classList.remove("hidden", "translate-x-full");
            items[index].classList.add("opacity-100", "translate-x-0");
        };

        // Navigasi ke item sebelumnya
        const showPrev = () => {
            currentIndex = (currentIndex - 1 + totalItems) % totalItems;
            showItem(currentIndex);
            resetAutoSlide();
        };

        // Navigasi ke item berikutnya
        const showNext = () => {
            currentIndex = (currentIndex + 1) % totalItems;
            showItem(currentIndex);
            resetAutoSlide();
        };

        // Auto slide setiap 5 detik
        const startAutoSlide = () => {
            autoSlideTimer = setInterval(() => {
                currentIndex = (currentIndex + 1) % totalItems;
                showItem(currentIndex);
            }, 5000);
        };

        // Reset timer saat interaksi manual
        const resetAutoSlide = () => {
            clearInterval(autoSlideTimer);
            startAutoSlide();
        };

        // Swipe detection
        carousel.addEventListener("touchstart", (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        carousel.addEventListener("touchend", (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        const handleSwipe = () => {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;

            if (diff > swipeThreshold) {
                showNext(); // swipe kiri
            } else if (diff < -swipeThreshold) {
                showPrev(); // swipe kanan
            }
        };

        // Event listener tombol
        prevBtn?.addEventListener("click", showPrev);
        nextBtn?.addEventListener("click", showNext);

        // Inisialisasi
        showItem(currentIndex);
        startAutoSlide();
    }

    // === MODAL DELETE ===
    function openModal(deleteUrl, nama) {
        const modal = document.getElementById("modal-delete");
        const confirmBtn = document.getElementById("confirm-delete");
        const namaSpan = document.getElementById("modal-nama");

        if (modal && confirmBtn && namaSpan) {
            modal.classList.remove("hidden");
            confirmBtn.setAttribute("href", deleteUrl);
            namaSpan.textContent = nama;
        }
    }

    function closeModal() {
        document.getElementById("modal-delete").classList.add("hidden");
        document.getElementById("confirm-delete").setAttribute("href", "#");
        document.getElementById("modal-nama").textContent = "";
    }
});


