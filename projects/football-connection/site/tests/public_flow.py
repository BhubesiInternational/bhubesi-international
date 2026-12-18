import re, sys, json, urllib.request, urllib.parse, http.cookiejar, os, time
B = sys.argv[1]; MAIL = sys.argv[2]
class NoRedir(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None
def client():
    cj = http.cookiejar.CookieJar()
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj), NoRedir)
def req(op, path, data=None, json_=False, files=None):
    h = {'Accept': 'application/json'} if json_ else {}
    body = None
    if data is not None: body = urllib.parse.urlencode(data, doseq=True).encode(); h['Content-Type'] = 'application/x-www-form-urlencoded'
    r = urllib.request.Request(B + path, data=body, headers=h)
    try: resp = op.open(r); return resp.status, resp.headers, resp.read().decode()
    except urllib.error.HTTPError as e: return e.code, e.headers, e.read().decode()
def csrf(html): m = re.search(r'name="csrf" value="([^"]+)"', html); return m.group(1) if m else ''
def check(label, cond, extra=''): print(('PASS ' if cond else 'FAIL ') + label, extra if not cond else ''); return cond
def mails():
    if not os.path.exists(MAIL): return ''
    return '\n'.join(json.loads(l)['subject'] + '\n' + json.loads(l)['body'] for l in open(MAIL) if l.strip())

a = client(); em = f"thabo{int(time.time())}@example.org"
s, h, t = req(a, '/join'); tok = csrf(t)
s, h, t = req(a, '/join', {'csrf': tok, 'name': 'Thabo Mokoena', 'email': em, 'dob': '1990-05-01', 'city': 'Soweto', 'club': 'Orlando Pirates', 'phone': '', 'intent': 'supporter', 'pw': 'Sawubona-2026!', 'pw2': 'Sawubona-2026!', 'popia': '1'})
check('register redirects', s == 303, (s, t[:300]))
m = re.findall(r'(https?://\S+/verify\?\S+)', mails())
check('verification mail sent', bool(m))
link = m[-1].replace('http://localhost', '').split('footballconnection.org')[-1] if m else ''
link = re.sub(r'^https?://[^/]+', '', m[-1]) if m else ''
s, h, t = req(a, link); check('verify link works', s in (200, 303), (s, t[:300]))
check('verify lands on the journey map', h.get('Location', '').endswith('/my?welcome=1'), h.get('Location'))
s, h, t = req(a, '/my'); check('/my after verify', s == 200, (s, h.get('Location')))
check('journey map shown', 'Your journey map' in t and 'Open your membership card' in t and 'aria-current="step"' in t, t[:200])
check('journey: email step done', bool(re.search(r'st-done[^>]*>\s*<span class="dot"[^>]*>✓</span>\s*<div><b>Confirm your email', t)))
s, h, t = req(a, '/my/card'); s, h, t = req(a, '/updates'); check('updates page', s == 200 and 'data-fb-page=' in t, s)
s, h, t = req(a, '/my'); check('journey: card and updates marked done', bool(re.search(r'st-done[^>]*>\s*<span class="dot"[^>]*>✓</span>\s*<div><b>Open your membership card', t)) and bool(re.search(r'st-done[^>]*>\s*<span class="dot"[^>]*>✓</span>\s*<div><b>Follow the latest updates', t)))
check('journey next step is branch', 'Join your branch</b>' in t and re.search(r'journey-next[^>]+href="/my/roles#join-branch"', t) is not None, re.findall(r'journey-next[^>]+', t))
check('bottom tab bar present', 'class="tabbar"' in t and 'href="/updates"' in t)
# memorial candle without words: approved at once
s, h, t = req(a, '/memorial/ellis-park-2001'); tok = csrf(t)
s, h, t = req(a, '/memorial/ellis-park-2001', {'csrf': tok, 'act': 'candle', 'message': ''}); check('member candle', s == 303, (s, t[:400]))
s, h, t = req(a, '/memorial/ellis-park-2001'); check('candle counted', '<span class="candle-count">1</span>' in t, re.findall(r'candle-count">\d+', t))
s, h, t = req(a, '/memorial/ellis-park-2001', {'csrf': tok, 'act': 'candle', 'message': ''}); check('second candle same day refused', s == 422)
# visitor candle with message: pending
v = client(); s, h, t = req(v, '/memorial/ellis-park-2001'); tok = csrf(t)
s, h, t = req(v, '/memorial/ellis-park-2001', {'csrf': tok, 'act': 'candle', 'name': 'Lerato', 'message': 'Rest well, all of you.'}); check('visitor message accepted', s == 303)
s, h, t = req(v, '/memorial/ellis-park-2001'); check('visitor message hidden until moderated', 'Rest well' not in t)
# family request
s, h, t = req(v, '/memorial/ellis-park-2001', {'csrf': tok, 'act': 'family', 'name': 'Nomsa D', 'email': 'nomsa@example.org', 'want': 'hide', 'message': 'Please hide this for our family for now.'}); check('family request', s == 303, (s, t[:300]))
# nomination by visitor
s, h, t = req(v, '/memorial'); tok = csrf(t)
s, h, t = req(v, '/memorial', {'csrf': tok, 'name': 'Sipho Ndlovu', 'kind': 'supporter', 'tribute': 'Sipho never missed a derby in forty years and led the branch choir.', 'submitter_name': 'Zanele', 'submitter_email': 'zanele@example.org', 'family': 'yes', 'consent': '1'})
check('nomination saved', s == 303, (s, t[:500]))
s, h, t = req(v, '/memorial'); check('nomination not public', 'Sipho Ndlovu' not in t)
# partners (JSON)
s, h, t = req(v, '/partners'); tok = csrf(t)
s, h, t = req(v, '/partners', {'csrf': tok, 'name': 'Ayanda K', 'email': 'ayanda@example.org', 'organisation': 'Acme', 'topic': 'Commercial sponsor', 'message': 'We would like to sponsor the branch tournament.', 'consent': '1'}, json_=True)
check('partners JSON', s == 200 and json.loads(t).get('ok'), (s, t[:300]))
s, h, t = req(v, '/partners', {'csrf': tok, 'name': 'Ayanda K', 'email': 'bad', 'organisation': 'Acme', 'message': 'x', 'consent': '1'})
check('partners error re-renders', s == 422 and 'valid email' in t and 'value="Acme"' in t, s)
# api dialog
s, h, t = req(v, '/api/enquiry', {'csrf': tok, 'kind': 'heritage-submit', 'topic': 'Share heritage', 'name': 'Bra Joe', 'email': 'joe@example.org', 'item': 'Photograph', 'era': '1970s', 'message': 'A photo of the 1973 team bus.', 'consent': '1', 'page': '/heritage'}, json_=True)
check('api enquiry', s == 200 and json.loads(t).get('ref', '').startswith('FC-E'), (s, t[:300]))
s, h, t = req(v, '/api/enquiry', {'csrf': 'bad', 'kind': 'contact'}, json_=True); check('api bad csrf is JSON', s == 400 and 'expired' in t, (s, t[:200]))
s, h, t = req(v, '/api/remembrance'); check('api remembrance', json.loads(t)['ok'])
# market quote and branches as a member
s, h, t = req(a, '/branches/register'); check('branch register page for member', s == 200 and 'csrf' in t, s)
s, h, t = req(a, '/my/card'); check('card page', s == 200, s)
s, h, t = req(a, '/my/roles'); check('roles page', s == 200, s)
s, h, t = req(a, '/admin'); check('admin denied to member', s in (403, 404), s)
print('enquiry mails:', len(re.findall('New enquiry', mails())))
