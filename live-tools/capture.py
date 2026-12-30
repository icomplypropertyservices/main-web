"""Copy the live website into live/ as it is served. Read-only: ordinary page requests, no log-in, no deploy.
Starts from the December file list, then follows links and sitemaps for anything newer."""
import json,re,os,time,threading,html
from concurrent.futures import ThreadPoolExecutor
from urllib.parse import urljoin,urlsplit,unquote
import requests
from requests.adapters import HTTPAdapter
HOST='icomplypropertyservices.co.uk';H='https://'+HOST;OUT='live';T=os.path.dirname(os.path.abspath(__file__));N=10
S=requests.Session();S.mount('https://',HTTPAdapter(pool_connections=N,pool_maxsize=N));S.headers['User-Agent']='iComply-backup/1.0 (owner copy to GitHub)'
listed=set(json.load(open(T+'/paths-2026-12-05.json')));lock=threading.Lock()
clean=lambda p:p[:-10] if p.endswith('/index.html') else p[:-5] if p.endswith('.html') else p
key=lambda p:(clean(p).rstrip('/') or '/').lower()
got,failed,shadowed,redirects={}, {}, {}, {};known={key(p) for p in listed};found=set()
LINK=re.compile(r'''(?:href|src|action|poster)\s*=\s*["']([^"'\s>]+)["']|url\(["']?([^)"']+)["']?\)|<loc>\s*([^<\s]+)''',re.I)
def get(u):
    for n in range(5):
        try:
            r=S.get(H+u,timeout=40,allow_redirects=False)
            if r.status_code in(429,500,502,503,504):time.sleep(3*(n+1)**2);continue
            return r
        except requests.RequestException:time.sleep(2*(n+1))
def links(u,body):
    for a in LINK.finditer(body):
        l=html.unescape(a.group(1) or a.group(2) or a.group(3) or '')
        if l.startswith(('data:','mailto:','tel:','#','javascript:')):continue
        try:q=urlsplit(urljoin(H+u,l))
        except ValueError:continue
        if q.netloc in(HOST,'www.'+HOST) and re.fullmatch(r"/[\w/.\-=%~+@,&' ()]*",q.path) and '//' not in q.path and '..' not in q.path and not q.path.startswith(('/cdn-cgi','/.netlify')):yield q.path
def save(path,r):
    f=OUT+unquote(path)
    try:
        os.makedirs(os.path.dirname(f),exist_ok=True)
        with open(f,'wb') as o:o.write(r.content)
    except OSError as e:
        with lock:failed[path]=str(e)[:90]
        return
    if re.search('html|css|xml',r.headers.get('content-type','')):
        new=set(links(path,r.text))
        with lock:found.update(new)
    with lock:got[path]=len(r.content)
def follow(u):
    """Follow only slash or .html variations of the same address. Anything else is a real redirect."""
    r=get(u);k=key(u)
    for _ in range(4):
        if r is None or r.status_code not in(301,302,307,308):break
        n=urlsplit(urljoin(H+u,r.headers.get('location','')))
        if n.netloc!=HOST or key(n.path)!=k:return u,r,[r.status_code,r.headers.get('location')]
        u=n.path;r=get(u)
    return u,r,None
def one(path):
    if path in('/_headers','/_redirects','/netlify.toml'):return
    u,r,away=follow(clean(path) or '/')
    if away:
        with lock:shadowed[path]=away
    elif r is None or(r.status_code!=200 and path!='/404.html'):
        with lock:failed[path]=r.status_code if r is not None else 'no answer'
    else:save(path,r)
def extra(a):
    u,r,away=follow(a)
    if away:
        with lock:redirects[a]=away
    elif r is None or r.status_code!=200:
        with lock:failed['link '+a]=r.status_code if r is not None else 'no answer'
    else:
        ish='html' in r.headers.get('content-type','')
        save(u+'index.html' if u.endswith('/') else u+'.html' if ish and not u.endswith('.html') else u,r)
def run(f,items):
    items=sorted(items);t=time.time()
    with ThreadPoolExecutor(N) as x:
        for n,_ in enumerate(x.map(f,items),1):
            if n%2000==0:print(n,'of',len(items),round(time.time()-t),'s, failed',len(failed),flush=True)
run(one,listed)
for turn in range(5):
    todo={}
    for l in found:
        if key(l) not in known:todo.setdefault(key(l),l)
    known|=set(todo);print('round',turn,'extra links',len(todo),flush=True)
    if not todo:break
    if len(todo)>30000:print('too many new links, stopping there');break
    run(extra,todo.values())
rules={}
for l in open('website/_redirects'):
    w=l.split()
    if len(w)<2 or not w[0].startswith('/'):continue
    u=re.sub(r':\w+','stockport',w[0]).replace('*','stockport');r=get(u)
    if r is not None:rules[w[0]]={'asked':u,'status':r.status_code,'to':r.headers.get('location'),'old_rule':' '.join(w[1:])}
heads={}
for u in['/','/pages/services/','/assets/css/site.css','/robots.txt','/sitemap.xml','/favicon.svg','/not-a-real-page-check']+[p for p in(next((p for p in sorted(got) if p.endswith(e)),None) for e in('.woff2','.jpg','.webp','.js','.mp4')) if p]:
    r=get(u)
    if r is not None:heads[u]=[r.status_code,{k:v for k,v in r.headers.items() if k.lower() not in('set-cookie','x-nf-request-id','date','age','etag')}]
json.dump({'captured':time.strftime('%Y-%m-%d %H:%M UTC',time.gmtime()),'files':len(got),'bytes':sum(got.values()),'listed':len(listed),'new_since_5_dec':sorted(p for p in got if p not in listed),'failed':failed,'shadowed':shadowed,'redirects':redirects},open('live-tools/report.json','w'),indent=1)
json.dump({'rules':rules,'headers':heads},open('live-tools/behaviour.json','w'),indent=1)
print('files',len(got),'MB',sum(got.values())//10**6,'failed',len(failed),'shadowed',len(shadowed),'redirects',len(redirects))
assert len(got)>50000,'far fewer files than expected, not saving'
