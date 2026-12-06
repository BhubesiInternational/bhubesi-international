import { Link, useRouterState } from "@tanstack/react-router";
import { useEffect, useRef, useState } from "react";
import { COMPANY, FOOTER_LINKS, NAV } from "@/site/company";

// The public site's header: the original markup and classes (styled by site.css), with the mobile menu that
// nav.js used to add now rendered by React.
export function SiteHeader() {
  const [open, setOpen] = useState(false);
  const toggle = useRef(null);
  const pathname = useRouterState({ select: (s) => s.location.pathname });

  useEffect(() => setOpen(false), [pathname]);
  useEffect(() => {
    if (!open) return undefined;
    const onKey = (e) => {
      if (e.key === "Escape") {
        setOpen(false);
        toggle.current?.focus();
      }
    };
    document.addEventListener("keydown", onKey);
    return () => document.removeEventListener("keydown", onKey);
  }, [open]);

  return (
    <header className={`wrap top${open ? " nav-open" : ""}`}>
      <Link className="brand" to="/">
        <img src="/assets/img/logo.png" alt="Tshusumetso. Unlocking Africa's Potential" width="125" height="34" />
      </Link>
      <nav className="nav" id="site-nav" aria-label="Main">
        {NAV.map((item) => (
          <Link
            key={item.label}
            to={item.to}
            hash={item.hash}
            onClick={() => setOpen(false)}
            aria-current={!item.hash && pathname === item.to ? "page" : undefined}
          >
            {item.label}
          </Link>
        ))}
        <Link className="nav-portal" to="/portal" onClick={() => setOpen(false)}>
          Client portal
        </Link>
      </nav>
      <Link className="btn btn-ghost" to="/contact">
        Talk to us
      </Link>
      <button
        ref={toggle}
        type="button"
        className="nav-toggle"
        aria-controls="site-nav"
        aria-expanded={open}
        onClick={() => setOpen((v) => !v)}
      >
        <span className="nav-bars" aria-hidden="true">
          <i />
          <i />
          <i />
        </span>
        <span className="nav-lbl">{open ? "Close" : "Menu"}</span>
      </button>
    </header>
  );
}

export function SiteFooter() {
  return (
    <footer>
      <div className="wrap">
        <span>
          © {new Date().getFullYear()} {COMPANY.name}. Registration no. {COMPANY.registration}
        </span>
        <span>
          {FOOTER_LINKS.map((item, i) => (
            <span key={item.to}>
              {i > 0 && " · "}
              <Link to={item.to}>{item.label}</Link>
            </span>
          ))}
        </span>
      </div>
    </footer>
  );
}
