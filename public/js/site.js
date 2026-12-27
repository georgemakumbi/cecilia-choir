document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const navigation = document.querySelector('#primary-navigation');

    if (toggle && navigation) {
        toggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        });
    }

    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImg = document.getElementById('gallery-lightbox-img');
    const lightboxCaption = document.getElementById('gallery-lightbox-caption');
    const lightboxClose = document.getElementById('gallery-lightbox-close');

    if (lightbox && lightboxImg && lightboxCaption && typeof lightbox.showModal === 'function') {
        document.querySelectorAll('[data-lightbox-src]').forEach((img) => {
            img.addEventListener('click', () => {
                lightboxImg.src = img.dataset.lightboxSrc || '';
                lightboxImg.alt = img.alt || '';
                lightboxCaption.textContent = img.dataset.lightboxCaption || '';
                lightbox.showModal();
            });
        });

        lightboxClose?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });
    }
});
