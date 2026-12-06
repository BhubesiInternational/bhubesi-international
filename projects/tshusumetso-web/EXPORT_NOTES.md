# Export notes: Tshusumetso Financial Services client portal

> Since this export, the portal has been merged with the public tshusumetso.com website and moved under `/portal`. See `WEBSITE.md` for the current structure and the go-live checklist. The notes below describe the original export.

This folder is the complete source of the Base44 app behind
https://tshusumetsofinancialservices.base44.app/, exported on 4 December 2026.

- **What's here:** all 161 source files of the app, byte-for-byte as stored on Base44. That covers routes, server functions, components, entity schemas and config.
- **Not included:** anything Base44 generates. That means `node_modules/`, `dist/`, `src/routeTree.gen.ts` and the platform's lockfile.
- **Checked after export:** `npm run lint` passes and `npm run build` succeeds.

## Running it

See `README.md` and `AGENTS.md` (both written by Base44). In short:

```bash
npm install --legacy-peer-deps   # see the note below
base44 login && base44 link      # links this folder to the Base44 app
base44 dev
```

A plain `npm install` currently stops with a peer-dependency conflict.
`@tanstack/ai-openai@^0.22.6` now resolves to a release that wants `@tanstack/ai@^0.55`, but `package.json` pins `^0.54`.
`--legacy-peer-deps` works around it. Raising `@tanstack/ai` to `^0.55.0` is the lasting fix, but test the AI features afterwards.

## Keeping it in sync

This is a snapshot. Edits made later in the Base44 editor will not appear here automatically.
Base44's GitHub sync, available on the Builder plan, keeps a repository in step with the app.
