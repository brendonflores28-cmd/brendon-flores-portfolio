import { createSSRApp } from 'vue'
import { renderToString } from 'vue/server-renderer'
import App from './App.vue'
import Project from './Project.vue'

export const render = () => renderToString(createSSRApp(App))
export const renderProject = () => renderToString(createSSRApp(Project))
