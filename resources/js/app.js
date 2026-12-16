const mobileMenu = document.querySelector('[data-site-menu]');

mobileMenu?.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
        mobileMenu.open = false;
    }
});

const videoLink = document.querySelector('[data-video-open]');
const videoDialog = document.querySelector('[data-video-dialog]');

if (videoLink && videoDialog?.showModal) {
    const video = videoDialog.querySelector('video');

    videoLink.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        event.preventDefault();
        videoDialog.showModal();
        video.play().catch(() => {
            // The native controls remain available when playback is blocked.
        });
    });

    videoDialog.addEventListener('close', () => video.pause());
}

