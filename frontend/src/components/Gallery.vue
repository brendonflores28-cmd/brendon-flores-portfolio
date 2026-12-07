<script setup>
import { ref, computed, watch, nextTick, onBeforeUnmount } from 'vue'
import { url } from '../media.js'

const props = defineProps({ items: { type: Array, required: true } })
const open = ref(null)
const current = computed(() => (open.value === null ? null : props.items[open.value]))
const closeBtn = ref(null)
let lastFocus = null
// same-shaped images go in aligned rows; mixed shapes keep the masonry columns
const even = computed(() => { const r = props.items.map((i) => i.w / i.h); return Math.max(...r) - Math.min(...r) < 0.02 })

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
  const n = props.items.length
  open.value = (open.value + d + n) % n
}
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
  <div :class="even ? 'even' : 'masonry'">
    <button v-for="(it, i) in items" :key="it.id" class="tile" :aria-label="(it.kind === 'video' ? 'Play ' : 'View ') + it.title" @click="show(i)">
      <span class="ph" :style="{ aspectRatio: it.w + ' / ' + it.h }">
        <img :src="url(it.kind === 'video' ? it.poster : it.grid)" :alt="it.title" :width="it.w" :height="it.h" loading="lazy" decoding="async" />
        <span v-if="it.kind === 'video'" class="play" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z" /></svg></span>
      </span>
      <span class="cap mono"><span class="cn">{{ it.kind === 'video' ? it.title : 'Image' }}</span><span>{{ it.kind === 'video' ? 'Watch' : 'Inspect' }} &rarr;</span></span>
    </button>
  </div>

  <Teleport to="body">
    <div v-if="current" class="modal" role="dialog" aria-modal="true" :aria-label="current.title" @click.self="close">
      <button ref="closeBtn" class="x" aria-label="Close" @click="close">×</button>
      <button class="prev" aria-label="Previous" @click="step(-1)">‹</button>
      <video v-if="current.kind === 'video'" :key="current.id" :src="url(current.src)" :poster="url(current.poster)" controls autoplay playsinline preload="metadata"></video>
      <img v-else :key="current.id" :src="url(current.full)" :alt="current.title" decoding="async" />
      <button class="next" aria-label="Next" @click="step(1)">›</button>
      <p class="ttl">{{ current.title }} · {{ open + 1 }}/{{ items.length }}</p>
    </div>
  </Teleport>
</template>
