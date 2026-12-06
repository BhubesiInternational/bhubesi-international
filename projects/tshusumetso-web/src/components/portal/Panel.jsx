import { cn } from "@/lib/utils";

export default function Panel({ label, title, action, children, footer, className, bodyClassName }) {
  return (
    <section className={cn("overflow-hidden rounded-lg border border-[#E2E8F0] bg-white", className)}>
      {(label || title || action) && (
        <header className="flex items-start justify-between gap-3 border-b border-[#E2E8F0] px-4 py-3.5 sm:px-5">
          <div className="min-w-0">
            {label && <p className="label-mono text-[10px]">{label}</p>}
            {title && (
              <h2 className="mt-0.5 font-display text-[15px] leading-snug tracking-wide text-primary">
                {title}
              </h2>
            )}
          </div>
          {action && <div className="shrink-0">{action}</div>}
        </header>
      )}
      <div className={cn("px-4 py-4 sm:px-5", bodyClassName)}>{children}</div>
      {footer && <div className="border-t border-[#E2E8F0] bg-slate-50/60 px-4 py-3 sm:px-5">{footer}</div>}
    </section>
  );
}