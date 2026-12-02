// Builds optimized web media + src/data/media.json from the original portfolio folders.
// Usage: node scripts/optimize-media.mjs [images|videos|all]
import sharp from 'sharp'
import { execFileSync } from 'node:child_process'
import fs from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const here = path.dirname(fileURLToPath(import.meta.url))
const ROOT = path.resolve(here, '../../..')
const OUT = path.resolve(here, '../public/media')
const DATA = path.resolve(here, '../src/data/media.json')
const mode = process.argv[2] || 'all'

const GD = path.join(ROOT, 'GRAPHIC DESIGNS')
const natural = (a, b) => a.localeCompare(b, undefined, { numeric: true })
const list = (dir) => fs.readdirSync(dir).filter((f) => /\.(png|jpe?g)$/i.test(f)).sort(natural)

const imageGroups = [
  { cat: 'graphics', dir: 'GRAPHICS', label: 'Graphic', order: 'desc-first' },
  { cat: 'thumbnail', dir: 'THUMBNAILS/MONEY CONTENT', label: 'Money content thumbnail' },
  { cat: 'thumbnail', dir: 'THUMBNAILS/PETS CONTENT', label: 'Pets content thumbnail' },
  { cat: 'thumbnail', dir: 'THUMBNAILS/ISOMETRIC 3D ILLUSTRATION', label: 'Isometric 3D thumbnail' },
  { cat: 'book', dir: 'BOOK_PAGES', label: 'Book page' },
  { cat: 'logo', dir: 'LOGO', label: 'Logo' },
]

const videos = [
  ['AI Generated/Centra-Tek Podcast .mp4', 'Centra-Tek Podcast', 'ai', 'Centra-Tek Podcast.jpg'],
  ['AI Generated/lv_0_20260824023545.mp4', 'Podcast Video', 'ai', 'Podcast Video.jpg'],
  ['ANNIVERSARY SIGN.mp4', 'Anniversary Sign', 'edit', 'ANNIVERSARY SIGN.jpg'],
  ['Sample edit video 1.mp4', 'Sample Edit 1', 'edit', 'Sample edit video 1.jpg'],
  ['DEMO VIDEO.mp4', 'Demo Video', 'edit', 'DEMO VIDEO.jpg'],
  ['Ghibli Cooking.mp4', 'Ghibli Cooking', 'edit', 'Ghibli Cooking.jpg'],
  ['Behind the scene.mp4', 'Behind the Scene', 'edit', 'Behind the scene.jpg'],
  ['AI Generated/Fathers Love.mp4', "Father's Love", 'ai', 'Fathers Love.jpg'],
  ['AI Generated/Luna and Kai.mp4', 'Luna and Kai', 'ai', 'Luna and Kai.jpg'],
  ['AI Generated/Snowy_.mp4', 'Snowy', 'ai', 'Snowy_.jpg'],
  ['AI Generated/Random.mp4', 'Random', 'ai', 'Random.jpg'],
  ['AI Generated/Realistic_.mp4', 'Realistic', 'ai', 'Realistic_.jpg'],
  ['AI Generated/Asmr.mp4', 'ASMR', 'ai', 'Asmr.jpg'],
  ['AI Generated/Satisfying ASMR.mp4', 'Satisfying ASMR', 'ai', 'Satisfying ASMR.jpg'],
  ['AI Generated/Satisfying ASMR(1).mp4', 'Satisfying ASMR 2', 'ai', 'Satisfying ASMR(1).jpg'],
  ['AI Generated/Poor Hungry Baby Panda.mp4', 'Poor Hungry Baby Panda', 'ai', 'Poor Hungry Baby Panda.jpg'],
]

const slug = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')
const mk = (d) => fs.mkdirSync(d, { recursive: true })
const prev = fs.existsSync(DATA) ? JSON.parse(fs.readFileSync(DATA, 'utf8')) : {}
const out = { images: prev.images || [], videos: prev.videos || [], misc: prev.misc || {} }

async function pool(items, n, fn) {
  const q = [...items]
  await Promise.all(Array.from({ length: n }, async () => { while (q.length) await fn(q.shift()) }))
}

async function doImages() {
  mk(OUT + '/img')
  const jobs = []
  for (const g of imageGroups) {
    let files = list(path.join(GD, g.dir))
    if (g.order === 'desc-first') { // original shows 24, 23 first then 1..22
      const hi = files.filter((f) => /^(23|24)\./.test(f)).sort((a, b) => natural(b, a))
      files = [...hi, ...files.filter((f) => !/^(23|24)\./.test(f))]
    }
    files.forEach((f, i) => jobs.push({ g, f, i }))
  }
  const res = []
  await pool(jobs, 6, async ({ g, f, i }) => {
    const src = path.join(GD, g.dir, f)
    const id = slug(`${g.dir}-${f.replace(/\.[^.]+$/, '')}`)
    const meta = await sharp(src).metadata()
    const grid = `img/${id}-g.webp`, full = `img/${id}-l.webp`
    const base = sharp(src).rotate()
    await base.clone().resize({ width: 640, withoutEnlargement: true }).webp({ quality: 74, effort: 5 }).toFile(path.join(OUT, grid))
    await base.clone().resize({ width: 1600, withoutEnlargement: true }).webp({ quality: 80, effort: 5 }).toFile(path.join(OUT, full))
    res.push({ id, cat: g.cat, alt: `${g.label} ${i + 1}`, grid, full, w: meta.width, h: meta.height, _o: jobs.findIndex((j) => j.g === g && j.f === f) })
    process.stdout.write('.')
  })
  out.images = res.sort((a, b) => a._o - b._o).map(({ _o, ...r }) => r)

  // profile, resume preview
  await sharp(path.join(ROOT, 'assets/images/profile/PROFILEDP.png')).resize({ width: 900 }).webp({ quality: 82 }).toFile(path.join(OUT, 'profile.webp'))
  const pm = await sharp(path.join(ROOT, 'assets/images/profile/PROFILEDP.png')).metadata()
  await sharp(path.join(ROOT, 'assets/thumbnails/resume-preview.png')).resize({ width: 900 }).webp({ quality: 82 }).toFile(path.join(OUT, 'resume-preview.webp'))
  mk(path.resolve(OUT, '../files'))
  fs.copyFileSync(path.join(ROOT, 'assets/resume/BRENDON FLORES RESUME 2025.pdf'), path.resolve(OUT, '../files/Brendon-Flores-Resume.pdf'))
  out.misc = { profile: { src: 'profile.webp', w: 900, h: Math.round((900 * pm.height) / pm.width) }, resumePreview: 'resume-preview.webp' }
  console.log('\nimages done:', out.images.length)
}

function probe(file) {
  const j = JSON.parse(execFileSync('ffprobe', ['-v', 'error', '-select_streams', 'v:0', '-show_entries', 'stream=width,height:format=duration', '-of', 'json', file]).toString())
  return { w: j.streams[0].width, h: j.streams[0].height, d: Math.round(parseFloat(j.format.duration)) }
}

async function doVideos() {
  mk(OUT + '/video'); mk(OUT + '/poster')
  const res = []
  for (const [file, title, kind, thumb] of videos) {
    const src = path.join(ROOT, 'Video Samples', file)
    const id = slug(title)
    const m = probe(src)
    const dest = path.join(OUT, 'video', id + '.mp4')
    if (!fs.existsSync(dest)) {
      const portrait = m.h > m.w
      const vf = portrait ? "scale='min(720,iw)':-2" : "scale='min(1280,iw)':-2"
      execFileSync('ffmpeg', ['-y', '-v', 'error', '-i', src, '-vf', vf, '-c:v', 'libx264', '-preset', 'medium', '-crf', '27', '-maxrate', '2200k', '-bufsize', '4400k', '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-b:a', '96k', '-movflags', '+faststart', dest], { stdio: 'inherit' })
    }
    const o = probe(dest)
    await sharp(path.join(ROOT, 'assets/thumbnails', thumb)).resize({ width: 560 }).webp({ quality: 74 }).toFile(path.join(OUT, 'poster', id + '.webp'))
    res.push({ id, title, kind, src: `video/${id}.mp4`, poster: `poster/${id}.webp`, w: o.w, h: o.h, d: o.d, mb: +(fs.statSync(dest).size / 1048576).toFixed(1) })
    console.log('video', id, res.at(-1).mb + 'MB')
  }
  out.videos = res
}

mk(path.dirname(DATA))
if (mode === 'images' || mode === 'all') await doImages()
if (mode === 'videos' || mode === 'all') await doVideos()
fs.writeFileSync(DATA, JSON.stringify(out))
console.log('manifest written')
