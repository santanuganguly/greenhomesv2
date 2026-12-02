// Local Theme Color & Opacity Toggle Bar
(function () {
  'use strict';

  const STORAGE_KEY = 'gh_theme_tuner_v1';
  const DEFAULTS = {
    color: '#2fa37f',
    accent: '#d6b166',
    overlayOpacity: 0.78,
    glassOpacity: 0.84,
    open: true
  };

  function hexToRgb(hex) {
    const clean = String(hex || '').replace('#', '').trim();
    if (!/^[0-9a-fA-F]{6}$/.test(clean)) return null;
    const n = parseInt(clean, 16);
    return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
  }

  function rgbToHex(r, g, b) {
    const clamp = (v) => Math.max(0, Math.min(255, Math.round(v)));
    return (
      '#' +
      [clamp(r), clamp(g), clamp(b)]
        .map((x) => x.toString(16).padStart(2, '0'))
        .join('')
        .toUpperCase()
    );
  }

  function mixRgb(a, b, ratio) {
    return {
      r: a.r * (1 - ratio) + b.r * ratio,
      g: a.g * (1 - ratio) + b.g * ratio,
      b: a.b * (1 - ratio) + b.b * ratio
    };
  }

  function loadState() {
    try {
      const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
      if (saved && typeof saved === 'object') {
        return Object.assign({}, DEFAULTS, saved);
      }
    } catch (_) {}
    return Object.assign({}, DEFAULTS);
  }

  function saveState(state) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (_) {}
  }

  function applyTheme(state) {
    const rgb = hexToRgb(state.color) || hexToRgb(DEFAULTS.color);
    const accentRgb = hexToRgb(state.accent) || hexToRgb(DEFAULTS.accent);
    const black = { r: 8, g: 24, b: 19 };
    const white = { r: 255, g: 255, b: 255 };

    const deep = mixRgb(rgb, black, 0.36);
    const c950 = mixRgb(rgb, black, 0.52);
    const c900 = mixRgb(rgb, black, 0.42);
    const c800 = mixRgb(rgb, black, 0.28);
    const c700 = mixRgb(rgb, black, 0.18);
    const c200 = mixRgb(rgb, white, 0.65);
    const c100 = mixRgb(rgb, white, 0.88);
    const c50 = mixRgb(rgb, white, 0.94);

    const accentLight = mixRgb(accentRgb, white, 0.32);

    const root = document.documentElement;
    root.style.setProperty('--gh-hero-rgb', `${rgb.r}, ${rgb.g}, ${rgb.b}`);
    root.style.setProperty('--gh-deep-rgb', `${Math.round(deep.r)}, ${Math.round(deep.g)}, ${Math.round(deep.b)}`);
    root.style.setProperty('--gh-overlay-alpha', String(state.overlayOpacity));
    root.style.setProperty('--gh-glass-alpha', String(state.glassOpacity));

    root.style.setProperty('--gh-green-500', state.color);
    root.style.setProperty('--gh-green-600', state.color);
    root.style.setProperty('--gh-green-700', rgbToHex(c700.r, c700.g, c700.b));
    root.style.setProperty('--gh-green-800', rgbToHex(c800.r, c800.g, c800.b));
    root.style.setProperty('--gh-green-900', rgbToHex(c900.r, c900.g, c900.b));
    root.style.setProperty('--gh-green-950', rgbToHex(c950.r, c950.g, c950.b));
    root.style.setProperty('--gh-green-200', rgbToHex(c200.r, c200.g, c200.b));
    root.style.setProperty('--gh-green-100', rgbToHex(c100.r, c100.g, c100.b));
    root.style.setProperty('--gh-green-50', rgbToHex(c50.r, c50.g, c50.b));

    root.style.setProperty('--gh-gold', state.accent);
    root.style.setProperty('--gh-gold-light', rgbToHex(accentLight.r, accentLight.g, accentLight.b));
    root.style.setProperty('--gh-gold-dark', rgbToHex(c700.r, c700.g, c700.b));
  }

  function buildUI() {
    const state = loadState();
    applyTheme(state);

    const style = document.createElement('style');
    style.textContent = `
      .gh-tuner {
        position: fixed;
        left: 20px;
        bottom: 20px;
        z-index: 1100;
        font-family: var(--font-body);
      }
      .gh-tuner__toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-block-size: 44px;
        padding: 10px 16px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.28);
        background: #141c19;
        color: #ffffff;
        font: 600 0.82rem/1 var(--font-body);
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(0,0,0,0.24);
      }
      .gh-tuner__swatch-dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1.5px solid #fff;
        background: var(--gh-green-500);
      }
      .gh-tuner__panel {
        width: min(336px, calc(100vw - 40px));
        background: #ffffff;
        color: #16241f;
        border: 1px solid #d5deda;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 10px;
        box-shadow: 0 18px 44px rgba(0,0,0,0.22);
      }
      .gh-tuner__panel[hidden] { display: none; }
      .gh-tuner__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
      }
      .gh-tuner__title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #16241f;
      }
      .gh-tuner__close {
        background: #f1f6f4;
        border: 1px solid #d5deda;
        border-radius: 8px;
        min-width: 32px;
        min-height: 32px;
        cursor: pointer;
        font-weight: 700;
        color: #16241f;
      }
      .gh-tuner__row {
        display: grid;
        gap: 6px;
        margin-bottom: 12px;
      }
      .gh-tuner__label {
        display: flex;
        justify-content: space-between;
        font-size: 0.76rem;
        font-weight: 600;
        color: #3f524c;
      }
      .gh-tuner__color-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
      }
      .gh-tuner__color-wrap input[type="color"] {
        width: 44px;
        height: 38px;
        padding: 2px;
        border: 1px solid #bfd1ca;
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
      }
      .gh-tuner__hex {
        flex: 1;
        height: 38px;
        padding: 0 10px;
        border: 1px solid #bfd1ca;
        border-radius: 8px;
        font: 600 0.82rem monospace;
        color: #16241f;
        text-transform: uppercase;
      }
      .gh-tuner__presets {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 2px;
      }
      .gh-tuner__preset {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #bfd1ca;
        cursor: pointer;
      }
      .gh-tuner__range {
        width: 100%;
        accent-color: #2fa37f;
        cursor: pointer;
      }
      .gh-tuner__code {
        background: #f3f7f5;
        border: 1px solid #dce6e2;
        border-radius: 8px;
        padding: 8px 10px;
        font: 600 0.74rem/1.45 monospace;
        color: #16241f;
        word-break: break-all;
        margin-bottom: 10px;
      }
      .gh-tuner__actions {
        display: flex;
        gap: 8px;
      }
      .gh-tuner__btn {
        flex: 1;
        min-block-size: 36px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #bfd1ca;
        background: #ffffff;
        color: #16241f;
        font: 600 0.78rem/1 var(--font-body);
        cursor: pointer;
      }
      .gh-tuner__btn--copy {
        background: #165441;
        border-color: #165441;
        color: #ffffff;
      }
    `;
    document.head.appendChild(style);

    const wrap = document.createElement('div');
    wrap.className = 'gh-tuner';
    wrap.innerHTML = `
      <div class="gh-tuner__panel" id="ghTunerPanel" ${state.open ? '' : 'hidden'}>
        <div class="gh-tuner__head">
          <span class="gh-tuner__title">Live Color &amp; Opacity Bar</span>
          <button type="button" class="gh-tuner__close" id="ghTunerHide" aria-label="Minimize color bar">×</button>
        </div>

        <div class="gh-tuner__row">
          <label class="gh-tuner__label" for="ghColorHex">
            <span>Background Green</span>
            <span id="ghColorPct">HEX</span>
          </label>
          <div class="gh-tuner__color-wrap">
            <input type="color" id="ghColorPicker" value="${state.color}" aria-label="Pick background color" />
            <input type="text" class="gh-tuner__hex" id="ghColorHex" value="${state.color.toUpperCase()}" maxlength="7" />
          </div>
          <div class="gh-tuner__presets" aria-label="Color presets">
            <button type="button" class="gh-tuner__preset" data-preset="#2FA37F" style="background:#2FA37F" title="#2FA37F"></button>
            <button type="button" class="gh-tuner__preset" data-preset="#25856A" style="background:#25856A" title="#25856A"></button>
            <button type="button" class="gh-tuner__preset" data-preset="#1C6B54" style="background:#1C6B54" title="#1C6B54"></button>
            <button type="button" class="gh-tuner__preset" data-preset="#155341" style="background:#155341" title="#155341"></button>
            <button type="button" class="gh-tuner__preset" data-preset="#0F3A2E" style="background:#0F3A2E" title="#0F3A2E"></button>
            <button type="button" class="gh-tuner__preset" data-preset="#77DD77" style="background:#77DD77" title="#77DD77"></button>
          </div>
        </div>

        <div class="gh-tuner__row">
          <label class="gh-tuner__label" for="ghOverlayRange">
            <span>Background Opacity</span>
            <span id="ghOverlayVal">${Math.round(state.overlayOpacity * 100)}%</span>
          </label>
          <input type="range" class="gh-tuner__range" id="ghOverlayRange" min="15" max="100" step="1" value="${Math.round(state.overlayOpacity * 100)}" />
        </div>

        <div class="gh-tuner__row">
          <label class="gh-tuner__label" for="ghGlassRange">
            <span>Card / Glass Opacity</span>
            <span id="ghGlassVal">${Math.round(state.glassOpacity * 100)}%</span>
          </label>
          <input type="range" class="gh-tuner__range" id="ghGlassRange" min="15" max="100" step="1" value="${Math.round(state.glassOpacity * 100)}" />
        </div>

        <div class="gh-tuner__row">
          <label class="gh-tuner__label" for="ghAccentHex">
            <span>Button / Accent Color</span>
          </label>
          <div class="gh-tuner__color-wrap">
            <input type="color" id="ghAccentPicker" value="${state.accent}" aria-label="Pick accent color" />
            <input type="text" class="gh-tuner__hex" id="ghAccentHex" value="${state.accent.toUpperCase()}" maxlength="7" />
          </div>
        </div>

        <div class="gh-tuner__code" id="ghTunerCode"></div>

        <div class="gh-tuner__actions">
          <button type="button" class="gh-tuner__btn gh-tuner__btn--copy" id="ghTunerCopy">Copy Code</button>
          <button type="button" class="gh-tuner__btn" id="ghTunerReset">Reset</button>
        </div>
      </div>

      <button type="button" class="gh-tuner__toggle" id="ghTunerToggle" aria-expanded="${state.open ? 'true' : 'false'}" aria-controls="ghTunerPanel">
        <span class="gh-tuner__swatch-dot" id="ghTunerDot"></span>
        <span>Color &amp; Opacity</span>
      </button>
    `;
    document.body.appendChild(wrap);

    const panel = document.getElementById('ghTunerPanel');
    const toggle = document.getElementById('ghTunerToggle');
    const hideBtn = document.getElementById('ghTunerHide');
    const colorPicker = document.getElementById('ghColorPicker');
    const colorHex = document.getElementById('ghColorHex');
    const accentPicker = document.getElementById('ghAccentPicker');
    const accentHex = document.getElementById('ghAccentHex');
    const overlayRange = document.getElementById('ghOverlayRange');
    const glassRange = document.getElementById('ghGlassRange');
    const overlayVal = document.getElementById('ghOverlayVal');
    const glassVal = document.getElementById('ghGlassVal');
    const codeBox = document.getElementById('ghTunerCode');
    const copyBtn = document.getElementById('ghTunerCopy');
    const resetBtn = document.getElementById('ghTunerReset');

    function syncUI() {
      colorPicker.value = state.color;
      colorHex.value = state.color.toUpperCase();
      accentPicker.value = state.accent;
      accentHex.value = state.accent.toUpperCase();
      overlayRange.value = String(Math.round(state.overlayOpacity * 100));
      glassRange.value = String(Math.round(state.glassOpacity * 100));
      overlayVal.textContent = overlayRange.value + '%';
      glassVal.textContent = glassRange.value + '%';
      codeBox.textContent =
        `BG: ${state.color.toUpperCase()} | BG Opacity: ${state.overlayOpacity.toFixed(2)} | Card Opacity: ${state.glassOpacity.toFixed(2)} | Accent: ${state.accent.toUpperCase()}`;
      applyTheme(state);
      saveState(state);
    }

    function setOpen(next) {
      state.open = next;
      panel.hidden = !next;
      toggle.setAttribute('aria-expanded', next ? 'true' : 'false');
      saveState(state);
    }

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    hideBtn.addEventListener('click', () => setOpen(false));

    colorPicker.addEventListener('input', () => {
      state.color = colorPicker.value;
      syncUI();
    });
    colorHex.addEventListener('input', () => {
      const v = colorHex.value.startsWith('#') ? colorHex.value : '#' + colorHex.value;
      if (hexToRgb(v)) {
        state.color = v;
        syncUI();
      }
    });

    accentPicker.addEventListener('input', () => {
      state.accent = accentPicker.value;
      syncUI();
    });
    accentHex.addEventListener('input', () => {
      const v = accentHex.value.startsWith('#') ? accentHex.value : '#' + accentHex.value;
      if (hexToRgb(v)) {
        state.accent = v;
        syncUI();
      }
    });

    overlayRange.addEventListener('input', () => {
      state.overlayOpacity = Number(overlayRange.value) / 100;
      syncUI();
    });
    glassRange.addEventListener('input', () => {
      state.glassOpacity = Number(glassRange.value) / 100;
      syncUI();
    });

    wrap.querySelectorAll('[data-preset]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.color = btn.dataset.preset;
        syncUI();
      });
    });

    copyBtn.addEventListener('click', async () => {
      const txt = codeBox.textContent;
      try {
        await navigator.clipboard.writeText(txt);
        copyBtn.textContent = 'Copied!';
        setTimeout(() => { copyBtn.textContent = 'Copy Code'; }, 1500);
      } catch (_) {
        copyBtn.textContent = 'Select & Copy';
      }
    });

    resetBtn.addEventListener('click', () => {
      Object.assign(state, DEFAULTS);
      syncUI();
    });

    syncUI();
  }

  if (document.readyState === 'loading') {
    window.addEventListener('DOMContentLoaded', buildUI);
  } else {
    buildUI();
  }
})();
