const mobileMenu = document.querySelector('[data-site-menu]');

mobileMenu?.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
        mobileMenu.open = false;
    }
});

const heroVideo = document.querySelector('[data-hero-video]');
const videoControls = document.querySelector('[data-hero-video-controls]');

if (heroVideo && videoControls) {
    const playbackButton = videoControls.querySelector('[data-hero-playback]');
    const soundButton = videoControls.querySelector('[data-hero-sound]');
    const playbackLabel = playbackButton.querySelector('[data-control-label]');
    const soundLabel = soundButton.querySelector('[data-control-label]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function updateVideoControls() {
        playbackButton.toggleAttribute('data-playing', !heroVideo.paused);
        playbackLabel.textContent = heroVideo.paused ? 'Play video' : 'Pause video';
        soundLabel.textContent = heroVideo.muted ? 'Turn sound on' : 'Mute sound';
    }

    function playHeroVideo() {
        if (!heroVideo.hasAttribute('src')) {
            heroVideo.src = heroVideo.dataset.heroVideo;
        }

        heroVideo.play().catch(updateVideoControls);
    }

    playbackButton.addEventListener('click', () => {
        if (heroVideo.paused) {
            playHeroVideo();
        } else {
            heroVideo.pause();
        }
    });
    soundButton.addEventListener('click', () => {
        heroVideo.muted = !heroVideo.muted;

        if (!heroVideo.muted && heroVideo.paused) {
            playHeroVideo();
        }
    });

    for (const event of ['play', 'pause', 'volumechange']) {
        heroVideo.addEventListener(event, updateVideoControls);
    }

    reducedMotion.addEventListener('change', (event) => {
        if (event.matches) {
            heroVideo.pause();
        }
    });

    videoControls.hidden = false;
    updateVideoControls();

    if (!reducedMotion.matches) {
        playHeroVideo();
    }
}

