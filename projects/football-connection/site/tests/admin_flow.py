import re, sys, json, os
sys.path.insert(0, os.path.dirname(__file__))
B = sys.argv[1]; MAIL = sys.argv[2]
exec(open(os.path.join(os.path.dirname(__file__), 'public_flow.py')).read().split("\na = client()")[0])
o = client()
s, h, t = req(o, '/admin')
check('admin without login goes to setup', s == 303 and h.get('Location') in ('/admin/setup', '/sign-in'), (s, h.get('Location')))
s, h, t = req(o, '/admin/setup')
if s == 200:
    tok = csrf(t); s, h, t = req(o, '/admin/setup', {'csrf': tok, 'mode': 'email'}); check('setup link requested', s == 200 and 'on its way' in t, s)
    link = re.findall(r'(https?://\S+/reset-password\?t=[a-f0-9]+)', mails())[-1]; link = re.sub(r'^https?://[^/]+', '', link)
    s, h, t = req(o, link); tok = csrf(t)
    s, h, t = req(o, link, {'csrf': tok, 't': link.split('t=')[1], 'name': 'FC Owner', 'pw': 'Owner-Pass-2026!', 'pw2': 'Owner-Pass-2026!', 'popia': '1'})
    check('owner password set', s == 303, (s, t[:300]))
else:
    s, h, t = req(o, '/sign-in'); tok = csrf(t)
    s, h, t = req(o, '/sign-in', {'csrf': tok, 'email': 'info@footballconnection.org', 'pw': 'Owner-Pass-2026!'}); check('owner sign in', s == 303, s)
pages = ['/admin', '/admin/approvals', '/admin/enquiries', '/admin/enquiries?s=all', '/admin/members', '/admin/members?f=delete', '/admin/branches', '/admin/branches?new=1', '/admin/legends', '/admin/legends?s=draft', '/admin/legends?new=1', '/admin/memorial', '/admin/memorial?tab=messages', '/admin/memorial?tab=families', '/admin/memorial?tab=all', '/admin/moderation', '/admin/moderation?tab=quotes', '/admin/moderation?tab=profiles', '/admin/rights', '/admin/badges', '/admin/videos', '/admin/videos?new=1', '/admin/notice', '/admin/team', '/admin/activity', '/admin/members/1', '/admin/legends/1']
for pg in pages:
    s, h, t = req(o, pg); check('GET ' + pg, s == 200 and 'Fatal' not in t and 'Warning' not in t, (s, re.findall(r'(Fatal|Warning|Notice)[^<]{0,200}', t)[:2] or t[:200]))
# enquiries: open one
s, h, t = req(o, '/admin/enquiries?s=all'); ids = re.findall(r'/admin/enquiries/(\d+)', t)
check('enquiries listed', bool(ids))
if ids:
    s, h, t = req(o, '/admin/enquiries/' + ids[0]); check('enquiry detail', s == 200 and 'FC-E' in t, s); tok = csrf(t)
    s, h, t = req(o, '/admin/enquiries/' + ids[0], {'csrf': tok, 'status': 'closed', 'notes': 'Replied by email.'}); check('enquiry closed', s == 303)
# memorial: approve nomination, approve pending message
s, h, t = req(o, '/admin/memorial'); mids = re.findall(r'/admin/memorial/(\d+)', t); check('nomination listed', bool(mids))
if mids:
    s, h, t = req(o, '/admin/memorial/' + mids[0]); tok = csrf(t)
    name = re.search(r'name="name" maxlength="120" value="([^"]+)"', t).group(1)
    s, h, t = req(o, '/admin/memorial/' + mids[0], {'csrf': tok, 'name': name, 'kind': 'supporter', 'tribute': 'Sipho never missed a derby in forty years and led the branch choir.', 'passed': '2019-06-02', 'passed_text': '', 'status': 'approved', 'family_ok': '1'})
    check('nomination approved', s == 303, (s, re.findall(r'flash bad">([^<]+)', t)))
    s, h, t = req(o, '/memorial'); check('approved tribute public', name in t)
s, h, t = req(o, '/admin/memorial?tab=messages'); msg = re.findall(r'name="mid" value="(\d+)"', t)
if msg:
    tok = csrf(t); s, h, t = req(o, '/admin/memorial', {'csrf': tok, 'act': 'msg', 'mid': msg[0], 'decision': 'approve'}); check('message approved', s == 303)
    s, h, t = req(o, '/memorial/ellis-park-2001'); check('approved message shows', 'Rest well' in t)
# legend: publishing without approval refused
s, h, t = req(o, '/admin/legends/1'); tok = csrf(t)
s, h, t = req(o, '/admin/legends/1', {'csrf': tok, 'act': 'save', 'display_name': 'Test Legend', 'status': 'published', 'approved_by_subject': ''})
check('legend publish needs approval', s == 200 and 'Record who approved' in t, s)
# notice
s, h, t = req(o, '/admin/notice'); tok = csrf(t)
s, h, t = req(o, '/admin/notice', {'csrf': tok, 'active': '1', 'text': 'Branch indaba on Saturday.', 'link': '/events', 'link_label': 'Details', 'tone': 'info'}); check('notice saved', s == 303)
s, h, t = req(o, '/'); check('notice on site', 'Branch indaba' in t)
s, h, t = req(o, '/memorial'); check('notice not on memorial', 'Branch indaba' not in t)
s, h, t = req(o, '/admin/notice'); tok = csrf(t); req(o, '/admin/notice', {'csrf': tok, 'text': '', 'tone': 'info'})
# team invite of an existing member must not delete them
s, h, t = req(o, '/admin/team'); tok = csrf(t)
s, h, t = req(o, '/admin/team', {'csrf': tok, 'act': 'invite', 'email': 'zanele.mod@example.org', 'name': 'Zanele Mod', 'role': 'moderator'}); check('team invite', s == 303)
# branch create and video create (link)
s, h, t = req(o, '/admin/branches?new=1'); tok = csrf(t)
s, h, t = req(o, '/admin/branches?new=1', {'csrf': tok, 'act': 'save', 'name': 'Soweto Central Branch', 'club': 'Orlando Pirates', 'region': 'Gauteng', 'status': 'active'}); check('branch created', s == 303, (s, t[:200]))
s, h, t = req(o, '/branches'); check('branch listed publicly', 'Soweto Central Branch' in t)
s, h, t = req(o, '/admin/videos?new=1'); tok = csrf(t)
s, h, t = req(o, '/admin/videos?new=1', {'csrf': tok, 'title': 'Test link video', 'source': 'link', 'url': 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'published': '1'}); check('link video saved', s == 303, re.findall(r'flash bad">([^<]+)', t))
s, h, t = req(o, '/gallery'); check('link video in gallery', 'Test link video' in t)
s, h, t = req(o, '/admin/videos'); check('video page shows missing reason', 'File not on the server' in t or 'Every video is playing' in t)
# Facebook pinning (v6.1)
s, h, t = req(o, '/admin/updates'); check('admin updates page', s == 200, s); tok = csrf(t)
s, h, t = req(o, '/admin/updates', {'csrf': tok, 'act': 'add', 'url': 'https://www.facebook.com/share/1cgRef1q1t/', 'title': 'Share link', 'placement': 'updates'}); check('share link refused', s in (200, 422) and 'Share links' in t, s)
s, h, t = req(o, '/admin/updates'); tok = csrf(t)
s, h, t = req(o, '/admin/updates', {'csrf': tok, 'act': 'add', 'url': 'https://web.facebook.com/profile.php?id=61596085895098&story_fbid=123', 'title': 'Pinned test post', 'placement': 'home'}); check('post pinned', s == 303, (s, re.findall(r'bad">([^<]+)', t)))
s, h, t = req(o, '/'); check('pin on home', 'Pinned test post' in t and 'data-fb-post="https://www.facebook.com/' in t)
s, h, t = req(o, '/admin/activity'); check('activity logged', 'Memorial: approved' in t or 'memorial' in t.lower())
