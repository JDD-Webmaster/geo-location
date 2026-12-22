---
title: Deployment & npm publishing
description: How the Laravel API, public docs, @uselodger/nigeria-locations, and @uselodger/nigeria-mcp npm packages are each deployed from this monorepo.
nav_order: 4
permalink: /deployment/
---

# Deployment & npm publishing

This monorepo has three deployable outputs:

| Output | Where it lives | How it is published |
|---|---|---|
| Laravel API | repo root | `.github/workflows/deploy.yml` on push to `main` |
| Public docs | `docs/` | `.github/workflows/deploy-docs.yml` to GitHub Pages on push to `main` |
| npm packages | `packages/nigeria-locations/`, `packages/nigeria-mcp/` | `.github/workflows/publish-npm.yml` on `v*` tags, or manually from your machine |

This guide assumes the npm organization is **`uselodger`**, with two public packages:

- `@uselodger/nigeria-locations` — offline data + geo utilities
- `@uselodger/nigeria-mcp` — offline MCP stdio server with 13 tools for AI agents

The workflow publishes whichever package's `package.json` version matches the pushed `v<version>` tag, so the two packages can be released independently. For example, `v0.1.2` publishes `@uselodger/nigeria-locations@0.1.2` and `v1.0.0` publishes `@uselodger/nigeria-mcp@1.0.0`.

## 1. API deployment (Laravel)

The existing deploy workflow runs on every push to `main`, pulls the code on the VPS, rebuilds the Docker image, runs migrations, and caches Laravel config/routes/views.

### What changed for the global-country data

The API now has two additional tables:

- `countries`
- `country_states`

The deploy workflow has been updated to seed them after migrations:

```bash
php artisan migrate --force
php artisan db:seed --class=CountrySeeder --force
php artisan db:seed --class=CountryStateSeeder --force
```

Both seeders are idempotent (`updateOrCreate`), so repeated deploys are safe. Seeding is fast (250 countries + 5,000+ states).

### Manual API deploy (if needed)

On the server:

```bash
cd /home/adewale/apps/nigeria-api
git pull origin main

DOCKER_BUILDKIT=1 docker compose -f /home/adewale/docker/docker-compose.nigeria.yml up -d --build api-nigeria

docker exec api-nigeria php artisan migrate --force
docker exec api-nigeria php artisan db:seed --class=CountrySeeder --force
docker exec api-nigeria php artisan db:seed --class=CountryStateSeeder --force

docker exec api-nigeria php artisan config:cache
docker exec api-nigeria php artisan route:cache
docker exec api-nigeria php artisan view:cache
docker exec api-nigeria php artisan event:cache
```

Verify:

```bash
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG
curl https://nigeria.jamiuadewaleyusuf.com/api/v1/countries/NG/states
```

## 2. Public documentation (GitHub Pages)

The docs are Markdown files in `docs/`. A workflow builds them with Jekyll and deploys to GitHub Pages.

### One-time setup

1. In the GitHub repo, go to **Settings → Pages**.
2. Under **Build and deployment**, set **Source** to **GitHub Actions**. This must be done by a repo admin; the default `GITHUB_TOKEN` cannot enable Pages by itself.
3. Push `main` (or run **Actions → Deploy public docs → Run workflow** manually).

### Expected public URL

<https://jdd-webmaster.github.io/geo-location/>

Pages use `docs/_config.yml` with `baseurl: /geo-location`.

### Verify

```bash
curl -I https://jdd-webmaster.github.io/geo-location/
```

Or manually run the workflow from **Actions → Deploy docs → Run workflow**.

## 3. npm publishing

### Prerequisites

- You are a member/owner of the `uselodger` npm organization with publish rights.
- You are logged in locally:

```bash
npm whoami
```

- If not logged in:

```bash
npm login
```

- 2FA is enabled on the npm account (recommended/required for publish).
- The working tree is clean and tests pass.

### Pre-publish checks

From the package directory:

```bash
cd packages/nigeria-locations

# Regenerate data from canonical repo sources
npm run build:data

# Run all tests
npm test

# Inspect exactly what will be published
npm pack --dry-run
```

Confirm `package.json`:

```json
{
  "name": "@uselodger/nigeria-locations",
  "version": "0.1.0",
  "publishConfig": { "access": "public" }
}
```

The `publishConfig.access` setting makes scoped packages public. You can also pass `--access public` explicitly.

### First publish (one time)

Log in, then publish the current version directly:

```bash
npm login
cd packages/nigeria-locations
npm publish --access public
```

If `0.1.0` is already taken on npm, bump it first with `npm version patch`, `minor`, `major`, or an explicit version. After the first publish, use the release script below for all future versions.

Verify:

```bash
npm view @uselodger/nigeria-locations version
npm view @uselodger/nigeria-locations dist-tags --json

# Open the public package page
open https://www.npmjs.com/package/@uselodger/nigeria-locations

# Install in a scratch project
mkdir -p /tmp/npm-check && cd /tmp/npm-check
npm init -y
npm install @uselodger/nigeria-locations
node -e "const p=require('@uselodger/nigeria-locations'); console.log(p.getCountry('NG').name, p.getCountryStates('NG').length)"
```

#### If npm shows `0.0.0-stage`

That is npm's **staged publishing placeholder**, not the real package. It means a publish was submitted for review but has not been approved yet. The registry will still return `404` for normal installs until the staged release is approved.

Review and approve it from the logged-in npm account:

```bash
npm stage list @uselodger/nigeria-locations
npm stage view <stage-id>
npm stage approve <stage-id>
```

Approval requires 2FA. You can also approve from npmjs.com → **Staged Packages**. Once approved, the real `0.1.0` version with the full README, keywords, license, and code becomes public. Alternatively, reject the staged release and publish `0.1.0` directly with the command above.

### Future releases (recommended)

After the first publish, use the release script. It rebuilds and tests the data, bumps the version, creates the `v<version>` tag, and pushes both `main` and the tag. The pushed tag triggers the publish workflow.

```bash
cd packages/nigeria-locations

npm run release              # patch: 0.1.0 -> 0.1.1
npm run release -- minor     # 0.1.1 -> 0.2.0
npm run release -- major     # 0.2.0 -> 1.0.0
npm run release -- 1.2.3     # explicit version
```

To create the first tag without bumping the version (for example after publishing `0.1.0` manually):

```bash
npm run release -- first
```

The script requires a clean working tree and the `main` branch. It does not publish locally — GitHub Actions does the publish, so no long-lived npm token is needed on your machine for future releases. The workflow skips versions that are already on npm, so creating the `v0.1.0` tag after a manual first publish is safe.

### Publish via GitHub Actions (recommended)

Workflow: `.github/workflows/publish-npm.yml`

It runs on tags matching `v*` (for example `v0.1.0`) and can also be triggered manually.

#### Option A — npm trusted publishing (OIDC, no long-lived token)

1. Publish the package once manually if it does not exist yet, or ask an org admin to create it.
2. On npmjs.com, open the package → **Settings → Trusted publishing**.
3. Add a publisher:
   - GitHub repository: `JDD-Webmaster/geo-location`
   - Workflow file: `publish-npm.yml`
   - GitHub environment: `npm-publish`
4. In GitHub, ensure the `npm-publish` environment exists or let the workflow create it on first run.
5. Create and push the release from the package directory:

```bash
cd packages/nigeria-locations
npm run release          # or: npm run release -- minor
```

The workflow uses `id-token: write` and `npm publish --provenance`.

#### Option B — token fallback

If trusted publishing is not configured:

1. Create an npm automation token with publish access to `@uselodger`.
2. Add it as a GitHub secret named `NPM_TOKEN`.
3. Run the same `v*` tag workflow. The workflow sets `NODE_AUTH_TOKEN` from the secret.

> The workflow checks that the tag version matches each package's `package.json` before publishing, so `v0.2.0` publishes only the package whose version is `0.2.0`.

### Configure npm auth for CI (required)

Publishing from GitHub Actions needs one of:

- **Trusted publishing (OIDC, recommended):** on npmjs.com → package → **Settings → Trusted publishing**, add `JDD-Webmaster/geo-location`, workflow `publish-npm.yml`, environment `npm-publish`. Do this for **both** packages. No token needed.
- **Token fallback:** add an npm automation token with publish access to `@uselodger` as a GitHub secret named `NPM_TOKEN`.

Without one of these, CI fails with `ENEEDAUTH`. Alternatively, publish locally from a machine that is `npm login`'d (2FA OTP required):

```bash
cd packages/nigeria-locations && npm publish --access public
cd ../nigeria-mcp && npm publish --access public
```

### Why `npx -y @uselodger/nigeria-mcp` says `sh: nigeria-mcp: command not found`

If you run `npx` **inside** `packages/nigeria-mcp` before publishing, npm resolves the package name to your local directory and tries to execute its `bin` without installing it. Run `npx -y @uselodger/nigeria-mcp` from any other directory, or run the local server directly with `node packages/nigeria-mcp/src/cli.js`.

### Verify the published package

```bash
npm view @uselodger/nigeria-locations
npm view @uselodger/nigeria-locations files --json
npm view @uselodger/nigeria-locations@0.1.0 dist.tarball
```

Open the public pages:

- <https://www.npmjs.com/package/@uselodger/nigeria-locations>
- <https://nigeria.jamiuadewaleyusuf.com/>
- <https://jdd-webmaster.github.io/geo-location/>

## 4. Versioning policy

Use semantic versioning:

| Change | Version bump | Example |
|---|---|---|
| Bug fix, data correction | `patch` | `0.1.0 → 0.1.1` |
| New endpoints/helper functions, backwards-compatible | `minor` | `0.1.1 → 0.2.0` |
| Breaking API/function behavior | `major` | `0.2.0 → 1.0.0` |

Data refreshes that add rows are usually `minor`; corrections to wrong values are usually `patch`.

## 5. Rollback and deprecation

Do not unpublish unless absolutely necessary; consumers may have locked versions.

Preferred approach:

```bash
npm deprecate @uselodger/nigeria-locations@0.1.0 "Use 0.1.1; 0.1.0 has incorrect LGA postal data."
npm version patch
npm publish --access public
```

If you must unpublish (within npm's window):

```bash
npm unpublish @uselodger/nigeria-locations@0.1.0
```

## 6. Data update checklist

When source data changes:

1. Update canonical data:
   - Nigeria seeders: `database/seeders/StateSeeder.php`, `database/seeders/LgaSeeder.php`
   - Global datasets: `database/data/countries.json`, `database/data/country-states.json`
2. Regenerate package data:

```bash
cd packages/nigeria-locations
npm run build:data
npm test
```

3. Run API tests:

```bash
php artisan test --filter=CountryEndpointsTest
```

4. Update docs if counts/shapes changed:
   - `docs/npm.md`
   - `docs/api.md`
   - `docs/data.md`
   - `packages/nigeria-locations/README.md`
5. Commit, tag, publish.

## 7. Troubleshooting

| Problem | Likely cause | Fix |
|---|---|---|
| `npm ERR! 403 Forbidden` | No publish rights or wrong org scope | Check `npm whoami`; confirm org membership; use `--access public`. |
| `npm ERR! 401 Unauthorized` | Expired login/token | `npm login` or refresh `NPM_TOKEN`. |
| `npm ERR! code EOTP` / 2FA prompt in CI | OIDC not configured or token lacks automation rights | Configure trusted publishing or use an automation token. A local publish still needs you to approve the browser/OTP prompt. |
| Publish workflow fails with `ENEEDAUTH` | Trusted publishing is not configured and `NPM_TOKEN` is absent | Configure npm trusted publishing for `publish-npm.yml`, or add an `NPM_TOKEN` repository secret. |
| `Version already exists` | Version bump missing | `npm version patch/minor/major`. |
| Tag mismatches package version | Tag created before `npm version` | Recreate the tag from the corrected commit. |
| Docs 404 after first setup | Pages source not set to GitHub Actions | Settings → Pages → Source → GitHub Actions. |
| API returns no country data after deploy | Seeders not run | Run both `CountrySeeder` and `CountryStateSeeder` on the server. |

## 8. Quick release checklist

```bash
# 1. From repo root
git status                       # clean

# 2. Package checks
cd packages/nigeria-locations
npm run build:data
npm test
npm pack --dry-run

# 3. API checks (from repo root)
cd ../..
php artisan test --filter=CountryEndpointsTest

# 4. Create and push the release tag
cd packages/nigeria-locations
npm run release          # patch by default

# 5. Verify after the workflow finishes
npm view @uselodger/nigeria-locations version
```
