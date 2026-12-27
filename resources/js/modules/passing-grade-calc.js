/**
 * Kalkulator Interaktif Ambang Batas (Passing Grade) SKD CPNS BKN
 * Mendukung jalur Umum, Cumlaude, Diaspora, Penyandang Disabilitas, dan Putra/Putri Papua.
 */

const PATHWAYS = {
  umum: {
    label: 'Formasi Umum',
    mode: 'per_subtest',
    twk: 65,
    tiu: 80,
    tkp: 166,
    totalMin: 311,
    note: 'Wajib memenuhi nilai ambang batas pada ketiga subtes secara bersamaan (TWK 65, TIU 80, TKP 166).',
  },
  cumlaude: {
    label: 'Lulusan Terbaik (Cumlaude)',
    mode: 'total_and_tiu',
    twk: null,
    tiu: 85,
    tkp: null,
    totalMin: 311,
    note: 'Total SKD minimal 311 dengan nilai TIU minimal 85.',
  },
  diaspora: {
    label: 'Diaspora',
    mode: 'total_and_tiu',
    twk: null,
    tiu: 85,
    tkp: null,
    totalMin: 311,
    note: 'Total SKD minimal 311 dengan nilai TIU minimal 85.',
  },
  disabilitas: {
    label: 'Penyandang Disabilitas',
    mode: 'total_and_tiu',
    twk: null,
    tiu: 60,
    tkp: null,
    totalMin: 286,
    note: 'Total SKD minimal 286 dengan nilai TIU minimal 60.',
  },
  papua: {
    label: 'Putra/Putri Papua',
    mode: 'total_and_tiu',
    twk: null,
    tiu: 60,
    tkp: null,
    totalMin: 286,
    note: 'Total SKD minimal 286 dengan nilai TIU minimal 60.',
  },
};

export function passingGradeCalculator() {
  return {
    pathwayKey: 'umum',
    twk: 85,
    tiu: 105,
    tkp: 178,
    pathways: PATHWAYS,

    get pathway() {
      return this.pathways[this.pathwayKey] || this.pathways.umum;
    },

    get clampedTwk() {
      return Math.min(150, Math.max(0, Number(this.twk) || 0));
    },

    get clampedTiu() {
      return Math.min(175, Math.max(0, Number(this.tiu) || 0));
    },

    get clampedTkp() {
      return Math.min(225, Math.max(0, Number(this.tkp) || 0));
    },

    get totalScore() {
      return this.clampedTwk + this.clampedTiu + this.clampedTkp;
    },

    get twkPassed() {
      if (this.pathway.twk === null) return true;
      return this.clampedTwk >= this.pathway.twk;
    },

    get tiuPassed() {
      return this.clampedTiu >= this.pathway.tiu;
    },

    get tkpPassed() {
      if (this.pathway.tkp === null) return true;
      return this.clampedTkp >= this.pathway.tkp;
    },

    get totalPassed() {
      return this.totalScore >= this.pathway.totalMin;
    },

    get isPassed() {
      if (this.pathway.mode === 'per_subtest') {
        return this.twkPassed && this.tiuPassed && this.tkpPassed;
      }
      return this.tiuPassed && this.totalPassed;
    },

    get statusTitle() {
      return this.isPassed ? 'MEMENUHI AMBANG BATAS BKN' : 'BELUM MEMENUHI AMBANG BATAS';
    },

    get statusSummary() {
      if (this.isPassed) {
        return `Skor total ${this.totalScore} dari 550 sudah memenuhi syarat kelulusan SKD jalur ${this.pathway.label}.`;
      }
      const gaps = [];
      if (this.pathway.twk !== null && !this.twkPassed) {
        gaps.push(`TWK kurang ${this.pathway.twk - this.clampedTwk} poin`);
      }
      if (!this.tiuPassed) {
        gaps.push(`TIU kurang ${this.pathway.tiu - this.clampedTiu} poin`);
      }
      if (this.pathway.tkp !== null && !this.tkpPassed) {
        gaps.push(`TKP kurang ${this.pathway.tkp - this.clampedTkp} poin`);
      }
      if (this.pathway.mode === 'total_and_tiu' && !this.totalPassed) {
        gaps.push(`Total skor kurang ${this.pathway.totalMin - this.totalScore} poin`);
      }
      return `Masih perlu perbaikan: ${gaps.join(', ')}.`;
    },

    deltaLabel(score, min) {
      if (min === null) return 'Tidak ada batas khusus';
      const diff = score - min;
      if (diff >= 0) return `Surplus +${diff} poin`;
      return `Kurang ${Math.abs(diff)} poin`;
    },

    applyPreset(name) {
      if (name === 'batas_aman') {
        this.pathwayKey = 'umum';
        this.twk = 70;
        this.tiu = 85;
        this.tkp = 170;
      } else if (name === 'kompetitif') {
        this.pathwayKey = 'umum';
        this.twk = 110;
        this.tiu = 135;
        this.tkp = 196;
      } else if (name === 'gagal_satu') {
        this.pathwayKey = 'umum';
        this.twk = 115;
        this.tiu = 75;
        this.tkp = 195;
      }
    },
  };
}
