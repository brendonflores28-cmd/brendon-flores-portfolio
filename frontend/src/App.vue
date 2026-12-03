<script setup>
import { ref, reactive, computed, watch, nextTick, onMounted, onBeforeUnmount } from 'vue'
import content from './data/content.json'
import media from './data/media.json'
import Gallery from './components/Gallery.vue'
import Story from './components/Story.vue'
import Strip from './components/Strip.vue'
import { url, file, brand, stock } from './media.js'

const p = content.profile

// Sections follow the order of the Google Drive folder, then the written sections.
const count = (s) => s.groups.reduce((n, g) => n + g.items.length, 0)
const nice = (t) => (t && t === t.toUpperCase() ? t.toLowerCase().replace(/(^|[\s/])([a-z])/g, (m, p, c) => p + c.toUpperCase()) : t)
const driveSections = media.sections.map((s) => ({ ...s, name: nice(s.name), groups: s.groups.map((g) => ({ ...g, label: nice(g.label) })), total: count(s) }))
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
const filters = reactive({ 'graphic-designs': 'Social Media Graphics' }) // show Social Media Graphics first; other groups appear when their button is tapped
const visibleGroups = (s) => (filters[s.id] ? s.groups.filter((g) => g.label === filters[s.id]) : s.groups)
// Pagination: groups with more than PER items are split into pages
const PER = 10
const pages = reactive({})
const gkey = (s, g, gi) => s.id + '-' + (g.label || gi)
const pageOf = (k) => pages[k] || 1
const pageCount = (g) => Math.ceil(g.items.length / PER)
const pageItems = (k, g) => (g.items.length > PER ? g.items.slice((pageOf(k) - 1) * PER, pageOf(k) * PER) : g.items)
function goPage(k, g, n) {
  pages[k] = Math.min(Math.max(n, 1), pageCount(g))
  nextTick(() => document.getElementById('grp-' + k)?.scrollIntoView({ block: 'start', behavior: 'smooth' }))
}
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
const sec = (id) => driveSections.find((s) => s.id === id)
const thumb = (it) => (it ? url(it.kind === 'video' ? it.poster : it.grid) : '')
const featured = [
  { id: 'graphic-designs', title: 'Graphic Designs', icon: 'palette', img: thumb(sec('graphic-designs')?.groups[0]?.items[1]) },
  { id: 'ads', title: 'Ads & Campaigns', icon: 'layers', img: thumb(sec('ads')?.groups[0]?.items[1]) },
  { id: 'video-samples', title: 'Video Samples', icon: 'video', img: thumb(sec('video-samples')?.groups[0]?.items[0]) },
]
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
  document.addEventListener('click', onAnchor)
  ;['wheel', 'touchstart'].forEach((ev) => window.addEventListener(ev, stopNav, { passive: true }))
})
onBeforeUnmount(() => {
  spy?.disconnect()
  window.removeEventListener('keydown', onKey)
  document.removeEventListener('click', onAnchor)
  ;['wheel', 'touchstart'].forEach((ev) => window.removeEventListener(ev, stopNav))
})

// Reliable in-page navigation: jump straight to the section and re-correct while layout settles
// (lazy images, videos and the pinned story band can shift things after the first jump).
let navTimers = []
const stopNav = () => { navTimers.forEach(clearTimeout); navTimers = [] }
function goTo(id) {
  const el = id === 'top' ? null : document.getElementById(id)
  const off = () => document.querySelector('.bar')?.offsetHeight || 0
  const target = () => (el ? el.getBoundingClientRect().top + window.scrollY - off() : 0)
  stopNav()
  window.scrollTo({ top: target(), behavior: 'instant' })
  ;[100, 300, 700, 1400].forEach((t) => navTimers.push(setTimeout(() => {
    if (Math.abs(target() - window.scrollY) > 3) window.scrollTo({ top: target(), behavior: 'instant' })
  }, t)))
  try { history.replaceState(null, '', '#' + id) } catch (e) { /* ignore */ }
}
function onAnchor(e) {
  if (e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey) return
  const link = e.target.closest?.('a[href^="#"]')
  if (!link) return
  const id = link.getAttribute('href').slice(1)
  if (!id || (id !== 'top' && !document.getElementById(id))) return
  e.preventDefault()
  menu.value = false
  goTo(id)
}
const form = reactive({ name: '', email: '', subject: '', message: '' })
const who = () => (form.name ? 'Hi Brendon, this is ' + form.name + '.' : 'Hi Brendon,')
const ask = () => form.message || 'I saw your portfolio and I would like to talk about a project.'
const waText = computed(() => who() + ' ' + ask() + (form.email ? ' You can reach me at ' + form.email + '.' : ''))
const mailBody = computed(() => who() + '\n\n' + ask() + '\n\nThank you.' + (form.name ? '\n' + form.name : '') + (form.email ? '\n' + form.email : ''))
const waLink = computed(() => p.whatsappUrl + '?text=' + encodeURIComponent(waText.value))
const gmailLink = computed(() => 'https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(p.email) + '&su=' + encodeURIComponent(form.subject || 'Project inquiry') + '&body=' + encodeURIComponent(mailBody.value))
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
        <button class="theme" role="switch" :aria-checked="theme === 'dark'" aria-label="Dark mode" @click="toggleTheme"><span class="knob"></span><svg v-if="theme !== 'dark'" class="ico" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" /></svg><svg v-else class="ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5 5l1.4 1.4M17.6 17.6L19 19M5 19l1.4-1.4M17.6 6.4L19 5" /></svg></button>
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
      <div class="wrap hero-grid">
        <div class="hero-head">
          <p class="status mono"><i class="dot"></i>Available for select brands and projects</p>
          <h1>Brendon<br />Flores</h1>
        </div>
        <div class="hero-art">
          <figure class="portrait portrait-hero"><img :src="brand('brendon-flores-hero.webp')" alt="Portrait of Brendon Flores in a navy suit and black tie" width="720" height="900" fetchpriority="high" decoding="async" /></figure>
        </div>
        <div class="hero-rest">
          <p class="roles"><span v-for="r in p.roles.slice(0, 3)" :key="r">{{ r }}</span></p>
          <p class="intro">{{ p.intro }}</p>
          <div class="btns">
            <a class="btn solid" href="#graphic-designs">See my work <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
            <a class="btn" href="#contact">Contact me <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg></a>
          </div>
        </div>
      </div>
      <div class="wrap feat">
        <div class="feat-head"><h2 class="mono">Featured work</h2><span class="rule"></span><a class="mono" href="#graphic-designs">View all work &rarr;</a></div>
        <div class="feat-grid">
          <a v-for="f in featured" :key="f.id" class="fcard" :href="'#' + f.id">
            <img :src="f.img" alt="" width="540" height="675" loading="lazy" decoding="async" />
            <span class="fl">
              <svg v-if="f.icon === 'palette'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18c1.2 0 2-.8 2-1.8 0-.6-.3-1-.6-1.4-.3-.4-.4-.8-.4-1.3 0-1 .8-1.8 1.8-1.8H17a4 4 0 0 0 4-4C21 6.6 17 3 12 3z" /><circle cx="7.5" cy="11" r="1" /><circle cx="10" cy="7.5" r="1" /><circle cx="14.5" cy="7.5" r="1" /></svg>
              <svg v-else-if="f.icon === 'layers'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5 9-5z" /><path d="M3 13l9 5 9-5" /></svg>
              <svg v-else width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="6" width="13" height="12" rx="2" /><path d="M16 10l5-3v10l-5-3z" /></svg>
              <b>{{ f.title }}</b>
              <svg class="go" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </span>
          </a>
        </div>
      </div>
    </section>

    <section v-for="s in driveSections" :id="s.id" :key="s.id" class="sec">
      <div class="wrap">
        <div class="sec-head">
          <div>
            <h2>{{ s.name }}</h2>
          </div>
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

        <div v-for="(g, gi) in visibleGroups(s)" :key="g.label || gi" :id="'grp-' + gkey(s, g, gi)" class="group">
          <h3 v-if="g.label" class="mono">{{ g.label }} <span>{{ g.items.length }}</span></h3>
          <Gallery :items="pageItems(gkey(s, g, gi), g)" />
          <nav v-if="g.items.length > PER" class="pager" :aria-label="'Pages for ' + (g.label || s.name)">
            <button type="button" :disabled="pageOf(gkey(s, g, gi)) === 1" @click="goPage(gkey(s, g, gi), g, pageOf(gkey(s, g, gi)) - 1)">&larr; Prev</button>
            <button v-for="n in pageCount(g)" :key="n" type="button" :class="{ on: pageOf(gkey(s, g, gi)) === n }" :aria-current="pageOf(gkey(s, g, gi)) === n ? 'page' : null" @click="goPage(gkey(s, g, gi), g, n)">{{ n }}</button>
            <button type="button" :disabled="pageOf(gkey(s, g, gi)) === pageCount(g)" @click="goPage(gkey(s, g, gi), g, pageOf(gkey(s, g, gi)) + 1)">Next &rarr;</button>
          </nav>
        </div>
      </div>
    </section>

    <div id="about">
      <Story />
      <section class="sec about">
        <div class="wrap">
          <div class="sec-head"><div><h2>About</h2></div></div>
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
        <div class="sec-head"><div><h2>Services</h2></div></div>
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
          <div class="sec-head"><div><h2>Contact</h2></div></div>
          <p class="prose">{{ content.contact.text }}</p>
          <div class="cbox">
            <a class="crow" :href="waLink" target="_blank" rel="noopener">
              <span class="ci wa"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" /></svg></span>
              <span class="ct"><small>WhatsApp</small><b>{{ p.whatsapp }}</b></span><em>Chat now</em>
            </a>
            <a class="crow" :href="'tel:' + p.phone">
              <span class="ci ph"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z" /></svg></span>
              <span class="ct"><small>Phone</small><b>{{ p.phone }}</b></span><em>Call</em>
            </a>
            <a class="crow" :href="gmailLink" target="_blank" rel="noopener">
              <span class="ci em"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg></span>
              <span class="ct"><small>Email</small><b>{{ p.email }}</b></span><em>Compose</em>
            </a>
            <p class="crow plain">
              <span class="ci loc"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg></span>
              <span class="ct"><small>Based in</small><b>{{ p.location }}</b></span>
            </p>
            <a v-for="l in p.links" :key="l.url" class="crow" :href="l.url" target="_blank" rel="noopener">
              <span class="ci ln"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1" /><path d="M14 10a4 4 0 0 0-5.7 0l-3 3A4 4 0 0 0 11 18.7l1-1" /></svg></span>
              <span class="ct"><small>Find me</small><b>{{ l.label }}</b></span><em>Open</em>
            </a>
          </div>
        </div>
        <form class="form" @submit.prevent>
          <div class="row2">
            <label>Name<input v-model.trim="form.name" maxlength="120" autocomplete="name" placeholder="Your name" /></label>
            <label>Email<input v-model.trim="form.email" type="email" maxlength="190" autocomplete="email" placeholder="you@email.com" /></label>
          </div>
          <label>Subject<input v-model.trim="form.subject" maxlength="190" placeholder="Project inquiry" /></label>
          <label>Message<textarea v-model.trim="form.message" maxlength="2000" rows="5" placeholder="Tell me what you need and when."></textarea></label>
          <div class="btns">
            <a class="btn solid" :href="waLink" target="_blank" rel="noopener">Chat on WhatsApp</a>
            <a class="btn" :href="gmailLink" target="_blank" rel="noopener">Send by Gmail</a>
          </div>
          <p class="hint mono">Your message is filled in for you. Just press send in the app.</p>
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
