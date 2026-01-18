// video-control.js

document.addEventListener("DOMContentLoaded", () => {
    const video = document.getElementById('floatingVideo');
    const control = document.getElementById('videoControl');

    if (!video || !control) return; // sécurité : si les éléments n'existent pas

    const icon = control.querySelector('i');

    control.addEventListener('click', () => {
        video.muted = !video.muted;

        if (video.muted) {
            icon.classList.remove('fa-volume-up');
            icon.classList.add('fa-volume-mute');
        } else {
            icon.classList.remove('fa-volume-mute');
            icon.classList.add('fa-volume-up');
        }
    });
});
