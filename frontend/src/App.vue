<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount } from 'vue'
import content from './data/content.json'
import media from './data/media.json'
import Gallery from './components/Gallery.vue'
import Story from './components/Story.vue'
import Strip from './components/Strip.vue'
import { url, file, brand } from './media.js'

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

let spy
onMounted(() => {
  spy = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) active.value = e.target.id }), { rootMargin: '-40% 0px -55% 0px' })
  nav.forEach(([id]) => { const el = document.getElementById(id); if (el) spy.observe(el) })
})
onBeforeUnmount(() => spy?.disconnect())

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
      <nav aria-label="Sections">
        <a v-for="[id, label] in nav" :key="id" :href="'#' + id" :class="{ on: active === id }">{{ label }}</a>
      </nav>
      <button :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'" @click="toggleTheme">{{ theme === 'dark' ? 'Light' : 'Dark' }}</button>
    </div>
  </header>

  <main id="top">
    <section class="hero">
      <div class="wrap">
        <h1>Brendon<br />Flores</h1>
        <div class="hero-cols">
          <div>
            <p class="intro">{{ p.intro }}</p>
            <p class="roles mono"><span v-for="r in p.roles" :key="r">{{ r }}</span></p>
            <p class="meta mono">
              <span>{{ p.location }}</span>
              <a :href="'mailto:' + p.email">{{ p.email }}</a>
              <a :href="p.whatsappUrl" target="_blank" rel="noopener">WhatsApp {{ p.whatsapp }}</a>
            </p>
          </div>
          <nav class="toc" aria-label="Contents">
            <a v-for="(s, i) in driveSections" :key="s.id" :href="'#' + s.id">
              <small>{{ pad(i) }}</small><span>{{ s.name }}</span><em>{{ s.resume ? 'PDF' : s.total }}</em>
            </a>
            <a href="#about"><small>{{ pad(driveSections.length) }}</small><span>About</span><em></em></a>
            <a href="#services"><small>{{ pad(driveSections.length + 1) }}</small><span>Services</span><em></em></a>
            <a href="#contact"><small>{{ pad(driveSections.length + 2) }}</small><span>Contact</span><em></em></a>
          </nav>
        </div>
      </div>
    </section>

    <section v-for="s in driveSections" :id="s.id" :key="s.id" class="sec">
      <div class="wrap">
        <div class="sec-head">
          <h2>{{ s.name }}</h2>
          <span v-if="!s.resume" class="count mono">{{ s.total }} files</span>
        </div>

        <div v-if="s.resume && hasResume">
          <div class="resume-row">
            <p>{{ content.resume.text }}</p>
            <div class="btns">
              <a class="btn solid" :href="file(media.resume.file)" download="Brendon_Flores_Resume.pdf">Download PDF</a>
              <a class="btn" :href="file(media.resume.file)" target="_blank" rel="noopener">Open</a>
            </div>
          </div>
          <div v-if="media.resumePreview" class="resume-frame">
            <img :src="url(media.resumePreview)" alt="First page of the resume" width="900" height="1165" loading="lazy" decoding="async" />
          </div>
        </div>

        <div v-for="(g, gi) in s.groups" :key="gi" class="group">
          <h3 v-if="g.label" class="mono">{{ g.label }} <span>{{ g.items.length }}</span></h3>
          <Gallery :items="g.items" />
        </div>
      </div>
    </section>

    <div id="about">
      <Story />
      <section class="sec about">
        <div class="wrap">
          <div class="sec-head"><h2>About</h2></div>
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
        <div class="sec-head"><h2>Services</h2></div>
        <p class="prose" style="margin-bottom: 8px">{{ content.services.intro }}</p>
        <template v-for="g in content.services.groups" :key="g.title">
          <h3 class="sub mono">{{ g.title }}</h3>
          <dl class="rows">
            <div v-for="s in g.items" :key="s.name" class="row">
              <dt>{{ s.name }}</dt>
              <dd>
                {{ s.text }}
                <ul class="bul"><li v-for="x in s.list" :key="x">{{ x }}</li></ul>
              </dd>
            </div>
          </dl>
        </template>
      </div>
    </section>

    <section id="contact" class="sec">
      <div class="wrap two">
        <div>
          <div class="sec-head"><h2>Contact</h2></div>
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

  <footer><div class="wrap mono"><span>{{ p.name }}</span><span>Stock photos: Unsplash. Stock video: Pexels.</span><span>{{ new Date().getFullYear() }}</span></div></footer>
</template>
