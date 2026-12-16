import './bootstrap';
import '@fontsource-variable/manrope';
import '@phosphor-icons/web/regular';
import '@phosphor-icons/web/fill';
import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import registerCart from './cart';
import registerComponents from './components';
import { initHeroPour, initTagline, initReveals, initScrollSpy, initProgress, initParallax, initCounters } from './landing';

gsap.registerPlugin(ScrollTrigger);

window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

registerCart(Alpine);
registerComponents(Alpine);
Alpine.start();

const boot = () => {
    initHeroPour(gsap);
    initTagline();
    initReveals();
    initScrollSpy();
    initProgress(gsap);
    initParallax(gsap);
    initCounters();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}

window.addEventListener('load', () => ScrollTrigger.refresh());
