import { Plus, Trash2 } from "lucide-react";
import { Field } from "@/components/portal/Field";
import { cn } from "@/lib/utils";

const INPUT =
  "w-full rounded-md border border-[#CBD5E1] bg-white px-3 py-2.5 text-[16px] text-foreground outline-none transition-colors placeholder:text-[#94A3B8] focus:border-[#127369] focus:ring-2 focus:ring-[#127369]/20 disabled:bg-slate-50 disabled:text-[#64748B] sm:text-sm";

export function FieldGrid({ fields, values, onChange, disabled }) {
  return (
    <div className="grid gap-4 sm:grid-cols-2">
      {fields.map((field) => (
        <Field
          key={field.key}
          label={field.label}
          className={field.span === 2 ? "sm:col-span-2" : undefined}
        >
          {field.textarea ? (
            <textarea
              rows={3}
              className={INPUT}
              value={values[field.key] ?? ""}
              placeholder={field.placeholder}
              disabled={disabled}
              onChange={(event) => onChange(field.key, event.target.value)}
            />
          ) : (
            <input
              type={field.type || "text"}
              className={INPUT}
              value={values[field.key] ?? ""}
              placeholder={field.placeholder}
              disabled={disabled}
              onChange={(event) => onChange(field.key, event.target.value)}
            />
          )}
        </Field>
      ))}
    </div>
  );
}

export function RepeatableStep({ fields, items, onChange, itemLabel, addLabel, disabled }) {
  const rows = Array.isArray(items) ? items : [];

  const update = (index, key, value) =>
    onChange(rows.map((row, i) => (i === index ? { ...row, [key]: value } : row)));
  const add = () => onChange([...rows, Object.fromEntries(fields.map((f) => [f.key, ""]))]);
  const remove = (index) => onChange(rows.filter((_, i) => i !== index));

  return (
    <div className="space-y-4">
      {rows.length === 0 && (
        <p className="rounded-md border border-dashed border-[#CBD5E1] bg-[#F4F7FA] px-4 py-6 text-center text-sm text-[#64748B]">
          Nothing captured yet.
        </p>
      )}
      {rows.map((row, index) => (
        <div key={index} className="rounded-md border border-[#E2E8F0] bg-white p-4">
          <div className="mb-3 flex items-center justify-between">
            <p className="label-mono text-[10px]">
              {itemLabel} {index + 1}
            </p>
            {!disabled && (
              <button
                type="button"
                onClick={() => remove(index)}
                className="inline-flex h-8 items-center gap-1 rounded-md px-2 text-xs text-[#64748B] transition-colors hover:bg-red-50 hover:text-red-600"
              >
                <Trash2 className="h-3.5 w-3.5" /> Remove
              </button>
            )}
          </div>
          <FieldGrid
            fields={fields}
            values={row}
            onChange={(key, value) => update(index, key, value)}
            disabled={disabled}
          />
        </div>
      ))}
      {!disabled && (
        <button
          type="button"
          onClick={add}
          className={cn(
            "inline-flex min-h-[44px] items-center gap-2 rounded-md border border-[#1A3B63]/20 px-4 text-sm font-medium text-primary transition-colors hover:bg-[#1A3B63]/5",
          )}
        >
          <Plus className="h-4 w-4" /> {addLabel}
        </button>
      )}
    </div>
  );
}