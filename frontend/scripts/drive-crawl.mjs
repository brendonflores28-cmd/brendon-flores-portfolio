// Crawl a public Google Drive folder (no auth) and optionally download its files.
// Usage: node scripts/drive-crawl.mjs <folderId> <outDir> [--download]
import fs from 'node:fs'
import path from 'node:path'

const [root, outDir, flag] = process.argv.slice(2)
const dl = flag === '--download'
const decode = (s) => s.replace(/&amp;/g, '&').replace(/&#39;/g, "'").replace(/&quot;/g, '"').replace(/&lt;/g, '<').replace(/&gt;/g, '>')
const clean = (s) => s.replace(/[<>:"/\\|?*]/g, '_').trim()

async function list(id) {
  const r = await fetch(`https://drive.google.com/embeddedfolderview?id=${id}`)
  const html = await r.text()
  const items = []
  const re = /<div class="flip-entry" id="entry-([^"]+)"[\s\S]*?<a href="([^"]+)"[\s\S]*?flip-entry-title">([^<]*)</g
  let m
  while ((m = re.exec(html))) items.push({ id: m[1], isDir: /\/folders\//.test(m[2]), name: decode(m[3]) })
  return items
}

const tree = []
const seen = new Set()
async function walk(id, rel) {
  for (const it of await list(id)) {
    let p = path.posix.join(rel, clean(it.name))
    for (let n = 2; seen.has(p.toLowerCase()); n++) p = path.posix.join(rel, clean(it.name) + ' (' + n + ')')
    seen.add(p.toLowerCase())
    if (it.isDir) { tree.push({ dir: p, id: it.id }); await walk(it.id, p) }
    else tree.push({ file: p, id: it.id })
  }
}

async function download(id, dest) {
  if (fs.existsSync(dest) && fs.statSync(dest).size > 0) return 'skip'
  fs.mkdirSync(path.dirname(dest), { recursive: true })
  const r = await fetch(`https://drive.usercontent.google.com/download?id=${id}&export=download&confirm=t`, { redirect: 'follow' })
  if (!r.ok || /text\/html/.test(r.headers.get('content-type') || '')) return 'fail ' + r.status
  const tmp = dest + '.part'
  const ws = fs.createWriteStream(tmp)
  const reader = r.body.getReader()
  for (;;) { const { done, value } = await reader.read(); if (done) break; if (!ws.write(value)) await new Promise((res) => ws.once('drain', res)) }
  await new Promise((res) => ws.end(res))
  fs.renameSync(tmp, dest)
  return 'ok ' + (fs.statSync(dest).size / 1048576).toFixed(1) + 'MB'
}

await walk(root, '')
fs.mkdirSync(outDir, { recursive: true })
fs.writeFileSync(path.join(outDir, '_tree.json'), JSON.stringify(tree, null, 1))
console.log('entries:', tree.length, 'files:', tree.filter((t) => t.file).length)
if (dl) {
  const files = tree.filter((t) => t.file)
  let i = 0
  const q = [...files]
  await Promise.all(Array.from({ length: 3 }, async () => {
    while (q.length) {
      const f = q.shift()
      const res = await download(f.id, path.join(outDir, f.file))
      console.log(++i + '/' + files.length, res, f.file)
    }
  }))
}
