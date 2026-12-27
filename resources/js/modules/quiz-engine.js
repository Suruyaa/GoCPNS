/**
 * GoCPNS Stage Quiz Engine (Alpine.js + Fetch API + GSAP + Web Audio SFX)
 * Penilaian 100% di server Laravel; penjelasan & kunci jawaban hanya diterima setelah submit.
 */

import { sfx } from './sfx';
import {
  animateQuestionEnter,
  animateCorrectPop,
  animateWrongShake,
  animateComboPulse,
  animateXpCounter,
} from './animations';

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

export function quizEngine(config) {
  const questions = Array.isArray(config.questions) ? config.questions : [];
  const initialAnswers = config.existingAnswers || {};

  // Mulai di soal pertama yang belum dijawab, atau soal terakhir jika semua sudah dijawab
  let startIndex = questions.findIndex((q) => !initialAnswers[q.id]);
  if (startIndex === -1) {
    startIndex = Math.max(0, questions.length - 1);
  }

  return {
    attemptUuid: config.attemptUuid,
    answerUrl: config.answerUrl,
    finishUrl: config.finishUrl,
    resultUrl: config.resultUrl,
    questions,
    currentIndex: startIndex,
    answers: { ...initialAnswers },
    submitting: false,
    finishing: false,
    errorMessage: '',
    combo: Number(config.initialCombo || 0),
    sessionXp: Number(config.initialXp || 0),
    muted: sfx.isMuted(),

    init() {
      this._onKeydown = (event) => this.handleKeydown(event);
      window.addEventListener('keydown', this._onKeydown);
      this.$nextTick(() => {
        animateQuestionEnter(this.$refs.questionCard);
      });
    },

    destroy() {
      if (this._onKeydown) {
        window.removeEventListener('keydown', this._onKeydown);
      }
    },

    get currentQuestion() {
      return this.questions[this.currentIndex] || null;
    },

    get currentAnswer() {
      if (!this.currentQuestion) return null;
      return this.answers[this.currentQuestion.id] || null;
    },

    get isCurrentAnswered() {
      return Boolean(this.currentAnswer);
    },

    get answeredCount() {
      return Object.keys(this.answers).length;
    },

    get progressPercent() {
      if (!this.questions.length) return 0;
      return Math.round((this.answeredCount / this.questions.length) * 100);
    },

    get isLastQuestion() {
      return this.currentIndex >= this.questions.length - 1;
    },

    get allAnswered() {
      return this.questions.length > 0 && this.answeredCount >= this.questions.length;
    },

    get isCurrentPositive() {
      const ans = this.currentAnswer;
      return Boolean(ans && (ans.is_correct || ans.points_awarded >= 4));
    },

    get feedbackHeadline() {
      const q = this.currentQuestion;
      const ans = this.currentAnswer;
      if (!q || !ans) return '';
      if (q.category_slug === 'tkp') {
        return `Poin TKP: +${ans.points_awarded || 0} poin`;
      }
      if (ans.is_correct) {
        return 'Jawaban Tepat! (+5 poin)';
      }
      return `Belum Tepat. Kunci jawaban: ${ans.correct_option || '-'}`;
    },

    get selectedOptionLabel() {
      const ans = this.currentAnswer;
      return `Pilihanmu: ${ans ? ans.selected_option : '-'}`;
    },

    get feedbackDetail() {
      const ans = this.currentAnswer;
      return ans && ans.explanation ? ans.explanation : '';
    },

    toggleSound() {
      this.muted = sfx.toggleMute();
    },

    handleKeydown(event) {
      const tag = (event.target && event.target.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

      const key = event.key.toUpperCase();
      if (['A', 'B', 'C', 'D', 'E'].includes(key) && !this.isCurrentAnswered && !this.submitting) {
        event.preventDefault();
        this.submitOption(key);
        return;
      }

      if (event.key === 'ArrowRight' || (event.key === 'Enter' && this.isCurrentAnswered)) {
        if (!this.isLastQuestion && this.isCurrentAnswered) {
          event.preventDefault();
          this.nextQuestion();
        } else if (this.isLastQuestion && this.allAnswered && !this.finishing) {
          event.preventDefault();
          this.finishQuiz();
        }
      } else if (event.key === 'ArrowLeft' && this.currentIndex > 0) {
        event.preventDefault();
        this.prevQuestion();
      }
    },

    optionStateClass(optionKey) {
      const ans = this.currentAnswer;
      if (!ans) return '';

      const isTkp = this.currentQuestion && this.currentQuestion.category_slug === 'tkp';
      if (isTkp) {
        const scores = ans.tkp_scores || {};
        const maxScore = Math.max(...Object.values(scores).map((v) => Number(v) || 0), 5);
        if (Number(scores[optionKey]) === maxScore) return 'is-correct';
        if (ans.selected_option === optionKey) return 'is-selected';
        return '';
      }

      if (ans.correct_option && optionKey === ans.correct_option) {
        return 'is-correct';
      }
      if (ans.selected_option === optionKey && !ans.is_correct) {
        return 'is-wrong';
      }
      return '';
    },

    tkpOptionScore(optionKey) {
      const ans = this.currentAnswer;
      if (!ans || !ans.tkp_scores) return null;
      const val = ans.tkp_scores[optionKey];
      return val !== undefined && val !== null ? Number(val) : null;
    },

    async submitOption(optionKey) {
      if (!this.currentQuestion || this.isCurrentAnswered || this.submitting) return;

      this.submitting = true;
      this.errorMessage = '';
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
            question_id: this.currentQuestion.id,
            selected_option: optionKey,
          }),
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(data.message || 'Gagal menyimpan jawaban. Periksa koneksi lalu coba lagi.');
        }

        const prevXp = this.sessionXp;
        const points = Number(data.points_awarded ?? 0);
        const isCorrect = Boolean(data.is_correct);
        const nextCombo = Number(data.current_combo ?? data.combo ?? (isCorrect ? this.combo + 1 : 0));
        const xpTotal = data.session_xp !== undefined
          ? Number(data.session_xp)
          : prevXp + Number(data.xp_awarded ?? data.xp_gained ?? (isCorrect ? 15 : 0));

        this.answers[this.currentQuestion.id] = {
          selected_option: optionKey,
          is_correct: isCorrect,
          points_awarded: points,
          correct_option: data.correct_option ?? null,
          tkp_scores: data.tkp_scores ?? null,
          explanation: data.explanation ?? '',
        };

        this.combo = nextCombo;
        this.sessionXp = xpTotal;

        this.$nextTick(() => {
          const btnEl = document.querySelector(`[data-option-key="${optionKey}"]`);
          if (isCorrect || points >= 4) {
            sfx.playCorrect(this.combo);
            animateCorrectPop(btnEl);
            if (this.combo >= 2) {
              animateComboPulse(this.$refs.comboBadge);
            }
          } else {
            sfx.playWrong();
            animateWrongShake(btnEl);
          }

          if (this.$refs.xpCounter && xpTotal !== prevXp) {
            animateXpCounter(this.$refs.xpCounter, prevXp, xpTotal, ' XP');
          }
        });
      } catch (err) {
        this.errorMessage = err.message || 'Terjadi kendala jaringan. Silakan coba lagi.';
      } finally {
        this.submitting = false;
      }
    },

    nextQuestion() {
      if (this.currentIndex < this.questions.length - 1) {
        this.currentIndex += 1;
        this.errorMessage = '';
        this.$nextTick(() => {
          animateQuestionEnter(this.$refs.questionCard);
          window.scrollTo({ top: 0, behavior: 'smooth' });
        });
      }
    },

    prevQuestion() {
      if (this.currentIndex > 0) {
        this.currentIndex -= 1;
        this.errorMessage = '';
        this.$nextTick(() => {
          animateQuestionEnter(this.$refs.questionCard);
        });
      }
    },

    jumpTo(index) {
      if (index < 0 || index >= this.questions.length) return;
      this.currentIndex = index;
      this.errorMessage = '';
      this.$nextTick(() => {
        animateQuestionEnter(this.$refs.questionCard);
      });
    },

    async finishQuiz() {
      if (this.finishing) return;
      this.finishing = true;
      this.errorMessage = '';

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
          body: JSON.stringify({}),
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(data.message || 'Gagal menyelesaikan sesi latihan.');
        }

        sfx.playFanfare();
        const target = data.redirect_url || this.resultUrl;
        window.location.href = target;
      } catch (err) {
        this.errorMessage = err.message || 'Gagal mengirim hasil sesi. Coba lagi.';
        this.finishing = false;
      }
    },
  };
}
