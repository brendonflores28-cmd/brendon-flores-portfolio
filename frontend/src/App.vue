<script setup>
import { ref, reactive, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import content from './data/content.json'
import media from './data/media.json'
import Gallery from './components/Gallery.vue'
import Story from './components/Story.vue'
import Strip from './components/Strip.vue'
import { url, file, brand, stock } from './media.js'

const p = content.profile

// Sections follow the order of the Google Drive folder, then the written sections.
const count = (s) => s.groups.reduce((n, g) => n + g.items.length, 0)
const driveSections = media.sections.map((s) => ({ ...s, total: count(s) }))
const nav = [...driveSections.map((s) => [s.id, s.name]), ['about', 'About'], ['services', 'Services'], ['contact', 'Contact']]
const active = ref('')
const theme = ref(typeof document !== 'undefined' ? document.documentElement.dataset.theme || 'light' : 'light')

function toggleTheme() {
  theme.value = theme.value === 'dark' ? 'light' : 'dark'
  document.documentElement.dataset.theme = theme.value
  try { localStorage.setItem('theme', theme.value) } catch (e) { /* storage unavailable */ }
}

const menu = ref(false)
const resumeOpen = ref(false)
const filters = reactive({ 'graphic-designs': 'PRODUCTS' }) // show Products first; other groups appear when their button is tapped
const visibleGroups = (s) => (filters[s.id] ? s.groups.filter((g) => g.label === filters[s.id]) : s.groups)
const eyebrow = { ads: 'Ad creatives', 'graphic-designs': 'Visual archive', 'my-resume': 'Resume', 'video-samples': 'Motion and editing' }

// Tap-to-copy with a small toast
const toast = reactive({ show: false, text: '' })
let toastTimer
async function copy(text, msg) {
  try {
    await navigator.clipboard.writeText(text)
  } catch (e) {
    const t = document.createElement('textarea')
    t.value = text
    document.body.appendChild(t)
    t.select()
    try { document.execCommand('copy') } catch (_) { /* clipboard blocked */ }
    t.remove()
  }
  toast.text = msg
  toast.show = true
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => (toast.show = false), 1800)
}

// Hover preview card for the index (desktop with a mouse only)
const firstImg = (s) => {
  const it = s.groups[0]?.items[0]
  return it ? url(it.kind === 'video' ? it.poster : it.grid) : ''
}
const previewFor = {}
driveSections.forEach((s) => {
  previewFor[s.id] = s.resume
    ? { title: 'Resume', desc: 'Skills, experience and education on one page.', badge: 'PDF', img: '' }
    : { title: s.name, desc: s.id === 'video-samples' ? 'Short-form reels and edits.' : s.id === 'ads' ? 'Ad creatives for social media.' : 'Book covers, product designs and thumbnails.', badge: s.total + ' files', img: firstImg(s) }
})
previewFor.about = { title: 'About', desc: 'Who I am, how I work and the tools I use.', badge: 'Profile', img: stock('photo1.webp') }
previewFor.services = { title: 'Services', desc: 'Social media, design, video and websites.', badge: 'What I do', img: stock('photo3.webp') }
previewFor.contact = { title: 'Contact', desc: 'Email, WhatsApp or the form.', badge: 'Get in touch', img: stock('photo2.webp') }
const hover = reactive({ on: false, x: 0, y: 0, ...previewFor.ads })
const canHover = () => window.matchMedia('(hover: hover) and (min-width: 1024px)').matches
function showPrev(e, id) {
  if (!canHover()) return
  Object.assign(hover, previewFor[id], { on: true })
  movePrev(e)
}
function movePrev(e) {
  hover.x = Math.min(e.clientX + 24, window.innerWidth - 310)
  hover.y = Math.min(e.clientY + 18, window.innerHeight - 280)
}

function onKey(e) {
  if (e.key === 'Escape') { menu.value = false; resumeOpen.value = false }
}
watch(resumeOpen, (v) => { document.documentElement.style.overflow = v ? 'hidden' : '' })

let spy
onMounted(() => {
  spy = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) active.value = e.target.id }), { rootMargin: '-40% 0px -55% 0px' })
  nav.forEach(([id]) => { const el = document.getElementById(id); if (el) spy.observe(el) })
  window.addEventListener('keydown', onKey)
})
onBeforeUnmount(() => {
  spy?.disconnect()
  window.removeEventListener('keydown', onKey)
})

const form = reactive({ name: '', email: '', subject: '', message: '', website: '' })
const sending = ref(false)
const status = ref(null)
const api = (import.meta.env.VITE_API_URL || '').replace(/\/$/, '')

async function send() {
  status.value = null
  sending.value = true
  try {
    if (!api) throw new Error('no-api')
    const ctl = new AbortController()
    const t = setTimeout(() => ctl.abort(), 12000)
    const r = await fetch(api + '/api/contact', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify(form),
      signal: ctl.signal,
    })
    clearTimeout(t)
    if (r.status === 422) {
      const j = await r.json()
      throw Object.assign(new Error('invalid'), { detail: Object.values(j.errors || {}).flat()[0] })
    }
    if (!r.ok) throw new Error('server')
    status.value = { ok: true, text: 'Sent. I will reply as soon as I can.' }
    Object.assign(form, { name: '', email: '', subject: '', message: '', website: '' })
  } catch (e) {
    if (e.message === 'invalid') {
      status.value = { ok: false, text: e.detail || 'Please check the form.' }
    } else {
      // API asleep or unreachable: hand the message to the visitor's email app so nothing is lost.
      const body = encodeURIComponent(form.message + '\n\n' + form.name + ' (' + form.email + ')')
      window.location.href = 'mailto:' + p.email + '?subject=' + encodeURIComponent(form.subject) + '&body=' + body
      status.value = { ok: true, text: 'Your email app should open with the message ready to send.' }
    }
  } finally {
    sending.value = false
  }
}
const pad = (n) => String(n + 1).padStart(2, '0')
const hasResume = computed(() => !!media.resume)
</script>

<template>
  <header class="bar">
    <div class="wrap">
      <a href="#top" class="name">Brendon Flores</a>
      <nav class="desk" aria-label="Sections">
        <a v-for="[id, label] in nav" :key="id" :href="'#' + id" :class="{ on: active === id }">{{ label }}</a>
      </nav>
      <div class="ctrl">
        <button :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'" @click="toggleTheme">{{ theme === 'dark' ? 'Light' : 'Dark' }}</button>
        <button class="burger" :aria-expanded="menu" aria-controls="mnav" :aria-label="menu ? 'Close menu' : 'Open menu'" @click="menu = !menu">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path v-if="!menu" d="M4 7h16M4 12h16M4 17h16" /><path v-else d="M6 6l12 12M18 6L6 18" />
          </svg>
        </button>
      </div>
    </div>
    <div v-if="menu" id="mnav" class="mnav">
      <nav class="wrap" aria-label="Mobile sections">
        <a v-for="([id, label], i) in nav" :key="id" :href="'#' + id" :class="{ on: active === id }" @click="menu = false"><small>{{ pad(i) }}</small>{{ label }}</a>
      </nav>
    </div>
  </header>

  <main id="top">
    <section class="hero">
      <div class="wrap">
        <div class="status mono"><span><i class="dot"></i>Available for select brands and projects</span><span>Portfolio {{ new Date().getFullYear() }}</span></div>
        <h1>Brendon<br />Flores</h1>
        <div class="hero-cols">
          <div>
            <p class="intro">{{ p.intro }}</p>
            <p class="roles mono"><span v-for="r in p.roles" :key="r">{{ r }}</span></p>
            <p class="meta mono">
              <span>{{ p.location }}</span>
              <span class="copyrow"><a :href="'mailto:' + p.email">{{ p.email }}</a><button type="button" class="chip" @click="copy(p.email, 'Email copied')">Copy</button></span>
              <span class="copyrow"><a :href="p.whatsappUrl" target="_blank" rel="noopener">WhatsApp {{ p.whatsapp }}</a><button type="button" class="chip" @click="copy(p.whatsapp, 'WhatsApp number copied')">Copy no.</button></span>
            </p>
          </div>
          <div>
            <p class="idx-head mono"><span>Index / Directory</span><span>Work and info</span></p>
            <nav class="toc" aria-label="Contents" @mouseleave="hover.on = false">
              <a v-for="(s, i) in driveSections" :key="s.id" :href="'#' + s.id" @mouseenter="showPrev($event, s.id)" @mousemove="movePrev">
                <small>{{ pad(i) }}</small><span>{{ s.name }}</span><em>{{ s.resume ? 'PDF' : s.total }}</em>
              </a>
              <a href="#about" @mouseenter="showPrev($event, 'about')" @mousemove="movePrev"><small>{{ pad(driveSections.length) }}</small><span>About</span><em></em></a>
              <a href="#services" @mouseenter="showPrev($event, 'services')" @mousemove="movePrev"><small>{{ pad(driveSections.length + 1) }}</small><span>Services</span><em></em></a>
              <a href="#contact" @mouseenter="showPrev($event, 'contact')" @mousemove="movePrev"><small>{{ pad(driveSections.length + 2) }}</small><span>Contact</span><em class="acc">Inquire</em></a>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section v-for="s in driveSections" :id="s.id" :key="s.id" class="sec">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <span class="eyebrow mono">{{ pad(driveSections.indexOf(s)) }} / {{ eyebrow[s.id] || s.name }}</span>
            <h2>{{ s.name }}</h2>
          </div>
          <span v-if="!s.resume" class="count mono">{{ s.total }} files</span>
        </div>

        <div v-if="s.groups.length > 1 && !s.resume" class="pills" role="group" :aria-label="'Filter ' + s.name">
          <button type="button" class="pill" :class="{ on: !filters[s.id] }" :aria-pressed="!filters[s.id]" @click="filters[s.id] = ''">All ({{ s.total }})</button>
          <button v-for="g in s.groups" :key="g.label" type="button" class="pill" :class="{ on: filters[s.id] === g.label }" :aria-pressed="filters[s.id] === g.label" @click="filters[s.id] = g.label">{{ g.label || 'Other' }} ({{ g.items.length }})</button>
        </div>

        <div v-if="s.resume && hasResume">
          <div class="resume-row">
            <p>{{ content.resume.text }}</p>
            <div class="btns">
              <button type="button" class="btn solid" @click="resumeOpen = true">View resume</button>
              <a class="btn" :href="file(media.resume.file)" download="Brendon_Flores_Resume.pdf">Download PDF</a>
            </div>
          </div>
          <div v-if="media.resumePreview" class="resume-frame">
            <img :src="url(media.resumePreview)" alt="First page of the resume" width="900" height="1165" loading="lazy" decoding="async" />
          </div>
        </div>

        <div v-for="(g, gi) in visibleGroups(s)" :key="g.label || gi" class="group">
          <h3 v-if="g.label" class="mono">{{ g.label }} <span>{{ g.items.length }}</span></h3>
          <Gallery :items="g.items" />
        </div>
      </div>
    </section>

    <div id="about">
      <Story />
      <section class="sec about">
        <div class="wrap">
          <div class="sec-head"><div><span class="eyebrow mono">{{ pad(driveSections.length) }} / Profile</span><h2>About</h2></div></div>
          <div class="two">
            <p class="mono" style="color: var(--muted)">{{ content.about.label }}</p>
            <div class="prose"><p v-for="t in content.about.paragraphs" :key="t">{{ t }}</p></div>
          </div>
          <dl class="facts-big">
            <div v-for="f in content.about.facts" :key="f.l"><dt>{{ f.n }}</dt><dd>{{ f.l }}</dd></div>
          </dl>
        </div>
        <Strip />
        <div class="wrap">
          <h3 class="sub mono">Why work with me</h3>
          <ul class="why"><li v-for="x in content.about.why" :key="x">{{ x }}</li></ul>
          <p class="avail"><span class="mono">Availability</span>{{ content.about.availability }}</p>

          <h3 class="sub mono">Tools</h3>
          <dl class="rows"><div v-for="g in content.tools" :key="g.title" class="row"><dt>{{ g.title }}</dt><dd>{{ g.text }}</dd></div></dl>
          <h3 class="sub mono">Experience</h3>
          <div class="rows">
            <div v-for="e in content.experience" :key="e.role" class="exp"><h4>{{ e.role }}</h4><ul><li v-for="x in e.points" :key="x">{{ x }}</li></ul></div>
          </div>
          <h3 class="sub mono">Industries</h3>
          <div class="rows"><p class="row" style="display: block">{{ content.industries }}</p></div>

          <div class="afhim">
            <div class="sample">
              <img class="logo logo-light" :src="brand('darren-logo-light.webp')" width="640" height="205" alt="Darren Smith Painting PTY LTD logo" loading="lazy" decoding="async" />
              <img class="logo logo-dark" :src="brand('darren-logo-dark.webp')" width="640" height="205" alt="" aria-hidden="true" loading="lazy" decoding="async" />
              <p>{{ content.webProject.text }}</p>
            </div>
            <a class="btn" :href="content.webProject.url" target="_blank" rel="noopener">Visit the site</a>
          </div>
        </div>
      </section>
    </div>

    <section id="services" class="sec">
      <div class="wrap">
        <div class="sec-head"><div><span class="eyebrow mono">{{ pad(driveSections.length + 1) }} / How I work</span><h2>Services</h2></div></div>
        <p class="prose" style="margin-bottom: 8px">{{ content.services.intro }}</p>
        <template v-for="g in content.services.groups" :key="g.title">
          <h3 class="sub mono">{{ g.title }}</h3>
          <div class="svc-grid">
            <article v-for="(s, i) in g.items" :key="s.name" class="card" :class="{ wide: s.list.length > 5 }">
              <span class="mono num">{{ pad(i) }}</span>
              <h4>{{ s.name }}</h4>
              <p>{{ s.text }}</p>
              <ul class="bul"><li v-for="x in s.list" :key="x">{{ x }}</li></ul>
            </article>
          </div>
        </template>
      </div>
    </section>

    <section id="contact" class="sec">
      <div class="wrap two">
        <div>
          <div class="sec-head"><div><span class="eyebrow mono">{{ pad(driveSections.length + 2) }} / Get in touch</span><h2>Contact</h2></div></div>
          <p class="prose">{{ content.contact.text }}</p>
          <a class="mail" :href="'mailto:' + p.email">{{ p.email }}</a>
          <div class="facts">
            <p><span>Phone</span><a :href="'tel:' + p.phone">{{ p.phone }}</a></p>
            <p><span>Based in</span>{{ p.location }}</p>
            <p><span>WhatsApp</span><a :href="p.whatsappUrl" target="_blank" rel="noopener">{{ p.whatsapp }}</a></p>
            <p v-for="l in p.links" :key="l.url"><span>Find me</span><a :href="l.url" target="_blank" rel="noopener">{{ l.label }}</a></p>
          </div>
        </div>
        <form class="form" @submit.prevent="send">
          <div class="row2">
            <label>Name<input v-model.trim="form.name" required maxlength="120" autocomplete="name" /></label>
            <label>Email<input v-model.trim="form.email" type="email" required maxlength="190" autocomplete="email" /></label>
          </div>
          <label>Subject<input v-model.trim="form.subject" required maxlength="190" /></label>
          <label>Message<textarea v-model.trim="form.message" required minlength="10" maxlength="4000" rows="5"></textarea></label>
          <input v-model="form.website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true" name="website" />
          <button class="btn solid" :disabled="sending">{{ sending ? 'Sending...' : 'Send message' }}</button>
          <p v-if="status" class="msg" :class="{ err: !status.ok }" role="status">{{ status.text }}</p>
        </form>
      </div>
    </section>
  </main>

  <footer><div class="wrap mono"><span>&copy; {{ new Date().getFullYear() }} {{ p.name }}. All rights reserved.</span></div></footer>

  <div v-if="hover.on" class="peek" :style="{ left: hover.x + 'px', top: hover.y + 'px' }" aria-hidden="true">
    <div v-if="hover.img" class="peek-img"><img :src="hover.img" alt="" /><span class="mono">{{ hover.badge }}</span></div>
    <div class="peek-body"><p class="mono">{{ hover.title }}</p><p>{{ hover.desc }}</p></div>
  </div>

  <div class="toast mono" :class="{ on: toast.show }" role="status"><i class="dot"></i>{{ toast.text }}</div>

  <div v-if="resumeOpen && hasResume" class="rmodal" role="dialog" aria-modal="true" aria-label="Resume" @click.self="resumeOpen = false">
    <div class="rbox">
      <div class="rhead"><span class="mono">Resume / PDF</span><button type="button" aria-label="Close resume" @click="resumeOpen = false">&times;</button></div>
      <iframe class="rframe" :src="file(media.resume.file) + '#view=FitH'" title="Resume PDF"></iframe>
      <div class="rfoot btns">
        <a class="btn solid" :href="file(media.resume.file)" download="Brendon_Flores_Resume.pdf">Download PDF</a>
        <a class="btn" :href="file(media.resume.file)" target="_blank" rel="noopener">Open in new tab</a>
      </div>
    </div>
  </div>
</template>
