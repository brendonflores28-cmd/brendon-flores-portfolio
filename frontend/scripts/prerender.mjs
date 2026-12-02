// Renders the Vue app to static HTML at build time so Google (and social previews) get the full page,
// not an empty <div id="app">. The browser still mounts the app normally on top of it.
import fs from 'node:fs'
import path from 'node:path'
import { pathToFileURL, fileURLToPath } from 'node:url'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const entry = path.join(root, 'dist-ssr', 'entry-server.js')
const html = fs.readFileSync(path.join(root, 'dist', 'index.html'), 'utf8')
const { render } = await import(pathToFileURL(entry).href)
const app = await render()
if (!html.includes('<div id="app"></div>')) throw new Error('mount point not found')
fs.writeFileSync(path.join(root, 'dist', 'index.html'), html.replace('<div id="app"></div>', `<div id="app">${app}</div>`))
console.log('prerendered', app.length, 'chars')
