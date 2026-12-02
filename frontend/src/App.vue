<script setup>
import { ref, reactive, onMounted, onBeforeUnmount } from 'vue'
import content from './data/content.json'
import media from './data/media.json'
import Work from './components/Work.vue'
import { url, file } from './media.js'

const p = content.profile
const links = [['home', 'Home'], ['about', 'About'], ['work', 'Work'], ['services', 'Services'], ['resume', 'Resume'], ['contact', 'Contact']]
const active = ref('home')
const solid = ref(false)
const menu = ref(false)
const theme = ref(document.documentElement.dataset.theme || 'dark')

function toggleTheme() {
  theme.value = theme.value === 'dark' ? 'light' : 'dark'
  document.documentElement.dataset.theme = theme.value
  try { localStorage.setItem('theme', theme.value) } catch (e) { /* storage unavailable */ }
}

let spy, reveal, onScroll
onMounted(() => {
  onScroll = () => { solid.value = window.scrollY > 24 }
  onScroll()
  window.addEventListener('scroll', onScroll, { passive: true })
  spy = new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) active.value = e.target.id }), { rootMargin: '-45% 0px -50% 0px' })
  links.forEach(([id]) => { const el = document.getElementById(id); if (el) spy.observe(el) })
  reveal = new IntersectionObserver((es) => es.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('in'); reveal.unobserve(e.target) }
  }), { rootMargin: '0px 0px -8% 0px' })
  document.querySelectorAll('.reveal').forEach((el) => reveal.observe(el))
})
onBeforeUnmount(() => {
  spy?.disconnect(); reveal?.disconnect()
  window.removeEventListener('scroll', onScroll)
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
    status.value = { ok: true, text: "Message sent. Thank you, I'll reply as soon as I can." }
    Object.assign(form, { name: '', email: '', subject: '', message: '', website: '' })
  } catch (e) {
    if (e.message === 'invalid') {
      status.value = { ok: false, text: e.detail || 'Please check the form fields.' }
    } else {
      // Backend asleep or unreachable: fall back to the visitor's email app so no message is lost.
      const body = encodeURIComponent(form.message + '\n\n- ' + form.name + ' (' + form.email + ')')
      window.location.href = 'mailto:' + p.email + '?subject=' + encodeURIComponent(form.subject) + '&body=' + body
      status.value = { ok: true, text: 'Opening your email app to send this message directly.' }
    }
  } finally {
    sending.value = false
  }
}
const stats = [
  [media.images.length, 'Designs'],
  [media.videos.length, 'Videos'],
  [content.services.groups.reduce((n, g) => n + g.items.length, 0), 'Services'],
]
</script>

<template>
  <a href="#work" class="sr-only">Skip to work</a>
  <header class="nav" :class="{ solid }">
    <div class="wrap">
      <a href="#home" class="brand"><i>B</i><span>{{ p.name }}</span></a>
      <nav class="links" :class="{ open: menu }" aria-label="Main">
        <a v-for="[id, label] in links" :key="id" :href="'#' + id" :class="{ on: active === id }" @click="menu = false">{{ label }}</a>
      </nav>
      <div class="nav-actions">
        <button class="icon-btn" :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'" @click="toggleTheme">
          <svg v-if="theme === 'dark'" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" /></svg>
          <svg v-else width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" /></svg>
        </button>
        <a href="#contact" class="btn primary hire">Hire me</a>
        <button class="icon-btn burger" :aria-expanded="menu" aria-label="Menu" @click="menu = !menu">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18M3 12h18M3 17h18" /></svg>
        </button>
      </div>
    </div>
  </header>

  <main>
    <section id="home" class="hero">
      <div class="wrap hero-grid">
        <div>
          <p class="eyebrow">Open for work · {{ p.location }}</p>
          <h1>Hi, I'm <em>{{ p.name }}</em></h1>
          <div class="roles"><span v-for="r in p.roles" :key="r">{{ r }}</span></div>
          <p class="lead">{{ p.intro }}</p>
          <div class="cta">
            <a href="#work" class="btn primary">View my work <span aria-hidden="true">→</span></a>
            <a href="#contact" class="btn">Get in touch</a>
          </div>
          <div class="stats"><div v-for="s in stats" :key="s[1]"><b>{{ s[0] }}</b><span>{{ s[1] }}</span></div></div>
        </div>
        <div class="hero-photo">
          <img :src="url(media.misc.profile.src)" :width="media.misc.profile.w" :height="media.misc.profile.h" alt="Portrait of Brendon Flores" fetchpriority="high" decoding="async" />
        </div>
      </div>
    </section>

    <section id="about" class="block">
      <div class="wrap">
        <p class="eyebrow"><b>01</b> About me</p>
        <div class="about-grid reveal">
          <h2 class="title">Social media manager &amp; <em>content creator</em></h2>
          <div class="copy"><p v-for="t in content.about.paragraphs" :key="t">{{ t }}</p></div>
        </div>
        <div v-for="tr in content.about.tracks" :key="tr.title" class="track reveal">
          <h3>{{ tr.title }}</h3>
          <div class="cards"><article v-for="i in tr.items" :key="i.name" class="card"><h4>{{ i.name }}</h4><p>{{ i.text }}</p></article></div>
        </div>

        <div class="facts">
          <div class="reveal">
            <h3>Skills</h3>
            <div v-for="g in content.skills" :key="g.title" class="fact-group"><h4>{{ g.title }}</h4><div class="pills"><span v-for="s in g.items" :key="s">{{ s }}</span></div></div>
          </div>
          <div class="reveal">
            <h3>Tools</h3>
            <div v-for="g in content.tools" :key="g.title" class="fact-group"><h4>{{ g.title }}</h4><div class="pills"><span v-for="s in g.items" :key="s">{{ s }}</span></div></div>
          </div>
          <div class="reveal">
            <h3>Recent experience</h3>
            <div v-for="g in content.experience" :key="g.title" class="fact-group">
              <h4>{{ g.title }}</h4>
              <div v-for="r in g.roles" :key="r.role" class="exp-role"><h5>{{ r.role }}</h5><ul><li v-for="x in r.points" :key="x">{{ x }}</li></ul></div>
            </div>
          </div>
          <div class="reveal">
            <h3>Industries I've worked with</h3>
            <div class="fact-group"><div class="pills"><span v-for="s in content.industries" :key="s">{{ s }}</span></div></div>
          </div>
        </div>
      </div>
    </section>

    <Work />

    <section id="services" class="block">
      <div class="wrap">
        <p class="eyebrow"><b>03</b> What I offer</p>
        <h2 class="title">Services that bring your <em>vision to life</em></h2>
        <p class="lead">{{ content.services.intro }}</p>
        <div v-for="g in content.services.groups" :key="g.title" class="svc-group">
          <h3>{{ g.title }}</h3>
          <div class="svc-list">
            <article v-for="(s, i) in g.items" :key="s.name" class="svc reveal">
              <span class="n">{{ String(i + 1).padStart(2, '0') }}</span>
              <h4>{{ s.name }}</h4>
              <p>{{ s.text }}</p>
              <ul><li v-for="x in s.list" :key="x">{{ x }}</li></ul>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section id="resume" class="block">
      <div class="wrap resume-grid">
        <div class="reveal">
          <p class="eyebrow"><b>04</b> My resume</p>
          <h2 class="title">My <em>credentials</em></h2>
          <p class="lead" style="margin-bottom: 28px">{{ content.resume.text }}</p>
          <div class="cta">
            <a class="btn primary" :href="file(content.resume.file)" download="Brendon_Flores_Resume.pdf">Download PDF</a>
            <a class="btn" :href="file(content.resume.file)" target="_blank" rel="noopener">Open in new tab ↗</a>
          </div>
        </div>
        <a class="preview reveal" :href="file(content.resume.file)" target="_blank" rel="noopener" aria-label="Open resume PDF">
          <img :src="url(media.misc.resumePreview)" alt="Resume preview" width="900" height="1200" loading="lazy" decoding="async" />
        </a>
      </div>
    </section>

    <section id="contact" class="block">
      <div class="wrap contact-grid">
        <div class="reveal">
          <p class="eyebrow"><b>05</b> Get in touch</p>
          <h2 class="title">Let's create something <em>amazing</em></h2>
          <p class="lead">{{ content.contact.text }}</p>
          <div class="contact-list">
            <a :href="'mailto:' + p.email"><span>Email</span><b>{{ p.email }}</b></a>
            <a :href="'tel:' + p.phone"><span>Phone</span><b>{{ p.phone }}</b></a>
            <div><span>Location</span><b>{{ p.contactLocation }}</b></div>
          </div>
          <div class="cta"><a v-for="l in p.links" :key="l.url" :href="l.url" target="_blank" rel="noopener" class="btn">{{ l.label }} ↗</a></div>
        </div>
        <form class="form reveal" @submit.prevent="send">
          <h3>Send me a message</h3>
          <div class="row">
            <label>Your name<input v-model.trim="form.name" required maxlength="120" autocomplete="name" /></label>
            <label>Your email<input v-model.trim="form.email" type="email" required maxlength="190" autocomplete="email" /></label>
          </div>
          <label>Subject<input v-model.trim="form.subject" required maxlength="190" /></label>
          <label>Tell me about your project<textarea v-model.trim="form.message" required minlength="10" maxlength="4000" rows="5"></textarea></label>
          <input v-model="form.website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true" name="website" />
          <button class="btn primary" :disabled="sending">{{ sending ? 'Sending…' : 'Send message' }}</button>
          <p v-if="status" class="msg" :class="status.ok ? 'ok' : 'err'" role="status">{{ status.text }}</p>
        </form>
      </div>
    </section>
  </main>

  <footer><div class="wrap"><span>© {{ new Date().getFullYear() }} {{ p.name }}</span><span>Built with Vue 3 &amp; Laravel</span></div></footer>
</template>
