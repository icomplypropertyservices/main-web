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

const gone = () => new Response('<!doctype html><title>Page removed</title><p>This page has been removed. <a href="/">Go to the home page</a>.', {
  status: 410, headers: { 'content-type': 'text/html; charset=utf-8', 'x-robots-tag': 'noindex', 'netlify-cdn-cache-control': 'public, durable, s-maxage=2592000' } })

export default async request => {
  const path = new URL(request.url).pathname.replace(/\/+$/, '')
  const m = path.match(/^\/pages\/keywords\/([a-z0-9-]+)(?:\/([a-z0-9-]+))?$/)
  if (!m || !KNOWN.has(m[1])) return gone()
  const r = await page(new Request(SITE + path), { next: async () => new Response('', { status: 404 }) })
  if (r.status === 404 || r.status === 410) return gone()
  const h = new Headers(r.headers)
  // Each page is made once, then kept on Netlify's servers, so repeat visits cost no compute.
  if (r.status === 200) {
    h.set('cache-control', 'public, max-age=3600')
    h.set('netlify-cdn-cache-control', 'public, durable, s-maxage=31536000')
    h.set('netlify-vary', 'query=none')
  }
  return new Response(r.body, { status: r.status, headers: h })
}
