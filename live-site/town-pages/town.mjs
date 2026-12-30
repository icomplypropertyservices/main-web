// Puts the keyword x town pages back (1,045,678 addresses) using the October page code.
// Real files on the site always win, so this only answers addresses that have no file.
import page from '../../netlify/edge-functions/town-matrix.js'
import keywords from './data/keywords.json' with { type: 'json' }
import places from './data/places.json' with { type: 'json' }
import services from './data/services.json' with { type: 'json' }
import nationwide from './data/nationwide.json' with { type: 'json' }
import manufacturers from './data/manufacturers.json' with { type: 'json' }
import jobs from './data/jobs.json' with { type: 'json' }
import known from './data/keywords.txt'
import live from './data/live-hubs.txt'
import keywordServices from '../../website/data/keyword-services.json' with { type: 'json' }
import keywordFallback from '../../website/data/keyword-service-fallback.json' with { type: 'json' }

const SITE = 'https://icomplypropertyservices.co.uk'
const DATA = { keywords, places, services, nationwide, manufacturers, jobs }
const KNOWN = new Set(known.trim().split('\n'))
const real = globalThis.fetch
// The October code reads its lists over the web. Hand them over from memory instead: no extra requests.
globalThis.fetch = async (u, o) => {
  const url = new URL(u?.url || u)
  if (url.origin !== SITE) return real(u, o)
  const list = url.pathname.match(/^\/assets\/matrix\/([a-z]+)\.json$/)
  if (list && DATA[list[1]]) return Response.json(DATA[list[1]])
  const hub = url.pathname.match(/^\/pages\/keywords\/([a-z0-9-]+)$/)
  if (hub && KNOWN.has(hub[1])) return new Response('ok')
  return new Response('', { status: 404 })
}

// No visitor lands on an error. An address with no page goes to the closest page that does exist:
// that keyword's guide, else its service, else the list of services.
const FILES = new Set(live.trim().split('\n'))
const nearest = (keyword, town) => {
  const service = keywordServices[keyword] || keywordFallback[keyword]
  const to = [town && `/pages/keywords/${keyword}`, service && `/pages/services/${service}`].find(p => p && FILES.has(p)) || '/pages/services'
  return new Response(null, { status: 301, headers: { location: SITE + to + '/', 'cache-control': 'public, max-age=3600', 'netlify-cdn-cache-control': 'public, durable, s-maxage=2592000' } })
}

export default async request => {
  const path = new URL(request.url).pathname.replace(/\/+$/, '')
  const m = path.match(/^\/pages\/keywords\/([a-z0-9-]+)(?:\/([a-z0-9-]+))?$/)
  if (!m) return nearest()
  if (!m[2] || !KNOWN.has(m[1])) return nearest(m[1], m[2])
  let r
  try { r = await page(new Request(SITE + path), { next: async () => new Response('', { status: 404 }) }) } catch (e) { console.error(path, e) }
  // A fault must not be remembered as a permanent move, so this one is temporary.
  if (!r || r.status >= 500) return Response.redirect(SITE + '/pages/services/', 302)
  if (r.status !== 200) return nearest(m[1], m[2])
  const h = new Headers(r.headers)
  // Each page is made once, then kept on Netlify's servers, so repeat visits cost no compute.
  h.set('cache-control', 'public, max-age=3600')
  h.set('netlify-cdn-cache-control', 'public, durable, s-maxage=31536000')
  return new Response(r.body, { status: 200, headers: h })
}
