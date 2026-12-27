/**
 * GoCPNS Web Audio API Synthesizer SFX
 * Ringan tanpa file audio eksternal, dengan toggle mute tersimpan di localStorage.
 */

const STORAGE_KEY = 'gocpns_sfx_muted';

class SoundEngine {
  constructor() {
    this.ctx = null;
    this.muted = this._readMuteState();
  }

  _readMuteState() {
    try {
      return window.localStorage.getItem(STORAGE_KEY) === '1';
    } catch {
      return false;
    }
  }

  _ensureContext() {
    if (this.muted) return null;
    if (typeof window === 'undefined') return null;
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return null;
    if (!this.ctx) {
      this.ctx = new AudioCtx();
    }
    if (this.ctx.state === 'suspended') {
      this.ctx.resume().catch(() => {});
    }
    return this.ctx;
  }

  isMuted() {
    return this.muted;
  }

  toggleMute() {
    this.muted = !this.muted;
    try {
      window.localStorage.setItem(STORAGE_KEY, this.muted ? '1' : '0');
    } catch {
      // Abaikan jika storage diblokir browser
    }
    if (!this.muted) {
      this.playSelect();
    }
    return this.muted;
  }

  _tone(freq, duration, type = 'sine', gainValue = 0.08, delay = 0) {
    const ctx = this._ensureContext();
    if (!ctx) return;

    const now = ctx.currentTime + delay;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();

    osc.type = type;
    osc.frequency.setValueAtTime(freq, now);

    gain.gain.setValueAtTime(0.0001, now);
    gain.gain.exponentialRampToValueAtTime(gainValue, now + 0.015);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

    osc.connect(gain);
    gain.connect(ctx.destination);

    osc.start(now);
    osc.stop(now + duration + 0.02);
  }

  playSelect() {
    this._tone(440, 0.07, 'triangle', 0.05);
  }

  playCorrect(combo = 1) {
    const pitchBoost = Math.min(Math.max(combo - 1, 0), 6) * 35;
    this._tone(523.25 + pitchBoost, 0.12, 'triangle', 0.08, 0);
    this._tone(659.25 + pitchBoost, 0.16, 'triangle', 0.09, 0.07);
  }

  playWrong() {
    this._tone(210, 0.13, 'sawtooth', 0.045, 0);
    this._tone(165, 0.18, 'sawtooth', 0.04, 0.09);
  }

  playWarning() {
    this._tone(587.33, 0.11, 'sine', 0.06, 0);
    this._tone(587.33, 0.11, 'sine', 0.06, 0.16);
  }

  playFanfare() {
    this._tone(523.25, 0.12, 'triangle', 0.08, 0);
    this._tone(659.25, 0.12, 'triangle', 0.08, 0.1);
    this._tone(783.99, 0.14, 'triangle', 0.09, 0.2);
    this._tone(1046.5, 0.28, 'triangle', 0.1, 0.31);
  }
}

export const sfx = new SoundEngine();
