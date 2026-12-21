/**
 * Create and push a version tag for @uselodger/nigeria-locations.
 *
 * Usage (from packages/nigeria-locations):
 *   npm run release -- first  # tag the current version (for the first publish)
 *   npm run release           # patch: 0.1.0 -> 0.1.1
 *   npm run release -- minor  # 0.1.1 -> 0.2.0
 *   npm run release -- major  # 0.2.0 -> 1.0.0
 *   npm run release -- 1.2.3  # explicit version
 *
 * The script verifies data/tests, bumps the version without relying on npm's
 * git behavior from a subdirectory, commits the version file, creates a
 * `v<version>` tag (or tags the current version with `first`), then pushes
 * both `main` and the tag. Pushing the tag triggers
 * .github/workflows/publish-npm.yml.
 */
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const packageDir = resolve(here, '..');
const repoRoot = resolve(packageDir, '../..');
const packageJsonPath = resolve(packageDir, 'package.json');
const currentVersion = JSON.parse(readFileSync(packageJsonPath, 'utf8')).version;

const args = process.argv.slice(2);
const first = args[0] === 'first';
const requested = first ? currentVersion : (args[0] ?? 'patch');
const validBump = first
  || ['patch', 'minor', 'major'].includes(requested)
  || /^\d+\.\d+\.\d+(?:[-+][\w.-]+)?$/.test(requested);

if (!validBump) {
  console.error(`Invalid version argument: ${requested}`);
  console.error('Use first, patch, minor, major, or an explicit semver such as 1.2.3.');
  process.exit(1);
}

function run(command, commandArgs, cwd = packageDir, options = {}) {
  return execFileSync(command, commandArgs, { cwd, stdio: 'inherit', ...options });
}

function output(command, commandArgs, cwd = repoRoot) {
  return execFileSync(command, commandArgs, { cwd, encoding: 'utf8' }).trim();
}

function fail(message) {
  console.error(`\nRelease aborted: ${message}\n`);
  process.exit(1);
}

const branch = output('git', ['rev-parse', '--abbrev-ref', 'HEAD']);
if (branch !== 'main') fail(`releases must be created from main (current branch: ${branch}).`);

console.log('==> Rebuilding package data');
run('npm', ['run', 'build:data']);

console.log('==> Running package tests');
run('npm', ['test']);

const dirty = output('git', ['status', '--porcelain']);
if (dirty) {
  console.error(dirty);
  fail('working tree is not clean after data rebuild. Commit or discard changes first.');
}

if (first) {
  const existingTag = output('git', ['tag', '--list', `v${currentVersion}`]);
  if (existingTag) fail(`tag v${currentVersion} already exists. Use a version bump instead.`);

  console.log(`==> Creating initial tag v${currentVersion}`);
  run('git', [
    'tag',
    '-a',
    `v${currentVersion}`,
    '-m',
    `Release @uselodger/nigeria-locations@${currentVersion}`,
  ], repoRoot);
} else {
  console.log(`==> Bumping version (${requested}) and creating tag`);
  run('npm', ['version', requested, '--no-git-tag-version']);

  const nextVersion = JSON.parse(readFileSync(packageJsonPath, 'utf8')).version;
  const nextTag = `v${nextVersion}`;

  run('git', ['add', 'packages/nigeria-locations/package.json'], repoRoot);
  run('git', [
    'commit',
    '-m',
    `chore: release @uselodger/nigeria-locations@${nextVersion}`,
  ], repoRoot);
  run('git', [
    'tag',
    '-a',
    nextTag,
    '-m',
    `Release @uselodger/nigeria-locations@${nextVersion}`,
  ], repoRoot);
}

const version = first
  ? currentVersion
  : JSON.parse(readFileSync(packageJsonPath, 'utf8')).version;
const tag = `v${version}`;

console.log(`==> Pushing main and ${tag}`);
run('git', ['push', 'origin', 'main'], repoRoot);
run('git', ['push', 'origin', tag], repoRoot);

console.log(`\nReleased ${tag}.`);
console.log('The publish-npm workflow will publish it to @uselodger automatically.');
console.log(`Verify: https://www.npmjs.com/package/@uselodger/nigeria-locations/v/${version}`);
