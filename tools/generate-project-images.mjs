#!/usr/bin/env node
/**
 * Generate the six project photographs for /projects/ via OpenRouter.
 *
 * Why this script exists instead of a DSH provider entry:
 * DSH is an agent harness — it sends text/images TO a model and reads text
 * back. Its pi-ai adapter has no `output` modality field (verified in
 * dsh-llm-pi-ai/src/config.ts, v0.2.2-rc.5: `input` exists, `output` does
 * not), so registering `black-forest-labs/flux-3-1-image` in
 * cordis.patch.yml would surface the model in the picker and then fail on
 * every request. Image generation is a batch job, not a conversation, so it
 * belongs in a script.
 *
 * Usage:
 *   node tools/generate-project-images.mjs              # all six
 *   node tools/generate-project-images.mjs 1 4          # only #1 and #4
 *   node tools/generate-project-images.mjs --dry-run    # show what would run
 *   node tools/generate-project-images.mjs --list       # list model options
 *
 * Output: wp-content/uploads/projects/project-NN-slug.jpg
 *
 * Credential resolution order:
 *   1. $OPENROUTER_API_KEY
 *   2. $DSH_HOME/.credentials.yaml → refs.OPENROUTER_API_KEY (default ~/.dsh)
 *
 * The key is never printed.
 */

import { readFileSync, mkdirSync, writeFileSync, existsSync } from 'node:fs';
import { homedir } from 'node:os';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const HERE = dirname(fileURLToPath(import.meta.url));
const REPO = join(HERE, '..');
const OUT_DIR = join(REPO, 'wp-content/uploads/projects');

/* ── Model ────────────────────────────────────────────────────────────────
 * FLUX 3.1 is the best fit for documentary industrial photography: it takes
 * an explicit `aspect_ratio`, a `resolution` tier, and an `output_format`,
 * so the images come out already shaped for the ae-project__media slot and
 * do not need cropping. Override with --model=<id>.
 *
 * Alternatives, if this one disappoints (ids verified against
 * https://openrouter.ai/api/v1/images/models):
 *   bytedance-seed/seedream-5-5          cheaper, 1K–2K
 *   google/gemini-3-pro-image-preview    better lighting, much pricier
 */
const MODEL = argValue('--model') ?? 'black-forest-labs/flux-3-1-image';

/* ── The six images ───────────────────────────────────────────────────────
 * Two rules shape every prompt, both from the project brief §3:
 *   1. No logos, no readable company names, no faces, no legible text.
 *      Testimonial documents in the client PDF name real clients (Three60,
 *      Singgar Mulia, Jadestone, IMEC, Phoenix Manpower) and are NDA-risky.
 *   2. Navy/slate palette, restrained and technical — not cinematic. The
 *      site's palette is #0A1A2F navy with amber reserved for CTAs, so a
 *      warm-teal stock-photo look would clash.
 */
const JOBS = [
  {
    n: 1,
    slug: 'feasibility',
    ratio: '16:9',
    prompt:
      'Aerial photograph of a large onshore natural gas processing plant at blue hour, ' +
      'taken from a drone at a 45-degree angle. Long rows of pressure vessels, pipe racks ' +
      'and a flare tower recede into the distance. Warm industrial lighting glows against a ' +
      'deep navy sky. No logos, no brand signage, no readable text, no people. Photorealistic, ' +
      'sharp, documentary style, cool navy and steel grey palette with small warm accent lights.',
  },
  {
    n: 2,
    slug: 'feed',
    ratio: '4:3',
    prompt:
      'Close-up industrial photograph of a refinery piping rack, showing insulated pipework, ' +
      'flanges and valves in tight repetition receding toward a vanishing point. Steel grey and ' +
      'navy tones, overcast diffuse light. Technical and precise rather than dramatic. ' +
      'No logos, no signage, no readable text, no people. Photorealistic, high detail.',
  },
  {
    n: 3,
    slug: 'detailed-engineering',
    ratio: '4:3',
    prompt:
      'Photograph of a tall distillation column and pressure vessels in a petrochemical plant, ' +
      'seen from ground level looking up, against a soft dusk sky. Symmetrical composition. ' +
      'Muted navy, slate and steel colours. No logos, no brand marks, no readable text, ' +
      'no people. Photorealistic, documentary industrial style.',
  },
  {
    n: 4,
    slug: 'offshore',
    ratio: '16:9',
    prompt:
      'Offshore oil and gas production platform seen from a distance at dusk, calm sea, ' +
      'horizon line low in frame. The structure reads as a dark silhouette with small warm ' +
      'lights. No logos, no flags, no readable text, no people. Photorealistic, restrained ' +
      'colour, navy and grey with minimal warm accents.',
  },
  {
    n: 5,
    slug: 'residential',
    ratio: '16:9',
    prompt:
      'Architectural photograph of a modern low-rise residential housing cluster in Indonesia — ' +
      'clean geometric facades, tropical landscaping, paved access road, no people. Late ' +
      'afternoon soft light. Realistic architectural render quality, NOT cartoon, NOT glossy CGI. ' +
      'Muted materials: concrete, glass, dark metal roofs. No logos, no readable street signs or text.',
  },
  {
    n: 6,
    slug: 'jetty',
    ratio: '16:9',
    prompt:
      'Photograph of an industrial marine jetty with loading arms extending over calm water ' +
      'toward a moored vessel at blue hour. Viewed from shore, wide composition. Muted navy, ' +
      'steel and grey palette. No logos, no flag, no ship name, no readable text. ' +
      'Photorealistic, documentary style.',
  },
];

/* ── Args ─────────────────────────────────────────────────────────────── */
function argValue(flag) {
  const hit = process.argv.find((a) => a.startsWith(flag + '='));
  return hit ? hit.slice(flag.length + 1) : undefined;
}
const DRY = process.argv.includes('--dry-run');
const LIST = process.argv.includes('--list');
const wanted = process.argv
  .slice(2)
  .filter((a) => /^\d+$/.test(a))
  .map(Number);

/* ── Credential ───────────────────────────────────────────────────────── */
function loadKey() {
  if (process.env.OPENROUTER_API_KEY) return process.env.OPENROUTER_API_KEY;

  const home = process.env.DSH_HOME ?? join(homedir(), '.dsh');
  const file = join(home, '.credentials.yaml');
  if (!existsSync(file)) return null;

  // Minimal read of the shape DSH writes:
  //   refs:
  //     OPENROUTER_API_KEY: <secret>
  // Avoids a YAML dependency for one value.
  const text = readFileSync(file, 'utf8');
  const lines = text.split('\n');
  let inRefs = false;
  for (const line of lines) {
    if (/^refs:\s*$/.test(line)) { inRefs = true; continue; }
    if (inRefs) {
      if (/^\S/.test(line)) break; // left the refs block
      const m = line.match(/^\s+OPENROUTER_API_KEY:\s*(.+?)\s*$/);
      if (m) return m[1].replace(/^["']|["']$/g, '');
    }
  }
  return null;
}

/* ── Generate one image ───────────────────────────────────────────────── */
async function generate(job, key, attempt = 1) {
  const body = {
    model: MODEL,
    prompt: job.prompt,
    aspect_ratio: job.ratio,
    resolution: '1K',
    output_format: 'jpeg',
    n: 1,
  };

  const res = await fetch('https://openrouter.ai/api/v1/images/generations', {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${key}`,
      'Content-Type': 'application/json',
      'HTTP-Referer': 'https://salman-rekacipta.co.id',
      // Header values must be ByteString-safe (latin1). An em-dash here fails
      // the whole request with "character at index N has a value of 8212",
      // so keep this ASCII-only.
      'X-Title': 'Salman Solusi Rekacipta - project imagery',
    },
    body: JSON.stringify(body),
  });

  if (res.status === 429 && attempt <= 3) {
    const wait = attempt * 5000;
    console.log(`    rate limited, retrying in ${wait / 1000}s…`);
    await new Promise((r) => setTimeout(r, wait));
    return generate(job, key, attempt + 1);
  }

  if (!res.ok) {
    const detail = await res.text();
    throw new Error(`HTTP ${res.status}: ${detail.slice(0, 400)}`);
  }

  const json = await res.json();
  const item = json?.data?.[0];
  const b64 = item?.b64_json;
  const url = item?.url;

  let bytes;
  if (b64) {
    bytes = Buffer.from(b64, 'base64');
  } else if (url) {
    const img = await fetch(url);
    if (!img.ok) throw new Error(`image download failed: HTTP ${img.status}`);
    bytes = Buffer.from(await img.arrayBuffer());
  } else {
    throw new Error(`no image in response: ${JSON.stringify(json).slice(0, 300)}`);
  }

  const name = `project-${String(job.n).padStart(2, '0')}-${job.slug}.jpg`;
  writeFileSync(join(OUT_DIR, name), bytes);
  return { name, kb: Math.round(bytes.length / 1024) };
}

/* ── Main ─────────────────────────────────────────────────────────────── */
async function main() {
  console.log(`model:  ${MODEL}`);
  console.log(`out:    ${OUT_DIR}\n`);

  if (LIST) {
    console.log('candidate image models (see the full list at');
    console.log('https://openrouter.ai/api/v1/images/models):\n');
    for (const id of [
      'black-forest-labs/flux-3-1-image',
      'black-forest-labs/flux.2-pro',
      'bytedance-seed/seedream-5-5',
      'google/gemini-3-pro-image-preview',
      'google/gemini-nano-banana-2.1',
    ]) {
      console.log(`  ${id === MODEL ? '*' : ' '} ${id}`);
    }
    return;
  }

  const jobs = wanted.length ? JOBS.filter((j) => wanted.includes(j.n)) : JOBS;
  if (!jobs.length) {
    console.error(`no matching jobs. valid numbers: ${JOBS.map((j) => j.n).join(', ')}`);
    process.exit(1);
  }

  if (DRY) {
    for (const j of jobs) {
      console.log(`#${j.n} ${j.slug} (${j.ratio})`);
      console.log(`    ${j.prompt.slice(0, 90)}…\n`);
    }
    console.log('dry run — nothing sent, nothing written.');
    return;
  }

  const key = loadKey();
  if (!key) {
    console.error(
      'No OpenRouter key found.\n' +
      'Set OPENROUTER_API_KEY, or ensure ~/.dsh/.credentials.yaml has\n' +
      'refs.OPENROUTER_API_KEY (DSH writes it there when you save the key\n' +
      'on Settings → Models).'
    );
    process.exit(1);
  }

  mkdirSync(OUT_DIR, { recursive: true });

  let ok = 0;
  const failed = [];
  for (const job of jobs) {
    process.stdout.write(`#${job.n} ${job.slug} … `);
    try {
      const { name, kb } = await generate(job, key);
      console.log(`ok  ${name} (${kb} KB)`);
      ok++;
    } catch (err) {
      console.log(`FAILED\n    ${err.message}`);
      failed.push(job.n);
    }
  }

  console.log(`\n${ok}/${jobs.length} generated.`);
  if (failed.length) {
    console.log(`failed: ${failed.join(', ')} — re-run as: node tools/generate-project-images.mjs ${failed.join(' ')}`);
    process.exit(1);
  }
  console.log('\nNext: wire these into patterns/projects-grid.php and rebuild.');
}

main().catch((err) => {
  console.error('\nunexpected failure:', err.message);
  process.exit(1);
});
