import '@fontsource/volkhov/latin-700.css';
import '@fontsource/lato/latin-400.css';
import '@fontsource/lato/latin-700.css';
import '@fontsource/spline-sans-mono/latin-500.css';
import '@fontsource/material-symbols-outlined/latin-400.css';

import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('heroSlider', (slideCount = 1, interval = 7000) => ({
    current: 0,
    count: slideCount,
    timer: null,
    paused: false,

    init() {
        this.start();
    },

    start() {
        if (this.count <= 1) {
            return;
        }

        this.stop();
        this.timer = setInterval(() => {
            if (!this.paused) {
                this.next();
            }
        }, interval);
    },

    stop() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },

    goTo(index) {
        this.current = (index + this.count) % this.count;
    },

    next() {
        this.goTo(this.current + 1);
    },

    prev() {
        this.goTo(this.current - 1);
    },

    pause() {
        this.paused = true;
    },

    resume() {
        this.paused = false;
    },

    destroy() {
        this.stop();
    },
}));

window.Alpine = Alpine;
Alpine.start();
