/**
 * GoCPNS Tryout CAT BKN 110-Soal Engine
 * Timer tersinkron server, shortcut keyboard (A-E, Panah Kiri/Kanan, R ragu-ragu),
 * bottom-sheet navigasi mobile, dan auto-finish saat waktu habis.
 */

import { sfx } from './sfx';
import { animateQuestionEnter, animateModalReveal } from './animations';

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

export function tryoutEngine(config) {
  const questions = Array.isArray(config.questions) ? config.questions : [];
  const initialAnswers = config.existingAnswers || {};
  const initialFlags = config.existingFlags || {};

  // Sinkronisasi sisa waktu dengan batas server
  const serverRemaining = Math.max(0, Number(config.remainingSeconds ?? 6000));
  const deadlineMs = Date.now() + serverRemaining * 1000;

  return {
    attemptUuid: config.attemptUuid,
    answerUrl: config.answerUrl,
    flagUrl: config.flagUrl,
    finishUrl: config.finishUrl,
    resultUrl: config.resultUrl,
    questions,
    currentIndex: 0,
    answers: { ...initialAnswers },
    flags: { ...initialFlags },
    remainingSeconds: serverRemaining,
    deadlineMs,
    timerHandle: null,
    warnedTenMin: false,
    warnedFiveMin: false,
    saving: false,
    finishing: false,
    errorMessage: '',
    showNavDrawer: false,
    showFinishModal: false,
    activeFilter: 'all',
    muted: sfx.isMuted(),

    init() {
      this._onKeydown = (event) => this.handleKeydown(event);
      window.addEventListener('keydown', this._onKeydown);

      this.timerHandle = window.setInterval(() => {
        const secs = Math.max(0, Math.floor((this.deadlineMs - Date.now()) / 1000));
        this.remainingSeconds = secs;

        if (secs <= 600 && secs > 300 && !this.warnedTenMin) {
          this.warnedTenMin = true;
          sfx.playWarning();
        }
        if (secs <= 300 && secs > 0 && !this.warnedFiveMin) {
          this.warnedFiveMin = true;
          sfx.playWarning();
        }
        if (secs <= 0) {
          this.clearTimer();
          this.confirmFinish(true);
        }
      }, 1000);

      this.$nextTick(() => {
        animateQuestionEnter(this.$refs.questionPanel);
      });
    },

    destroy() {
      this.clearTimer();
      if (this._onKeydown) {
        window.removeEventListener('keydown', this._onKeydown);
      }
    },

    clearTimer() {
      if (this.timerHandle) {
        window.clearInterval(this.timerHandle);
        this.timerHandle = null;
      }
    },

    get currentQuestion() {
      return this.questions[this.currentIndex] || null;
    },

    get currentSelection() {
      if (!this.currentQuestion) return null;
      return this.answers[this.currentQuestion.id] || null;
    },

    get isCurrentFlagged() {
      if (!this.currentQuestion) return false;
      return Boolean(this.flags[this.currentQuestion.id]);
    },

    get answeredCount() {
      return Object.values(this.answers).filter(Boolean).length;
    },

    get flaggedCount() {
      return Object.values(this.flags).filter(Boolean).length;
    },

    get unansweredCount() {
      return Math.max(0, this.questions.length - this.answeredCount);
    },

    get categoryStats() {
      const buckets = {
        twk: { label: 'TWK', total: 0, answered: 0, min: 65 },
        tiu: { label: 'TIU', total: 0, answered: 0, min: 80 },
        tkp: { label: 'TKP', total: 0, answered: 0, min: 166 },
      };
      this.questions.forEach((q) => {
        const slug = q.category_slug;
        if (buckets[slug]) {
          buckets[slug].total += 1;
          if (this.answers[q.id]) {
            buckets[slug].answered += 1;
          }
        }
      });
      return buckets;
    },

    get formattedTimer() {
      const total = Math.max(0, this.remainingSeconds);
      const mins = Math.floor(total / 60);
      const secs = total % 60;
      return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    },

    get timerUrgencyClass() {
      if (this.remainingSeconds <= 300) {
        return 'bg-[#FCECEC] border-[#C22A2A] text-[#921D1D]';
      }
      if (this.remainingSeconds <= 600) {
        return 'bg-[#FDF5DF] border-[#D99B16] text-[#162231]';
      }
      return 'bg-[#FFFFFF] border-[#D4DCE6] text-[#162231]';
    },

    get filteredIndexes() {
      return this.questions
        .map((q, idx) => ({ q, idx }))
        .filter(({ q }) => {
          if (this.activeFilter === 'all') return true;
          if (this.activeFilter === 'unanswered') return !this.answers[q.id];
          if (this.activeFilter === 'flagged') return Boolean(this.flags[q.id]);
          return q.category_slug === this.activeFilter;
        });
    },

    toggleSound() {
      this.muted = sfx.toggleMute();
    },

    openNavDrawer() {
      this.showNavDrawer = true;
      this.$nextTick(() => {
        animateModalReveal(this.$refs.navDrawerPanel);
      });
    },

    closeNavDrawer() {
      this.showNavDrawer = false;
    },

    openFinishModal() {
      this.showFinishModal = true;
      this.$nextTick(() => {
        animateModalReveal(this.$refs.finishModalPanel);
      });
    },

    closeFinishModal() {
      if (!this.finishing) {
        this.showFinishModal = false;
      }
    },

    handleKeydown(event) {
      if (event.key === 'Escape') {
        if (this.showFinishModal) {
          this.closeFinishModal();
          return;
        }
        if (this.showNavDrawer) {
          this.closeNavDrawer();
          return;
        }
      }

      if (this.showFinishModal) return;

      const tag = (event.target && event.target.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

      const upper = event.key.toUpperCase();
      if (['A', 'B', 'C', 'D', 'E'].includes(upper)) {
        event.preventDefault();
        this.selectOption(upper);
      } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        this.nextQuestion();
      } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        this.prevQuestion();
      } else if (upper === 'R') {
        event.preventDefault();
        this.toggleFlag();
      }
    },

    cellClass(questionId, index) {
      const classes = [];
      if (this.flags[questionId]) {
        classes.push('is-flagged');
      } else if (this.answers[questionId]) {
        classes.push('is-answered');
      }
      if (index === this.currentIndex) {
        classes.push('is-active');
      }
      return classes.join(' ');
    },

    async selectOption(optionKey) {
      if (!this.currentQuestion || this.finishing) return;

      const qId = this.currentQuestion.id;
      const previous = this.answers[qId] || null;
      this.answers[qId] = optionKey;
      this.errorMessage = '';
      this.saving = true;
      sfx.playSelect();

      try {
        const res = await fetch(this.answerUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: JSON.stringify({
            question_id: qId,
            selected_option: optionKey,
          }),
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          if (res.status === 410 || data.expired) {
            this.clearTimer();
            window.location.href = data.redirect_url || this.resultUrl;
            return;
          }
          throw new Error(data.message || 'Gagal menyimpan pilihan jawaban.');
        }
      } catch (err) {
        this.answers[qId] = previous;
        this.errorMessage = err.message || 'Koneksi terputus saat menyimpan jawaban. Coba klik lagi.';
      } finally {
        this.saving = false;
      }
    },

    async toggleFlag() {
      if (!this.currentQuestion || this.finishing) return;

      const qId = this.currentQuestion.id;
      const nextState = !this.flags[qId];
      this.flags[qId] = nextState;
      this.errorMessage = '';
      sfx.playSelect();

      try {
        const res = await fetch(this.flagUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: JSON.stringify({
            question_id: qId,
            is_flagged: nextState,
          }),
        });

        if (!res.ok) {
          const data = await res.json().catch(() => ({}));
          throw new Error(data.message || 'Gagal memperbarui tanda ragu-ragu.');
        }
      } catch (err) {
        this.flags[qId] = !nextState;
        this.errorMessage = err.message || 'Gagal menyimpan tanda ragu-ragu.';
      }
    },

    jumpTo(index) {
      if (index < 0 || index >= this.questions.length) return;
      this.currentIndex = index;
      this.showNavDrawer = false;
      this.errorMessage = '';
      this.$nextTick(() => {
        animateQuestionEnter(this.$refs.questionPanel);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    },

    nextQuestion() {
      if (this.currentIndex < this.questions.length - 1) {
        this.jumpTo(this.currentIndex + 1);
      }
    },

    prevQuestion() {
      if (this.currentIndex > 0) {
        this.jumpTo(this.currentIndex - 1);
      }
    },

    async confirmFinish(isAutoTimeout = false) {
      if (this.finishing) return;
      this.finishing = true;
      this.errorMessage = '';
      this.clearTimer();

      try {
        const res = await fetch(this.finishUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: JSON.stringify({ auto_timeout: Boolean(isAutoTimeout) }),
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(data.message || 'Gagal menyelesaikan Tryout CAT.');
        }

        sfx.playFanfare();
        window.location.href = data.redirect_url || this.resultUrl;
      } catch (err) {
        this.errorMessage = err.message || 'Gagal mengirim lembar jawaban. Silakan klik tombol Selesai sekali lagi.';
        this.finishing = false;
      }
    },
  };
}
