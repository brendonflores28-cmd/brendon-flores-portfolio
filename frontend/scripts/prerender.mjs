// Renders the Vue pages to static HTML at build time so Google (and social previews) get the full page,
// not an empty <div id="app">. The browser still mounts the app normally on top of it.
import fs from 'node:fs'
import path from 'node:path'
import { pathToFileURL, fileURLToPath } from 'node:url'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const { render, renderProject } = await import(pathToFileURL(path.join(root, 'dist-ssr', 'entry-server.js')).href)

for (const [file, fn] of [
  ['dist/index.html', render],
  ['dist/projects/kawasaki-z800/index.html', renderProject],
]) {
  const p = path.join(root, file)
  const html = fs.readFileSync(p, 'utf8')
  if (!html.includes('<div id="app"></div>')) throw new Error('mount point not found in ' + file)
  const app = await fn()
  fs.writeFileSync(p, html.replace('<div id="app"></div>', `<div id="app">${app}</div>`))
  console.log('prerendered', file, app.length, 'chars')
}
