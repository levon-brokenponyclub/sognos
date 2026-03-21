/* ========================
  HELPERS
======================== */

function sognos_qs(selector, context) {
  const root = context || document;
  return root.querySelector(selector);
}

function sognos_qsa(selector, context) {
  const root = context || document;
  return root.querySelectorAll(selector);
}

function sognos_debounce(fn, delay) {
  let timeout;

  return function () {
    const args = arguments;
    const ctx = this;

    clearTimeout(timeout);
    timeout = setTimeout(function () {
      fn.apply(ctx, args);
    }, delay);
  };
}
