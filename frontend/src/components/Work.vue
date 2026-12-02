<script setup>
import { ref, computed, watch, onBeforeUnmount, nextTick } from 'vue'
import media from '../data/media.json'
import content from '../data/content.json'
import { url } from '../media.js'

const tabs = [
  { key: 'thumbnail', label: 'High-CTA Thumbnails' },
  { key: 'graphics', label: 'Graphics' },
  { key: 'video', label: 'Video' },
  { key: 'book', label: 'Books' },
  { key: 'logo', label: 'Logo' },
  { key: 'webdev', label: 'Web/Development' },
]
const counts = { webdev: 1, video: media.videos.length }
for (const i of media.images) counts[i.cat] = (counts[i.cat] || 0) + 1

const active = ref('thumbnail')
const items = computed(() => {
  if (active.value === 'video') return media.videos.map((v) => ({ ...v, type: 'video' }))
  if (active.value === 'webdev') return []
  return media.images.filter((i) => i.cat === active.value).map((i) => ({ ...i, type: 'image' }))
})

const open = ref(null)
const current = computed(() => (open.value === null ? null : items.value[open.value]))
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
function step(d) {
  const n = items.value.length
  open.value = (open.value + d + n) % n
}
function onKey(e) {
  if (open.value === null) return
  if (e.key === 'Escape') close()
  else if (e.key === 'ArrowRight') step(1)
  else if (e.key === 'ArrowLeft') step(-1)
}
watch(open, (v) => {
  if (v === null) window.removeEventListener('keydown', onKey)
  else window.addEventListener('keydown', onKey)
})
watch(active, () => { if (open.value !== null) close() })
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.style.overflow = ''
})
const web = content.webProject
</script>

<template>
  <section id="work" class="block">
    <div class="wrap">
      <p class="eyebrow"><b>02</b> My portfolio</p>
      <h2 class="title">Featured <em>projects</em></h2>
      <p class="lead">Thumbnails, graphics, video, book design, logos and full stack work. Tap anything to view it full size.</p>

      <div class="filters" role="tablist" aria-label="Project categories">
        <button v-for="t in tabs" :key="t.key" role="tab" :aria-selected="active === t.key" :class="{ on: active === t.key }" @click="active = t.key">
          {{ t.label }}<small>{{ counts[t.key] }}</small>
        </button>
      </div>

      <div v-if="active === 'webdev'" class="webproj">
        <div>
          <span class="badge">{{ web.badge }}</span>
          <h3>{{ web.title }}</h3>
          <p>{{ web.role }}</p>
        </div>
        <a class="btn primary" :href="web.url" target="_blank" rel="noopener">Visit site ↗</a>
      </div>

      <div v-else :key="active" class="masonry">
        <button
          v-for="(it, i) in items"
          :key="it.id"
          class="tile"
          :style="{ aspectRatio: it.w + ' / ' + it.h, animationDelay: Math.min(i, 12) * 25 + 'ms' }"
          :aria-label="it.type === 'video' ? 'Play ' + it.title : 'View ' + it.alt"
          @click="show(i)"
        >
          <img :src="url(it.type === 'video' ? it.poster : it.grid)" :alt="it.type === 'video' ? it.title : it.alt" :width="it.w" :height="it.h" loading="lazy" decoding="async" />
          <template v-if="it.type === 'video'">
            <span class="play"><i><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z" /></svg></i></span>
            <span v-if="it.kind === 'ai'" class="ai">AI</span>
            <span class="cap"><small>{{ it.kind === 'ai' ? 'AI generated' : 'Video editing' }}</small>{{ it.title }}</span>
          </template>
        </button>
      </div>
    </div>

    <Teleport to="body">
      <div v-if="current" class="modal" role="dialog" aria-modal="true" :aria-label="current.title || current.alt" @click.self="close">
        <button ref="closeBtn" class="x" aria-label="Close" @click="close">×</button>
        <button class="nv prev" aria-label="Previous" @click="step(-1)">‹</button>
        <video v-if="current.type === 'video'" :key="current.id" :src="url(current.src)" :poster="url(current.poster)" controls autoplay playsinline preload="metadata"></video>
        <img v-else :key="current.id" :src="url(current.full)" :alt="current.alt" decoding="async" />
        <button class="nv next" aria-label="Next" @click="step(1)">›</button>
        <p class="ttl">{{ current.title || current.alt }} · {{ open + 1 }}/{{ items.length }}</p>
      </div>
    </Teleport>
  </section>
</template>
