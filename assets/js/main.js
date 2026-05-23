/**
 * Oxa runtime.
 *
 * Intentionally tiny. Components are server-rendered; the only
 * client-side concerns are progressive enhancements that genuinely
 * need JS (and none of the bundled components do).
 *
 * Hooks for future use are exposed on window.Oxa.
 */
(() => {
  const Oxa = {
    version: '0.1.0',
    /**
     * Allow theme/plugin code (and AI-generated scripts) to register
     * a behavior that should run for elements matching a selector.
     * Re-runs on DOMContentLoaded and on `oxa:rescan` events, which
     * the plugin dispatches after live-injecting components.
     */
    behaviors: new Map(),
    register(name, selector, fn) {
      this.behaviors.set(name, { selector, fn });
    },
    scan(root = document) {
      for (const { selector, fn } of this.behaviors.values()) {
        root.querySelectorAll(selector).forEach((el) => {
          if (el.__oxaBound) return;
          el.__oxaBound = true;
          try { fn(el); } catch (err) { console.error('[oxa]', err); }
        });
      }
    },
  };

  window.Oxa = Oxa;
  document.addEventListener('DOMContentLoaded', () => Oxa.scan());
  document.addEventListener('oxa:rescan', (e) => Oxa.scan(e.detail?.root || document));
})();
