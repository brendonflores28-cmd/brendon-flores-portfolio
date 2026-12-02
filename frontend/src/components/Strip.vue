<script setup>
// Three photos that drift at different speeds while scrolling (transform only, no layout work).
import { ref, onMounted, onBeforeUnmount } from 'vue'
import { stock } from '../media.js'

const photos = [
  { src: 'photo1.webp', alt: 'Desk with a monitor and keyboard', speed: 0.07, ratio: '3 / 2' },
  { src: 'photo2.webp', alt: 'Hand holding a phone showing social media', speed: -0.05, ratio: '2 / 3' },
  { src: 'photo3.webp', alt: 'Phone held in front of a laptop', speed: 0.1, ratio: '3 / 2' },
]
const root = ref(null)
const figs = ref([])
let on = false
let io

function frame() {
  const vh = window.innerHeight
  figs.value.forEach((f, i) => {
    if (!f) return
    const r = f.getBoundingClientRect()
    const d = r.top + r.height / 2 - vh / 2
    f.style.setProperty('--y', (-d * photos[i].speed).toFixed(1) + 'px')
  })
}
function onScroll() {
  if (on) frame()
}
onMounted(() => {
  io = new IntersectionObserver(([e]) => { on = e.isIntersecting; if (on) onScroll() }, { rootMargin: '20% 0px' })
  io.observe(root.value)
  window.addEventListener('scroll', onScroll, { passive: true })
})
onBeforeUnmount(() => { io?.disconnect(); window.removeEventListener('scroll', onScroll) })
</script>

<template>
  <div ref="root" class="strip">
    <figure v-for="(p, i) in photos" :key="p.src" :ref="(el) => (figs[i] = el)" :style="{ aspectRatio: p.ratio }">
      <img :src="stock(p.src)" :alt="p.alt" loading="lazy" decoding="async" />
    </figure>
  </div>
</template>
