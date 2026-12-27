/**
 * GoCPNS Frontend Entry Point
 * Memuat Alpine.js, modul mesin kuis/tryout, kalkulator passing grade, dan GSAP ScrollTrigger.
 */

import Alpine from 'alpinejs';
import { quizEngine } from './modules/quiz-engine';
import { tryoutEngine } from './modules/tryout-engine';
import { passingGradeCalculator } from './modules/passing-grade-calc';
import { initPageAnimations } from './modules/animations';
import { sfx } from './modules/sfx';

window.Alpine = Alpine;
window.goCpnsSfx = sfx;

Alpine.data('quizEngine', quizEngine);
Alpine.data('tryoutEngine', tryoutEngine);
Alpine.data('passingGradeCalculator', passingGradeCalculator);

// Reusable Accordion / FAQ component with keyboard & Escape support
Alpine.data('faqAccordion', (defaultOpen = 0) => ({
  openIndex: defaultOpen,
  toggle(index) {
    this.openIndex = this.openIndex === index ? null : index;
  },
}));

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
  initPageAnimations();
});
