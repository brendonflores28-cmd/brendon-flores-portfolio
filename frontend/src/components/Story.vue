<script setup>
// Scroll-driven band: the section pins to the screen while the visitor scrolls,
// and the video + text change from one service to the next.
import { ref, onMounted, onBeforeUnmount, watch, nextTick } from 'vue'
import content from '../data/content.json'
import { stock } from '../media.js'

const stages = content.stages
const root = ref(null)
const vids = ref([])
const idx = ref(0)
const progress = ref(0)
const near = ref(false) // load video files only when the band is close
const inView = ref(false)
let io, nearIo
const reduce = typeof matchMedia === 'function' && matchMedia('(prefers-reduced-motion: reduce)').matches

function measure() {
  const el = root.value
  if (!el) return
  const r = el.getBoundingClientRect()
  const total = r.height - window.innerHeight
  const p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0
  progress.value = p
  const i = Math.min(stages.length - 1, Math.floor(p * stages.length))
  if (i !== idx.value) idx.value = i
}
function onScroll() {
  measure() // scroll events already fire at most once per frame
}

function sync() {
  vids.value.forEach((v, i) => {
    if (!v) return
    if (inView.value && i === idx.value && !reduce) v.play().catch(() => {})
    else v.pause()
  })
}
watch([idx, inView, near], () => nextTick(sync))

onMounted(() => {
  window.addEventListener('scroll', onScroll, { passive: true })
  window.addEventListener('resize', onScroll, { passive: true })
  io = new IntersectionObserver(([e]) => { inView.value = e.isIntersecting }, { threshold: 0 })
  nearIo = new IntersectionObserver(([e]) => { if (e.isIntersecting) near.value = true }, { rootMargin: '120% 0px' })
  io.observe(root.value)
  nearIo.observe(root.value)
  measure()
})
onBeforeUnmount(() => {
  window.removeEventListener('scroll', onScroll)
  window.removeEventListener('resize', onScroll)
  io?.disconnect(); nearIo?.disconnect()
})
</script>

<template>
  <div ref="root" class="story" :class="{ still: reduce }" aria-label="What I do">
    <div class="pin">
      <div class="layers" aria-hidden="true">
        <video
          v-for="(s, i) in stages"
          :key="s.key"
          :ref="(el) => (vids[i] = el)"
          :class="{ on: i === idx }"
          :src="near ? stock(s.key + '.mp4') : undefined"
          :poster="stock(s.key + '.webp')"
          muted
          loop
          playsinline
          preload="metadata"
          disablepictureinpicture
        ></video>
        <span class="shade"></span>
      </div>

      <div class="copy">
        <p class="mono step">{{ String(idx + 1).padStart(2, '0') }} / {{ String(stages.length).padStart(2, '0') }}</p>
        <div class="titles">
          <h2 v-for="(s, i) in stages" :key="s.key" :class="{ on: i === idx }" :aria-hidden="i !== idx">{{ s.title }}</h2>
        </div>
        <div class="texts">
          <p v-for="(s, i) in stages" :key="s.key" :class="{ on: i === idx }" :aria-hidden="i !== idx">{{ s.text }}</p>
        </div>
      </div>

      <ol class="dots" aria-hidden="true">
        <li v-for="(s, i) in stages" :key="s.key" :class="{ on: i === idx }">{{ s.title }}</li>
      </ol>
      <span class="bar" :style="{ transform: 'scaleX(' + progress + ')' }"></span>
    </div>
  </div>
</template>
