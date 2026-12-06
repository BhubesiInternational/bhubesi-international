export default function PageHeader({ eyebrow, title, description, actions }) {
  return (
    <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div className="min-w-0">
        {eyebrow && <p className="label-mono text-[10px]">{eyebrow}</p>}
        <h1 className="mt-1 font-display text-[clamp(1.5rem,3vw,2.5rem)] leading-tight text-primary">
          {title}
        </h1>
        {description && <p className="mt-1.5 max-w-2xl text-sm text-[#64748B]">{description}</p>}
      </div>
      {actions && <div className="flex shrink-0 flex-wrap items-center gap-2">{actions}</div>}
    </div>
  );
}