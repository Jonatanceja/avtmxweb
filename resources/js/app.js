import './bootstrap';
import { initTheme } from './theme';
import { initAnimations } from './animations';
import { initLightbox } from './lightbox';

// Theme runs immediately so there is no flash of the wrong palette.
initTheme();

document.addEventListener('DOMContentLoaded', () => {
    initAnimations();
    initLightbox();
});
