/**
 * ==========================================
 * WEDDING CONNECT - APP JS
 * Cristina Gallo Wedding Planner
 * ==========================================
 */

document.addEventListener('DOMContentLoaded', () => {

    /* ===== 1. AOS ===== */
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 80
        });
    }

    /* ===== 2. Navbar sombra ===== */
    const nav = document.getElementById('mainNav');
    if (nav) {
        const onScrollNav = () => nav.classList.toggle('scrolled', window.scrollY > 50);
        window.addEventListener('scroll', onScrollNav, { passive: true });
        onScrollNav();
    }

    /* ===== 3. Cerrar menú móvil ===== */
    const navCollapse = document.getElementById('navbarNav');
    if (navCollapse && typeof bootstrap !== 'undefined') {
        const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapse, { toggle: false });
        navCollapse.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992 && navCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            });
        });
    }

    /* ===== 4. Back to top ===== */
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        const toggleBackToTop = () => backToTop.classList.toggle('show', window.scrollY > 400);
        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ===== 5. Smooth scroll anclas ===== */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /* ===== 6. Galería: filtros ===== */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (filterBtns.length && galleryItems.length) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;

                galleryItems.forEach(item => {
                    const match = filter === 'all' || item.dataset.category === filter;
                    if (match) {
                        item.classList.remove('hidden');
                        item.style.animation = 'none';
                        void item.offsetWidth;
                        item.style.animation = 'fadeInSoft 0.5s ease forwards';
                    } else {
                        item.classList.add('hidden');
                    }
                });
            });
        });
    }

    /* ===== 7. Modal zoom ===== */
    const modal = document.getElementById('gallery-modal');
    const modalImg = document.getElementById('modal-image');
    const modalCaption = document.getElementById('modal-caption');
    const zoomBtns = document.querySelectorAll('.gallery-zoom');
    const closeBtn = document.querySelector('.modal-close');
    const prevBtn = document.querySelector('.modal-prev');
    const nextBtn = document.querySelector('.modal-next');

    if (modal && zoomBtns.length) {
        let currentIndex = 0;
        let visibleBtns = [];

        const updateVisible = () => {
            visibleBtns = Array.from(zoomBtns).filter(btn => {
                const item = btn.closest('.gallery-item');
                return item && !item.classList.contains('hidden');
            });
        };

        const openModal = (index) => {
            updateVisible();
            if (!visibleBtns[index]) return;
            currentIndex = index;
            const btn = visibleBtns[index];
            modal.classList.add('active');
            modalImg.src = btn.dataset.img;
            modalCaption.innerHTML = `<h3>${btn.dataset.title || ''}</h3><p>${btn.dataset.desc || ''}</p>`;
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        };

        const showPrev = () => {
            updateVisible();
            currentIndex = (currentIndex - 1 + visibleBtns.length) % visibleBtns.length;
            openModal(currentIndex);
        };

        const showNext = () => {
            updateVisible();
            currentIndex = (currentIndex + 1) % visibleBtns.length;
            openModal(currentIndex);
        };

        zoomBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                updateVisible();
                const idx = visibleBtns.indexOf(btn);
                if (idx !== -1) openModal(idx);
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
        if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); showPrev(); });
        if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); showNext(); });

        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('active')) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowLeft') showPrev();
            if (e.key === 'ArrowRight') showNext();
        });
    }

});