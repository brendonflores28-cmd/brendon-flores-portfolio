<script setup>
import { ref, computed, watch, nextTick, onBeforeUnmount } from 'vue'

const A = '../../media/kawasaki/'
const styles = [
  { n: 1, name: 'Light grey, B&W bike, red condensed type', alt: 'Kawasaki Z800 poster, style 1: light grey background, black and white bike, red condensed headline' },
  { n: 2, name: 'Black, yellow type, warm glow', alt: 'Kawasaki Z800 poster, style 2: black background, yellow type, warm glow behind the bike' },
  { n: 3, name: 'Cream, serif type, gold tone', alt: 'Kawasaki Z800 poster, style 3: cream background, serif type, gold colour tone' },
  { n: 4, name: 'Red, heavy black type, yellow duotone', alt: 'Kawasaki Z800 poster, style 4: red background, heavy black type, yellow duotone bike' },
  { n: 5, name: 'White minimal, fading bike, split light type', alt: 'Kawasaki Z800 poster, style 5: white minimal layout, fading bike, split light type' },
].map((s) => ({ ...s, sm: `${A}style-${s.n}-sm.webp`, full: `${A}style-${s.n}.webp`, png: `${A}png/kawasaki-z800-style-${s.n}.png` }))

const theme = ref(typeof document !== 'undefined' ? document.documentElement.dataset.theme || 'light' : 'light')
function toggleTheme() {
  theme.value = theme.value === 'dark' ? 'light' : 'dark'
  document.documentElement.dataset.theme = theme.value
  try { localStorage.setItem('theme', theme.value) } catch (e) { /* storage unavailable */ }
}

const open = ref(null)
const current = computed(() => (open.value === null ? null : styles[open.value]))
const closeBtn = ref(null)
let lastFocus = null
function show(i) {
  lastFocus = document.activeElement
  open.value = i
  document.documentElement.style.overflow = 'hidden'
  nextTick(() => closeBtn.value?.focus())
}
function close() {
  open.value = null
  document.documentElement.style.overflow = ''
  lastFocus?.focus?.()
}
const step = (d) => { open.value = (open.value + d + styles.length) % styles.length }
function onKey(e) {
  if (e.key === 'Escape') close()
  else if (e.key === 'ArrowRight') step(1)
  else if (e.key === 'ArrowLeft') step(-1)
}
watch(open, (v) => {
  if (v === null) window.removeEventListener('keydown', onKey)
  else window.addEventListener('keydown', onKey)
})
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.style.overflow = ''
})
</script>

<template>
  <header class="bar">
    <div class="wrap">
      <a href="../../" class="name">Brendon Flores</a>
      <div class="ctrl">
        <a class="back" href="../../#projects">&larr; All work</a>
        <button :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'" @click="toggleTheme">{{ theme === 'dark' ? 'Light' : 'Dark' }}</button>
      </div>
    </div>
  </header>

  <main>
    <section class="proj-head">
      <div class="wrap">
        <p class="mono crumbs"><a href="../../#projects">Projects</a> / Graphic design</p>
        <h1>Kawasaki Z800<span>5 styles, one photo</span></h1>
        <div class="two proj-intro">
          <p class="prose">One photo of a red and black Kawasaki Z800, cut out onto a transparent background, then restyled five different ways. Each version changes the colour grade, background, typeface, layout and lighting.</p>
          <dl class="rows proj-meta">
            <div class="row"><dt>Type</dt><dd>Poster series, 1080 x 1350</dd></div>
            <div class="row"><dt>Tools</dt><dd>Claude, AI cutout, HTML canvas for layout and colour grading</dd></div>
            <div class="row"><dt>Output</dt><dd>5 posters, 4:5</dd></div>
          </dl>
        </div>
      </div>
    </section>

    <section class="sec">
      <div class="wrap">
        <div class="sec-head"><div><h2>Before and after</h2></div></div>
        <div class="ba">
          <figure class="fig">
            <span class="ph" style="aspect-ratio: 9 / 16"><img :src="A + 'original.webp'" alt="Original photo of a red and black Kawasaki Z800 before any editing" width="800" height="1422" loading="lazy" decoding="async" /></span>
            <figcaption class="cap mono"><span>Before</span><span>Original photo</span></figcaption>
          </figure>
          <figure class="fig">
            <button type="button" class="ph" style="aspect-ratio: 4 / 5" :aria-label="'Enlarge ' + styles[0].alt" @click="show(0)"><img :src="styles[0].full" :alt="styles[0].alt" width="1080" height="1350" loading="lazy" decoding="async" /></button>
            <figcaption class="cap mono"><span>After</span><span>Style 1</span></figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="sec">
      <div class="wrap">
        <div class="sec-head"><div><h2>The five styles</h2></div></div>
        <ul class="five">
          <li v-for="(s, i) in styles" :key="s.n" class="fig">
            <button type="button" class="ph" style="aspect-ratio: 4 / 5" :aria-label="'Enlarge style ' + s.n" @click="show(i)"><img :src="s.sm" :alt="s.alt" width="540" height="675" loading="lazy" decoding="async" /></button>
            <p class="cap mono"><span>Style {{ s.n }}</span><span>{{ s.name }}</span></p>
          </li>
        </ul>
      </div>
    </section>
  </main>

  <footer><div class="wrap mono"><a href="../../#projects">&larr; Back to all work</a><span>&copy; {{ new Date().getFullYear() }} Brendon Flores. All rights reserved.</span></div></footer>

  <div v-if="current" class="modal" role="dialog" aria-modal="true" :aria-label="'Style ' + current.n" @click.self="close">
    <button ref="closeBtn" class="x" aria-label="Close" @click="close">&times;</button>
    <button class="prev" aria-label="Previous" @click="step(-1)">&lsaquo;</button>
    <img :key="current.n" :src="current.full" :alt="current.alt" decoding="async" />
    <button class="next" aria-label="Next" @click="step(1)">&rsaquo;</button>
    <p class="ttl">Style {{ current.n }} &middot; {{ current.name }} &middot; <a :href="current.png" download>Download PNG</a></p>
  </div>
</template>
