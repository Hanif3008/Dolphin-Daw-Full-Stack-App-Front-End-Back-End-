document.addEventListener('DOMContentLoaded', function() {
  // Hamburger menu functionality
  const hamburgerMenu = document.querySelector('.hamburger-menu');
  const hamburgerItems = document.querySelector('.hamburger-items');
  const overlay = document.querySelector('.overlay');
  const closeBtn = document.querySelector('.close-btn');
  
  // Function to open hamburger menu
  function openMenu() {
    // Show elements first without opacity
    hamburgerItems.style.display = 'flex';
    overlay.style.display = 'block';
    
    // Force browser reflow to ensure transition works
    void hamburgerItems.offsetWidth;
    
    // Then add active class for transitions
    hamburgerItems.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
  }
  
  // Function to close hamburger menu
  function closeMenu() {
    // Remove active class first to trigger transitions
    hamburgerItems.classList.remove('active');
    overlay.classList.remove('active');
    
    // Change icon back to menu-outline
    const menuIcon = hamburgerMenu.querySelector('ion-icon');
    menuIcon.setAttribute('name', 'menu-outline');
    
    // Wait for transition to complete before hiding elements
    setTimeout(function() {
      hamburgerItems.style.display = 'none';
      overlay.style.display = 'none';
    }, 300); // Match transition duration (0.3s = 300ms)
    
    document.body.style.overflow = ''; // Re-enable scrolling
  }
  
  // Toggle menu when clicking hamburger button
  hamburgerMenu.addEventListener('click', function() {
    const menuIcon = hamburgerMenu.querySelector('ion-icon');
    
    if (hamburgerItems.classList.contains('active')) {
      closeMenu();
    } else {
      openMenu();
      menuIcon.setAttribute('name', 'close-outline');
    }
  });
  
  // Close menu when clicking close button
  closeBtn.addEventListener('click', closeMenu);
  
  // Close menu when clicking overlay
  overlay.addEventListener('click', closeMenu);
  
  // Close hamburger menu when clicking outside (fallback)
  document.addEventListener('click', function(event) {
    if (!hamburgerItems.contains(event.target) && !hamburgerMenu.contains(event.target) && hamburgerItems.classList.contains('active')) {
      closeMenu();
    }
  });
    
    // Kode berikut tidak diperlukan lagi karena sudah diimplementasikan di atas
    /*if (hamburgerButton && hamburgerItems) {
        hamburgerButton.addEventListener('click', function() {
            hamburgerItems.classList.toggle('active');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!hamburgerItems.contains(event.target) && !hamburgerButton.contains(event.target)) {
                hamburgerItems.classList.remove('active');
            }
        });
    }*/
        const slider = document.getElementById("reviewSlider");
        const prevButton = document.getElementById("prevButton");
        const nextButton = document.getElementById("nextButton");
        const dotsContainer = document.getElementById("sliderDots");
        
        const items = slider.querySelectorAll(".review-item");
        const itemCount = items.length; // ✅ jumlah item asli dari database
        let currentPosition = itemCount; // Mulai dari item asli pertama
        
        // Variabel untuk drag
        let isDragging = false;
        let startPosition = 0;
        let startX = 0;
        let currentTranslate = 0;
        let animationID = 0;
        
        // Hitung berapa banyak item yang terlihat sekaligus
        function getVisibleItemCount() {
            const itemWidth = items[0].offsetWidth + parseInt(getComputedStyle(slider).gap);
            const containerWidth = slider.parentElement.offsetWidth;
            return Math.max(1, Math.floor(containerWidth / itemWidth));
        }
        
        let visibleItems = getVisibleItemCount();
        
        // Mendapatkan item width untuk kalkulasi
        function getItemWidth() {
            return items[0].offsetWidth + parseInt(getComputedStyle(slider).gap);
        }
        
        // Buat dots berdasarkan jumlah halaman dari item asli
        function createDots() {
            dotsContainer.innerHTML = "";
            const pageCount = Math.ceil(itemCount / visibleItems);
        
            for (let i = 0; i < pageCount; i++) {
                const dot = document.createElement("div");
                dot.classList.add("dot");
                if (i === 0) dot.classList.add("active");
        
                dot.addEventListener("click", () => {
                    goToPage(i);
                });
        
                dotsContainer.appendChild(dot);
            }
        }
        
        // Update dots aktif
        function updateDots() {
            const dots = dotsContainer.querySelectorAll(".dot");
            let relativePosition = currentPosition;
        
            if (relativePosition < itemCount) {
                relativePosition = relativePosition % itemCount + itemCount;
            } else if (relativePosition >= itemCount * 2) {
                relativePosition = (relativePosition - itemCount * 2) % itemCount + itemCount;
            }
        
            const normalizedPosition = relativePosition - itemCount;
            const activeIndex = Math.floor(normalizedPosition / visibleItems);
        
            dots.forEach((dot, index) => {
                dot.classList.toggle("active", index === activeIndex);
            });
        }
        
        // Pergi ke halaman tertentu
        function goToPage(pageIndex) {
            currentPosition = itemCount + Math.min(pageIndex * visibleItems, itemCount - visibleItems);
            updateSlider();
        }
        
        // Update posisi slider dan status tombol dengan infinite loop
        function updateSlider() {
            cancelAnimationFrame(animationID);
            animationID = requestAnimationFrame(() => {
                const itemWidth = getItemWidth();
        
                currentTranslate = -currentPosition * itemWidth;
                slider.style.transform = `translateX(${currentTranslate}px)`;
        
                if (currentPosition <= 0) {
                    setTimeout(() => {
                        slider.style.transition = "none";
                        currentPosition = itemCount;
                        currentTranslate = -currentPosition * itemWidth;
                        slider.style.transform = `translateX(${currentTranslate}px)`;
                        setTimeout(() => {
                            slider.style.transition = "transform 0.3s ease";
                        }, 10);
                    }, 300);
                } else if (currentPosition >= itemCount * 2) {
                    setTimeout(() => {
                        slider.style.transition = "none";
                        currentPosition = itemCount;
                        currentTranslate = -currentPosition * itemWidth;
                        slider.style.transform = `translateX(${currentTranslate}px)`;
                        setTimeout(() => {
                            slider.style.transition = "transform 0.3s ease";
                        }, 10);
                    }, 300);
                }
        
                updateDots();
            });
        }
        
        // Event listeners tombol
        prevButton.addEventListener("click", () => {
            currentPosition--;
            updateSlider();
        });
        
        nextButton.addEventListener("click", () => {
            currentPosition++;
            updateSlider();
        });
        
        // Fungsi drag
        function touchStart(event) {
            if (window.innerWidth < 380) {
                if (animationID) {
                    cancelAnimationFrame(animationID);
                    animationID = 0;
                }
            }
        
            isDragging = true;
            startPosition = currentPosition;
            startX = getPositionX(event);
            cancelAnimationFrame(animationID);
        
            slider.classList.add("grabbing");
        }
        
        function touchMove(event) {
            if (isDragging) {
                if (window.innerWidth < 380 && animationID) return;
        
                const currentX = getPositionX(event);
                const diff = currentX - startX;
                const itemWidth = getItemWidth();
        
                cancelAnimationFrame(animationID);
                animationID = requestAnimationFrame(() => {
                    currentTranslate = -currentPosition * itemWidth + diff;
                    slider.style.transform = `translateX(${currentTranslate}px)`;
        
                    if (window.innerWidth < 380) {
                        setTimeout(() => {
                            animationID = 0;
                        }, 50);
                    }
                });
            }
        }
        
        function touchEnd() {
            if (!isDragging) return;
            isDragging = false;
        
            const isSmallScreen = window.innerWidth < 380;
            const itemWidth = getItemWidth();
            const movedBy = currentTranslate + currentPosition * itemWidth;
        
            const threshold = isSmallScreen ? itemWidth / 2 : itemWidth / 3;
            const pixelThreshold = isSmallScreen ? 150 : 100;
        
            if (movedBy < -threshold || movedBy < -pixelThreshold) {
                currentPosition++;
            } else if (movedBy > threshold || movedBy > pixelThreshold) {
                currentPosition--;
            }
        
            if (isSmallScreen) {
                cancelAnimationFrame(animationID);
                setTimeout(() => {
                    updateSlider();
                }, 50);
            } else {
                updateSlider();
            }
        
            slider.classList.remove("grabbing");
        }
        
        function getPositionX(event) {
            return event.type.includes("mouse") ? event.pageX : event.touches[0].clientX;
        }
        
        // Resize handler
        let resizeTimeout;
        window.addEventListener("resize", () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                const newVisibleItems = getVisibleItemCount();
                if (newVisibleItems !== visibleItems) {
                    visibleItems = newVisibleItems;
                    createDots();
                    updateSlider();
                }
            }, 150);
        });
        
        // Event listeners drag
        slider.addEventListener("mousedown", touchStart);
        slider.addEventListener("touchstart", touchStart);
        
        slider.addEventListener("mousemove", touchMove);
        slider.addEventListener("touchmove", touchMove);
        
        slider.addEventListener("mouseup", touchEnd);
        slider.addEventListener("touchend", touchEnd);
        slider.addEventListener("mouseleave", touchEnd);
        
        slider.addEventListener("contextmenu", e => e.preventDefault());
        
        // Inisialisasi
        createDots();
        slider.style.transition = "none";
        updateSlider();
        setTimeout(() => {
            slider.style.transition = "transform 0.3s ease";
        }, 10);
        
        slider.style.cursor = "grab";
        
    
    // Optimasi video untuk layar kecil
    function optimizeVideosForMobile() {
        const videos = document.querySelectorAll('video');
        const isMobile = window.innerWidth <= 360;
        
        videos.forEach(video => {
            // Ubah kualitas video pada perangkat mobile
            if (isMobile) {
                // Nonaktifkan autoplay pada mobile
                video.autoplay = false;
                
                // Hanya muat video ketika dalam viewport
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                // Jika video terlihat, siapkan untuk diputar
                                entry.target.load();
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });
                    
                    observer.observe(video);
                }
            }
        });
    }
    
    // Panggil fungsi optimasi video
    optimizeVideosForMobile();
    
    // Panggil ulang saat resize window
    window.addEventListener('resize', optimizeVideosForMobile);
});