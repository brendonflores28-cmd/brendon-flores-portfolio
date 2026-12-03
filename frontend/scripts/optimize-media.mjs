// Turns the downloaded Google Drive tree (see drive-crawl.mjs) into optimized web media + src/data/media.json.
// Usage: node scripts/optimize-media.mjs <driveDir>
import sharp from 'sharp'
import { execFileSync } from 'node:child_process'
import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const here = path.dirname(fileURLToPath(import.meta.url))
const SRC = path.resolve(process.argv[2] || '')
const OUT = path.resolve(here, '../public/media')
const FILES = path.resolve(here, '../public/files')
const DATA = path.resolve(here, '../src/data/media.json')
const tree = JSON.parse(fs.readFileSync(path.join(SRC, '_tree.json'), 'utf8'))

const natural = (a, b) => a.localeCompare(b, undefined, { numeric: true, sensitivity: 'base' })
const slug = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
const mk = (d) => fs.mkdirSync(d, { recursive: true })

function kindOf(file) {
  const b = Buffer.alloc(16)
  const fd = fs.openSync(file, 'r'); fs.readSync(fd, b, 0, 16, 0); fs.closeSync(fd)
  if (b[0] === 0x89 && b[1] === 0x50) return 'image'
  if (b[0] === 0xff && b[1] === 0xd8) return 'image'
  if (b.toString('ascii', 0, 4) === 'RIFF' && b.toString('ascii', 8, 12) === 'WEBP') return 'image'
  if (b.toString('ascii', 4, 8) === 'ftyp' || b.toString('hex', 0, 4) === '1a45dfa3') return 'video'
  if (b.toString('ascii', 0, 4) === '%PDF') return 'pdf'
  return 'other'
}

function prettyTitle(name) {
  let t = name.replace(/\.(mp4|mov|png|jpe?g|webp|pdf)$/i, '').replace(/#\w+/g, '').replace(/^[.\s_-]+/, '').replace(/[_]+/g, ' ').trim()
  if (/^\d+$/.test(t)) t = 'Video ' + t
  if (t.length > 40) t = t.slice(0, 40).replace(/\s+\S*$/, '') + '…'
  return t.split(' ').map((w) => (w === w.toUpperCase() || w === w.toLowerCase() ? w.charAt(0).toUpperCase() + w.slice(1).toLowerCase() : w)).join(' ')
}

function probe(file) {
  const j = JSON.parse(execFileSync('ffprobe', ['-v', 'error', '-select_streams', 'v:0', '-show_entries', 'stream=width,height:format=duration', '-of', 'json', file]).toString())
  return { w: j.streams[0].width, h: j.streams[0].height, d: Math.round(parseFloat(j.format.duration || 0)) }
}

async function pool(items, n, fn) {
  const q = [...items]
  await Promise.all(Array.from({ length: n }, async () => { while (q.length) await fn(q.shift()) }))
}

fs.rmSync(OUT, { recursive: true, force: true })
mk(OUT + '/img'); mk(OUT + '/video'); mk(OUT + '/poster'); mk(FILES)

// Group files by folder path, keeping the Drive's folder order.
const files = tree.filter((t) => t.file)
const folders = []
for (const f of files) {
  const dir = f.file.split('/').slice(0, -1).join('/')
  let g = folders.find((x) => x.dir === dir)
  if (!g) folders.push((g = { dir, files: [] }))
  g.files.push(f)
}

const sections = []
const used = new Set()
let resume = null

for (const g of folders) {
  const parts = g.dir.split('/').filter(Boolean)
  const secName = parts[0] || 'Loose'
  const groupName = parts.slice(1).join(' / ')
  let sec = sections.find((s) => s.name === secName)
  if (!sec) sections.push((sec = { id: slug(secName), name: secName, groups: [] }))

  const items = []
  const sorted = [...g.files].sort((a, b) => natural(path.basename(a.file), path.basename(b.file)))
  await pool(sorted, 3, async (f) => {
    let abs = path.join(SRC, f.file)
    if (!fs.existsSync(abs)) return
    const buf = fs.readFileSync(abs) // read via buffer: Windows drops trailing dots in names like 'S2.'
    const tmpIn = path.join(SRC, '..', 'tmp-' + slug(f.file))
    fs.writeFileSync(tmpIn, buf); abs = tmpIn
    const kind = kindOf(abs)
    let id = slug(f.file); while (used.has(id)) id += '-x'; used.add(id)
    const title = prettyTitle(path.basename(f.file))
    const idx = sorted.indexOf(f)
    if (kind === 'image') {
      const base = sharp(abs).rotate()
      const meta = await sharp(abs).metadata()
      const w = meta.autoOrient?.width || meta.width, h = meta.autoOrient?.height || meta.height
      await base.clone().resize({ width: 640, withoutEnlargement: true }).webp({ quality: 74, effort: 5 }).toFile(`${OUT}/img/${id}-g.webp`)
      await base.clone().resize({ width: 1600, withoutEnlargement: true }).webp({ quality: 80, effort: 5 }).toFile(`${OUT}/img/${id}-l.webp`)
      items[idx] = { kind: 'image', id, title, grid: `img/${id}-g.webp`, full: `img/${id}-l.webp`, w, h }
    } else if (kind === 'video') {
      const m = probe(abs)
      const dest = `${OUT}/video/${id}.mp4`
      const vf = m.h > m.w ? "scale='min(720,iw)':-2" : "scale='min(1280,iw)':-2"
      execFileSync('ffmpeg', ['-y', '-v', 'error', '-i', abs, '-vf', vf, '-c:v', 'libx264', '-preset', 'medium', '-crf', '27', '-maxrate', '2200k', '-bufsize', '4400k', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '96k', '-movflags', '+faststart', dest], { stdio: 'inherit' })
      const tmp = `${OUT}/poster/${id}.png`
      execFileSync('ffmpeg', ['-y', '-v', 'error', '-ss', String(Math.min(1, Math.max(0, m.d / 4))), '-i', dest, '-frames:v', '1', tmp])
      await sharp(tmp).resize({ width: 560 }).webp({ quality: 74 }).toFile(`${OUT}/poster/${id}.webp`)
      fs.rmSync(tmp)
      const o = probe(dest)
      items[idx] = { kind: 'video', id, title, src: `video/${id}.mp4`, poster: `poster/${id}.webp`, w: o.w, h: o.h, d: o.d, mb: +(fs.statSync(dest).size / 1048576).toFixed(1) }
      console.log('video', id, items[idx].mb + 'MB')
    } else if (kind === 'pdf') {
      fs.copyFileSync(abs, `${FILES}/Brendon-Flores-Resume.pdf`)
      resume = { file: 'files/Brendon-Flores-Resume.pdf' }; sec.resume = true
    } else {
      console.log('skipped (unknown type):', f.file)
    }
    fs.rmSync(tmpIn, { force: true })
  })
  const clean = items.filter(Boolean)
  clean.forEach((it, n) => { if (it.kind === 'image') it.title = (groupName || secName).replace(/^THUMBNAILS \/ /, '') + ' ' + (n + 1); else if (/^(Video )?\d+/.test(it.title) || /(\d+)/.test(it.title)) it.title = 'Sample ' + (n + 1) })
  const relabel = { 'AI Generated': 'Edited reels', 'Mixed Ai and Real': 'Mixed edits' }
  const label = secName === 'Video Samples' ? relabel[groupName] || groupName || 'Real footage' : groupName || null
  if (clean.length) sec.groups.push({ label, items: clean })
}

fs.writeFileSync(DATA, JSON.stringify({ sections: sections.filter((s) => s.groups.length || s.resume), resume }))
console.log('sections:', sections.map((s) => `${s.name}(${s.groups.reduce((n, g) => n + g.items.length, 0)})`).join(', '), '| resume:', !!resume)
