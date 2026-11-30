#!/usr/bin/env python3
"""Export a running local WordPress site to static HTML for GitHub Pages.

Usage: export-static.py <site-url> <out-dir> <pages-base-path> [--explicit-index]
  e.g. export-static.py http://localhost:8080 ../docs /30-seconds-of-code/

--explicit-index links to folder/index.html instead of folder/ and drops query
strings on links to other pages, for hosts that don't resolve directory URLs.

Crawls every same-site page and asset reachable from the home page, rewrites
links to relative paths (so it works under any sub-path), turns the enquiry
form into a demo-only form, and adds a "design preview" banner.
"""
import os, re, sys, posixpath, urllib.request, urllib.parse
from html import unescape

SITE, OUT, BASE = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
EXPLICIT = '--explicit-index' in sys.argv[4:]
host = urllib.parse.urlparse(SITE).netloc

BANNER = ('<div style="position:fixed;left:12px;bottom:12px;z-index:30;pointer-events:none;max-width:calc(100% - 90px);'
          'background:rgba(232,64,28,.92);color:#fff;font:600 10px/1.35 Inter,system-ui,sans-serif;letter-spacing:.06em;'
          'text-transform:uppercase;padding:6px 10px;border-radius:999px;box-shadow:0 4px 14px rgba(0,0,0,.25)">'
          'Design preview &middot; sample content &amp; stock photos</div>')
DEMO_JS = ('<script>document.addEventListener("submit",function(e){var f=e.target;'
           'if(!f.classList.contains("enquiry__form"))return;e.preventDefault();'
           'var n=document.createElement("div");n.className="enquiry__notice enquiry__notice--ok";'
           'n.innerHTML="<strong>Preview only.</strong> On the live WordPress site this form emails '
           'the enquiry to The Compound and saves a copy in the dashboard.";'
           'f.parentNode.insertBefore(n,f);n.scrollIntoView({behavior:"smooth",block:"center"});});</script>')

def local_path(path):
    path = urllib.parse.unquote(path)
    if path.endswith('/') or path == '':
        return path.lstrip('/') + 'index.html'
    return path.lstrip('/')

seen, queue, pages = set(), ['/'], {}
url_re = re.compile(r'''(?:href|src)=["']([^"'#]+)|url\(\s*['"]?([^'")]+)''')

def fetch(path):
    with urllib.request.urlopen(SITE + path) as r:
        return r.read(), r.headers.get_content_type()

while queue:
    path = queue.pop(0)
    if path in seen:
        continue
    seen.add(path)
    try:
        body, ctype = fetch(path)
    except Exception as e:
        print('skip', path, e)
        continue
    dest = os.path.join(OUT, local_path(path))
    os.makedirs(os.path.dirname(dest) or OUT, exist_ok=True)
    if ctype in ('text/html', 'text/css'):
        text = body.decode('utf-8')
        pages[dest] = (path, text, ctype)
        found = [unescape(m.group(1) or m.group(2)).strip() for m in url_re.finditer(text)]
        for m in re.finditer(r'''srcset=["']([^"']+)''', text):
            found += [part.strip().split(' ')[0] for part in unescape(m.group(1)).split(',') if part.strip()]
        for raw in found:
            u = urllib.parse.urlparse(urllib.parse.urljoin(SITE + path, raw))
            if u.netloc != host or u.query or '/wp-admin' in u.path or '/wp-json' in u.path \
                    or u.path.endswith(('.php', '/feed/', 'xmlrpc.php')) or '/feed' in u.path:
                continue
            if u.path not in seen:
                queue.append(u.path)
    else:
        open(dest, 'wb').write(body)

def rel(from_dest, to_path):
    from_dir = posixpath.dirname(posixpath.relpath(from_dest, OUT))
    target = to_path.lstrip('/')
    r = posixpath.relpath(target or '.', from_dir or '.')
    if to_path.endswith('/'):
        if EXPLICIT:
            r = 'index.html' if r == '.' else r + '/index.html'
        else:
            r = (r + '/') if r != '.' else './'
    return r

for dest, (path, text, ctype) in pages.items():
    def repl(m):
        full = m.group(0).replace('&#038;', '&').replace('&amp;', '&')
        u = urllib.parse.urlparse(full)
        q = ('?' + u.query.replace('&', '&amp;')) if u.query else ''
        if EXPLICIT and q and local_path(u.path or '/') != posixpath.relpath(dest, OUT):
            q = ''
        frag = ('#' + u.fragment) if u.fragment else ''
        return rel(dest, u.path or '/') + q + frag
    text = re.sub(re.escape(SITE) + r'''[^"'\s)<>]*''', repl, text)
    if ctype == 'text/html':
        text = re.sub(r'<link[^>]+(?:EditURI|wlwmanifest|alternate|https://api\.w\.org/)[^>]*>\n?', '', text)
        text = text.replace('action="../wp-admin/admin-post.php"', 'action="#"')
        text = re.sub(r'action="[^"]*admin-post\.php"', 'action="#"', text)
        text = re.sub(r'(<body[^>]*>)', r'\1' + BANNER, text, count=1)
        text = text.replace('</body>', DEMO_JS + '</body>')
    open(dest, 'w', encoding='utf-8').write(text)

# GitHub Pages 404 page: absolute links, since it is served at any depth.
try:
    body = urllib.request.urlopen(SITE + '/this-page-does-not-exist/').read()
except urllib.error.HTTPError as e:
    body = e.read()
text = body.decode('utf-8').replace(SITE + '/', BASE)
text = re.sub(r'(<body[^>]*>)', r'\1' + BANNER, text, count=1)
open(os.path.join(OUT, '404.html'), 'w', encoding='utf-8').write(text)
open(os.path.join(OUT, '.nojekyll'), 'w').close()
print(len(pages), 'pages/styles,', len(seen), 'urls crawled')
