// A lifetime for the original site scripts in src/site/legacy/. Each script was written for a full page load and
// never cleaned up after itself; here every timer, animation frame, listener and observer it starts is tracked,
// so dispose() stops all of it when React unmounts the page (a client-side navigation away).
export function createScope() {
  const frames = new Set();
  const timeouts = new Set();
  const intervals = new Set();
  const observers = new Set();
  const controller = new AbortController();
  let alive = true;

  const track = (Base) =>
    class extends Base {
      constructor(callback, options) {
        super((...args) => alive && callback(...args), options);
        observers.add(this);
      }
    };

  return {
    requestAnimationFrame(fn) {
      const id = window.requestAnimationFrame((t) => {
        frames.delete(id);
        if (alive) fn(t);
      });
      frames.add(id);
      return id;
    },
    cancelAnimationFrame(id) {
      frames.delete(id);
      window.cancelAnimationFrame(id);
    },
    setTimeout(fn, ms, ...args) {
      const id = window.setTimeout(() => {
        timeouts.delete(id);
        if (alive) fn(...args);
      }, ms);
      timeouts.add(id);
      return id;
    },
    clearTimeout(id) {
      timeouts.delete(id);
      window.clearTimeout(id);
    },
    setInterval(fn, ms, ...args) {
      const id = window.setInterval(() => alive && fn(...args), ms);
      intervals.add(id);
      return id;
    },
    clearInterval(id) {
      intervals.delete(id);
      window.clearInterval(id);
    },
    ResizeObserver: typeof ResizeObserver === "undefined" ? undefined : track(ResizeObserver),
    IntersectionObserver: typeof IntersectionObserver === "undefined" ? undefined : track(IntersectionObserver),
    // target.addEventListener(type, fn, options), removed on dispose. A page script waiting for the window's load
    // event runs at once when the page was reached by client-side navigation, long after load fired.
    on(target, type, fn, options) {
      if (target === window && type === "load" && document.readyState === "complete") {
        queueMicrotask(() => alive && fn(new Event("load")));
        return;
      }
      const opts = typeof options === "boolean" ? { capture: options } : { ...options };
      target.addEventListener(type, fn, { ...opts, signal: controller.signal });
    },
    get alive() {
      return alive;
    },
    dispose() {
      alive = false;
      controller.abort();
      frames.forEach((id) => window.cancelAnimationFrame(id));
      timeouts.forEach((id) => window.clearTimeout(id));
      intervals.forEach((id) => window.clearInterval(id));
      observers.forEach((o) => o.disconnect());
    },
  };
}
