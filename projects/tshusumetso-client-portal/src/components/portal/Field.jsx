import { cn } from "@/lib/utils";

const INPUT =
  "w-full rounded-md border border-[#CBD5E1] bg-white px-3 py-2.5 text-[16px] text-foreground outline-none transition-colors placeholder:text-[#94A3B8] focus:border-[#127369] focus:ring-2 focus:ring-[#127369]/20 disabled:bg-slate-50 disabled:text-[#64748B] sm:text-sm";

export function Field({ label, hint, className, children }) {
  return (
    <div className={cn("min-w-0", className)}>
      {label && <label className="mb-1.5 block text-xs font-medium text-[#475569]">{label}</label>}
      {children}
      {hint && <p className="mt-1 text-xs text-[#94A3B8]">{hint}</p>}
    </div>
  );
}

export function TextInput({ label, hint, className, textarea = false, rows = 3, ...props }) {
  return (
    <Field label={label} hint={hint} className={className}>
      {textarea ? (
        <textarea rows={rows} className={INPUT} {...props} />
      ) : (
        <input className={INPUT} {...props} />
      )}
    </Field>
  );
}

export function SelectInput({ label, hint, className, options, ...props }) {
  return (
    <Field label={label} hint={hint} className={className}>
      <select className={cn(INPUT, "appearance-none bg-white pr-8")} {...props}>
        {options.map((opt) => (
          <option key={opt.value} value={opt.value}>
            {opt.label}
          </option>
        ))}
      </select>
    </Field>
  );
}