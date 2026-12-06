import { useEffect, useRef } from "react";
import { createScope } from "@/site/legacy/scope";

// Runs original site scripts (src/site/legacy/*.js) once the page's markup is in the DOM, and stops them when the
// page unmounts. They are browser-only, so they never run during server rendering.
//
// `mounts` is one script or a list of them (module-level functions, so the effect runs once). `extras` are added to
// the scope each script receives: `submit` (send a form to the server) and `done` (what to do after it succeeded).
export function useLegacy(mounts, extras) {
  const latest = useRef(extras);
  latest.current = extras;

  useEffect(() => {
    const scope = createScope();
    scope.submit = (formData) => latest.current.submit(formData);
    scope.done = (...args) => latest.current.done?.(...args);
    for (const mount of [].concat(mounts)) {
      try {
        mount(scope);
      } catch (error) {
        // A visual enhancement must never take the page down with it.
        console.error(error);
      }
    }
    return () => scope.dispose();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [].concat(mounts));
}
