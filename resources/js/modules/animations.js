/**
 * GoCPNS GSAP + ScrollTrigger Motion Module (Dial MOTION 3)
 * Seluruh animasi berjalan di compositor GPU (transform & opacity),
 * hormati prefers-reduced-motion: reduce, dan tidak menyembunyikan konten SSR tanpa JS.
 */

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const idFormatter = new Intl.NumberFormat('id-ID');

export function prefersReducedMotion() {
  if (typeof window === 'undefined' || !window.matchMedia) {
    return false;
  }
  return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function formatNumber(value, formatMode) {
  const rounded = Math.round(Number(value) || 0);
  if (formatMode === 'raw') {
    return String(rounded);
  }
  return idFormatter.format(rounded);
}

function isAboveFold(el) {
  if (!el || typeof window === 'undefined') return true;
  const rect = el.getBoundingClientRect();
  return rect.top < window.innerHeight * 0.92;
}

export function animateQuestionEnter(el) {
  if (!el || prefersReducedMotion()) return;
  gsap.fromTo(
    el,
    { x: 24, opacity: 0 },
    { x: 0, opacity: 1, duration: 0.24, ease: 'power2.out', clearProps: 'transform,opacity' }
  );
}

export function animateCorrectPop(el) {
  if (!el || prefersReducedMotion()) return;
  gsap.fromTo(
    el,
    { scale: 1 },
    { scale: 1.025, duration: 0.12, yoyo: true, repeat: 1, ease: 'power2.out', clearProps: 'transform' }
  );
}

export function animateWrongShake(el) {
  if (!el || prefersReducedMotion()) return;
  gsap.fromTo(
    el,
    { x: 0 },
    {
      keyframes: [
        { x: -6, duration: 0.055 },
        { x: 6, duration: 0.055 },
        { x: -4, duration: 0.05 },
        { x: 4, duration: 0.05 },
        { x: 0, duration: 0.045 },
      ],
      ease: 'power1.inOut',
      clearProps: 'transform',
    }
  );
}

export function animateComboPulse(el) {
  if (!el || prefersReducedMotion()) return;
  gsap.fromTo(
    el,
    { scale: 0.92 },
    { scale: 1.12, duration: 0.16, yoyo: true, repeat: 1, ease: 'back.out(2)', clearProps: 'transform' }
  );
}

export function animateXpCounter(el, fromValue, toValue, suffix = ' XP', prefix = '') {
  if (!el) return;
  const target = Number(toValue) || 0;
  if (prefersReducedMotion()) {
    el.textContent = `${prefix}${formatNumber(target, 'id')}${suffix}`;
    return;
  }
  const obj = { val: Number(fromValue) || 0 };
  gsap.to(obj, {
    val: target,
    duration: 0.65,
    ease: 'power2.out',
    onUpdate: () => {
      el.textContent = `${prefix}${formatNumber(obj.val, 'id')}${suffix}`;
    },
  });
}

export function animateModalReveal(el) {
  if (!el || prefersReducedMotion()) return;
  gsap.fromTo(
    el,
    { y: 14, scale: 0.97, opacity: 0 },
    { y: 0, scale: 1, opacity: 1, duration: 0.22, ease: 'power2.out', clearProps: 'transform,opacity' }
  );
}

/**
 * Hero Opening Choreography: staggered GPU transform+opacity entrance via Timeline.
 */
export function initHeroEntrance() {
  if (prefersReducedMotion()) return;
  const targets = document.querySelectorAll('[data-hero-stagger], [data-gsap-hero]');
  if (!targets.length) return;

  const tl = gsap.timeline({
    defaults: { duration: 0.56, ease: 'power3.out' },
  });

  tl.fromTo(
    targets,
    { y: 22, opacity: 0 },
    { y: 0, opacity: 1, stagger: 0.08, clearProps: 'transform,opacity' }
  );
}

/**
 * Animated Number & XP Count-Up on Website Open (above-the-fold immediate, below-the-fold ScrollTrigger once).
 */
export function initCountUpCounters() {
  const nodes = document.querySelectorAll('[data-count-up], [data-gsap-counter]');
  if (!nodes.length) return;

  const reduced = prefersReducedMotion();

  nodes.forEach((node) => {
    const rawTarget = node.dataset.countUp ?? node.dataset.gsapCounter ?? '0';
    const target = Number(rawTarget);
    if (!Number.isFinite(target)) return;

    const prefix = node.dataset.countPrefix ?? '';
    const suffix = node.dataset.countSuffix ?? node.dataset.gsapSuffix ?? '';
    const formatMode = node.dataset.countFormat ?? 'id';

    if (reduced || target === 0) {
      node.textContent = `${prefix}${formatNumber(target, formatMode)}${suffix}`;
      return;
    }

    const startTween = () => {
      const state = { val: 0 };
      gsap.to(state, {
        val: target,
        duration: 1.05,
        ease: 'power2.out',
        onUpdate: () => {
          node.textContent = `${prefix}${formatNumber(state.val, formatMode)}${suffix}`;
        },
        onComplete: () => {
          node.textContent = `${prefix}${formatNumber(target, formatMode)}${suffix}`;
        },
      });
    };

    if (isAboveFold(node)) {
      node.textContent = `${prefix}0${suffix}`;
      gsap.delayedCall(0.16, startTween);
    } else {
      ScrollTrigger.create({
        trigger: node,
        start: 'top 88%',
        once: true,
        onEnter: () => {
          node.textContent = `${prefix}0${suffix}`;
          startTween();
        },
      });
    }
  });
}

/**
 * GPU-composited XP Progress Bar Fill (scaleX 0 -> 1 on target width element).
 */
export function initXpBars() {
  if (prefersReducedMotion()) return;
  const bars = document.querySelectorAll('[data-xp-bar]');
  if (!bars.length) return;

  bars.forEach((bar) => {
    const playFill = () => {
      gsap.fromTo(
        bar,
        { scaleX: 0, transformOrigin: 'left center' },
        { scaleX: 1, duration: 1.1, ease: 'power2.out', clearProps: 'transform' }
      );
    };

    if (isAboveFold(bar)) {
      gsap.delayedCall(0.18, playFill);
    } else {
      ScrollTrigger.create({
        trigger: bar,
        start: 'top 90%',
        once: true,
        onEnter: playFill,
      });
    }
  });
}

/**
 * Purposeful Ambient Floating on Focal Game Emblems Only (auto-pauses offscreen for 60fps battery).
 */
export function initFloatingAccents() {
  if (prefersReducedMotion()) return;
  const floaters = document.querySelectorAll('[data-float]');
  if (!floaters.length) return;

  const activeTweens = [];

  floaters.forEach((el) => {
    const dist = Number(el.dataset.floatDistance || 6);
    const duration = Number(el.dataset.floatDuration || 3.4);
    const delay = Number(el.dataset.floatDelay || 0);

    const tween = gsap.fromTo(
      el,
      { y: -dist },
      {
        y: dist,
        duration,
        delay,
        ease: 'sine.inOut',
        yoyo: true,
        repeat: -1,
        paused: true,
      }
    );

    activeTweens.push(tween);

    ScrollTrigger.create({
      trigger: el,
      start: 'top bottom',
      end: 'bottom top',
      onEnter: () => tween.play(),
      onLeave: () => tween.pause(),
      onEnterBack: () => tween.play(),
      onLeaveBack: () => tween.pause(),
    });

    if (isAboveFold(el)) {
      tween.play();
    }
  });

  document.addEventListener('visibilitychange', () => {
    activeTweens.forEach((t) => {
      if (document.hidden) {
        t.pause();
      } else {
        t.play();
      }
    });
  });
}

/**
 * Smooth Scroll-Reveals for Sections & Staggered Card Grids (once: true, GPU transform+opacity).
 */
export function initScrollReveals() {
  if (prefersReducedMotion()) return;

  const singles = document.querySelectorAll('[data-reveal]');
  singles.forEach((el) => {
    if (isAboveFold(el)) return;
    gsap.fromTo(
      el,
      { y: 24, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.55,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          once: true,
        },
      }
    );
  });

  const groups = document.querySelectorAll('[data-reveal-group]');
  groups.forEach((group) => {
    const items = group.querySelectorAll(':scope > [data-reveal-item], :scope > article, :scope > div');
    if (!items.length || isAboveFold(group)) return;

    gsap.fromTo(
      items,
      { y: 24, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.55,
        stagger: 0.06,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: {
          trigger: group,
          start: 'top 86%',
          once: true,
        },
      }
    );
  });
}

/**
 * Lightweight GPU Top Reading/Scroll Progress Bar (scaleX driven by ScrollTrigger).
 */
export function initReadingProgress() {
  const bar = document.querySelector('[data-reading-progress]');
  if (!bar) return;

  if (prefersReducedMotion()) {
    bar.style.display = 'none';
    return;
  }

  gsap.fromTo(
    bar,
    { scaleX: 0, transformOrigin: 'left center' },
    {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: document.documentElement,
        start: 'top top',
        end: 'bottom bottom',
        scrub: 0.25,
      },
    }
  );
}

/**
 * Stage/Tryout Result Star Celebration.
 */
export function initResultCelebration() {
  const starNodes = document.querySelectorAll('[data-gsap-star="earned"]');
  if (!starNodes.length || prefersReducedMotion()) return;

  gsap.fromTo(
    starNodes,
    { scale: 0.4, opacity: 0, rotate: -14 },
    {
      scale: 1,
      opacity: 1,
      rotate: 0,
      duration: 0.38,
      stagger: 0.11,
      ease: 'back.out(2.2)',
      clearProps: 'transform,opacity',
    }
  );
}

/**
 * Single bootstrapper invoked on DOMContentLoaded.
 */
export function initPageAnimations() {
  initHeroEntrance();
  initCountUpCounters();
  initXpBars();
  initFloatingAccents();
  initScrollReveals();
  initReadingProgress();
  initResultCelebration();
}
