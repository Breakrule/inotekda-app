# FRONTEND CODING STANDARDS & ENFORCEMENT

This rule is automatically enforced on all frontend, React, and TypeScript development within this workspace.

## 1. Mandatory Architecture & Patterns

- **Suspense-First Architecture**:
  - NEVER use early returns with loading spinners (`if (isLoading) return <Spinner />`).
  - ALWAYS wrap asynchronous boundaries in `<SuspenseLoader>` and utilize `useSuspenseQuery` for TanStack Query data fetching.
- **Strict TypeScript**:
  - Always use `React.FC<Props>` pattern for component typing.
  - Zero `any` types. Strict typing on all props, state, handlers, and API responses.
  - Use `import type` for type-only imports.
- **MUI v7 Standards**:
  - Use modern v7 Grid syntax: `<Grid size={{ xs: 12, md: 6 }}>` (Do NOT use deprecated `<Grid xs={12} md={6}>`).
  - Styling via `sx` prop: inline if under 100 lines, separate style file if over 100 lines.
- **Path Aliases**:
  - `@/` -> `src/`
  - `~types` -> `src/types`
  - `~components` -> `src/components`
  - `~features` -> `src/features`
- **Component & Feature Organization**:
  - Feature-sliced design: `features/{feature-name}/` containing `api/`, `components/`, `hooks/`, `helpers/`, `types/`, and `index.ts`.
  - Truly reusable primitives belong in `src/components/`.
  - Code-split heavy routes and components via `React.lazy()`.
- **Notifications**:
  - Always use `useMuiSnackbar` for user-facing feedback.

## 2. On-Demand Skill & Deep Reference Consultation

Whenever generating new components, setting up routes, refactoring state, or implementing complex data-fetching, you MUST consult the full skill playbooks located at:
- Core Playbook: `.agents/skills/frontend-expert/SKILL.md`
- Deep Guides:
  - Component Patterns: `.agents/skills/frontend-expert/references/component-patterns.md`
  - Data Fetching: `.agents/skills/frontend-expert/references/data-fetching.md`
  - File Organization: `.agents/skills/frontend-expert/references/file-organization.md`
  - Loading & Error States: `.agents/skills/frontend-expert/references/loading-and-error-states.md`
  - Performance: `.agents/skills/frontend-expert/references/performance.md`
  - Routing: `.agents/skills/frontend-expert/references/routing-guide.md`
  - Styling: `.agents/skills/frontend-expert/references/styling-guide.md`
  - TypeScript Standards: `.agents/skills/frontend-expert/references/typescript-standards.md`
  - Complete Examples: `.agents/skills/frontend-expert/references/complete-examples.md`
