// Adds the town pages to the live site without changing or removing any file on it.
// It lists the files live now, keeps every one by its fingerprint, adds one function, the missing
// pictures and one redirect rule, and makes a private draft. Only with PUBLISH=yes, and only if the
// draft passes every check, does the draft become the live site.
import fs from 'node:fs'
import path from 'node:path'
import { createHash } from 'node:crypto'
import { execFileSync } from 'node:child_process'
const API = process.env.NETLIFY_API || 'https://api.netlify.com/api/v1'
const SITE = '545c5016-825a-498c-923d-f5a177875b31'
const TOKEN = process.env.NETLIFY_AUTH_TOKEN
if (!TOKEN) throw new Error('NETLIFY_AUTH_TOKEN is not set')
const here = import.meta.dirname, root = path.join(here, '../..')
const sha = (b, how = 'sha1') => createHash(how).update(b).digest('hex')
const wait = ms => new Promise(r => setTimeout(r, ms))
async function api(p, o = {}) {
  for (let go = 1; ; go++) {
    const r = await fetch(API + p, { ...o, headers: { authorization: 'Bearer ' + TOKEN, ...o.headers } })
    if (r.ok) return r
    if (go > 5 || (r.status < 500 && r.status !== 429)) throw new Error(`${o.method || 'GET'} ${p} -> ${r.status} ${(await r.text()).slice(0, 300)}`)
    await wait(3000 * go)
  }
}
const json = async (p, o) => (await api(p, o)).json()

const site = await json(`/sites/${SITE}`)
const before = site.published_deploy?.id
const live = {}
// Netlify may send the list whole or in pages of its own size. Ask for ten at a time until nothing new comes.
for (let page = 1; page < 5000; page += 10) {
  const n = Object.keys(live).length
  const lists = await Promise.all([...Array(10)].map((_, k) => json(`/sites/${SITE}/files?page=${page + k}`)))
  for (const f of lists.flat()) live[f.path] = f.sha
  if (Object.keys(live).length === n) break
}
const count = Object.keys(live).length
console.log('live release', before, 'files', count)
if (count < 54000) throw new Error('The live file list looks short. Stopping so nothing is lost.')
for (const f of ['/_redirects', '/_headers', '/index.html']) if (!live[f]) throw new Error(f + ' is missing from the live list')

// The redirect rules must arrive byte for byte, so each way of asking is checked against the fingerprint.
let rules
const raw = { accept: 'application/vnd.bitballoon.v1.raw' }
for (const [from, headers] of [
  [`/sites/${SITE}/files/_redirects`, raw], [`/sites/${SITE}/files/%2F_redirects`, raw], [`/sites/${SITE}/files//_redirects`, raw],
  [`/deploys/${before}/files/_redirects`, raw], [`/sites/${SITE}/files/_redirects`, { ...raw, 'content-type': raw.accept }],
  [`/sites/${SITE}/files/_redirects`, {}],
]) {
  try {
    const r = await api(from, { headers }), b = Buffer.from(await r.arrayBuffer()), ok = sha(b) === live['/_redirects']
    console.log(from, r.headers.get('content-type'), b.length, 'bytes', ok ? 'MATCH' : 'no match: ' + JSON.stringify(b.toString().slice(0, 160)))
    if (ok) { rules = b.toString(); break }
  } catch (e) { console.log(e.message.slice(0, 200)) }
}
if (!rules) throw new Error('The redirect rules did not arrive whole')
const RULES = ['/pages/keywords/:keyword/:town  /.netlify/functions/town  200', '/pages/keywords/:keyword  /.netlify/functions/town  200']
const lines = rules.split('\n').filter(l => !RULES.includes(l.trim()))
// Directly above the first rule that would catch these addresses, so earlier, more exact rules still win.
const at = lines.findIndex(l => /^\/pages\/(keywords\/)?(\*|:\S+\/(\*|:\S+))\s/.test(l))
if (at < 0) throw new Error('Could not find the rule that removed these pages')
console.log('putting the town rule above:', lines[at])
lines.splice(at, 0, ...RULES)

const mine = { '/_redirects': Buffer.from(lines.join('\n')) }
const pics = path.join(root, 'website/assets/images/page-types/keywords')
for (const f of fs.readdirSync(pics)) { const p = '/assets/images/page-types/keywords/' + f; if (!live[p]) mine[p] = fs.readFileSync(path.join(pics, f)) }
const files = { ...live }
for (const p in mine) files[p] = sha(mine[p])
for (const p in live) if (p !== '/_redirects' && files[p] !== live[p]) throw new Error('would change ' + p)

const tmp = fs.mkdtempSync(path.join(process.env.RUNNER_TEMP || '/tmp', 'town-'))
fs.copyFileSync(process.env.BUNDLE, path.join(tmp, 'town.js'))
execFileSync('zip', ['-q', '-X', 'town.zip', 'town.js'], { cwd: tmp })
const zip = fs.readFileSync(path.join(tmp, 'town.zip'))

let d = await json(`/sites/${SITE}/deploys?title=${encodeURIComponent('Town pages back')}`, { method: 'POST', headers: { 'content-type': 'application/json' }, body: JSON.stringify({ files, functions: { town: sha(zip, 'sha256') }, draft: true, async: true }) })
const until = async (ok, what) => { for (let i = 0; i < 400; i++) { d = await json(`/deploys/${d.id}`); if (d.state === 'error') throw new Error('Netlify: ' + d.error_message); if (ok(d)) return; await wait(process.env.NETLIFY_API ? 5 : 3000) } throw new Error('Timed out: ' + what) }
await until(x => !['new', 'preparing', 'pending_review'].includes(x.state), 'prepare')
const bySha = Object.fromEntries(Object.entries(mine).map(([p, b]) => [sha(b), [p, b]]))
for (const s of d.required || []) {
  if (!bySha[s]) throw new Error('Netlify asked for a live file it should already hold: ' + s)
  const [p, body] = bySha[s]
  await api(`/deploys/${d.id}/files${p.split('/').map(encodeURIComponent).join('/')}`, { method: 'PUT', headers: { 'content-type': 'application/octet-stream' }, body })
}
if ((d.required_functions || []).length) await api(`/deploys/${d.id}/functions/town?runtime=js`, { method: 'PUT', headers: { 'content-type': 'application/octet-stream' }, body: zip })
await until(x => x.state === 'ready', 'finish')
const draft = process.env.DRAFT_URL || d.deploy_ssl_url
console.log('draft', draft)

const bad = []
const see = async (p, want, has) => { const r = await fetch(draft + p, { redirect: 'manual' }); const t = await r.text(); if (r.status !== want || (has && !t.includes(has))) bad.push(`${p} gave ${r.status}, wanted ${want}`) }
const kws = fs.readFileSync(path.join(here, 'data/keywords.txt'), 'utf8').trim().split('\n')
for (let i = 0; i < kws.length; i += 25) await see(`/pages/keywords/${kws[i]}/burnley`, 200, '<h1')
await see('/pages/keywords/not-a-thing/burnley', 301)
await see('/pages/keywords/not-a-thing', 301)
const html = Object.keys(live).filter(p => p.endsWith('/index.html') && !/^\/(shop|products)\//.test(p))
for (let i = 0; i < html.length; i += Math.ceil(html.length / 60)) { const p = html[i].slice(0, -10); const a = await fetch('https://icomplypropertyservices.co.uk' + p, { redirect: 'manual' }); await see(p, a.status) }
if (bad.length) { console.error(bad.slice(0, 20).join('\n')); throw new Error(bad.length + ' checks failed. The live site has not been changed.') }
console.log('every check passed')
if (process.env.PUBLISH !== 'yes') { console.log('Draft only. The live site has not been changed.'); process.exit(0) }
const now = (await json(`/sites/${SITE}`)).published_deploy?.id
if (now !== before) throw new Error('Someone else published while this ran. Nothing changed: run it again.')
await api(`/sites/${SITE}/deploys/${d.id}/restore`, { method: 'POST' })
console.log('LIVE. To undo, publish release', before, 'in Netlify.')
