import re, sys, os
B = sys.argv[1]; MAIL = sys.argv[2]
exec(open(os.path.join(os.path.dirname(__file__), 'public_flow.py')).read().split("\na = client()")[0])
m = client()
link = [l for l in re.findall(r'(https?://\S+/reset-password\?t=[a-f0-9]+)', mails())][-1]; link = re.sub(r'^https?://[^/]+', '', link)
s, h, t = req(m, link); tok = csrf(t)
s, h, t = req(m, link, {'csrf': tok, 't': link.split('t=')[1], 'name': 'Zanele Mod', 'pw': 'Moderator-2026!', 'pw2': 'Moderator-2026!', 'popia': '1'}); check('moderator accepts invite', s == 303, (s, t[:200]))
for pg, ok in [('/admin', 200), ('/admin/approvals', 200), ('/admin/members', 200), ('/admin/memorial', 200), ('/admin/team', 403), ('/admin/activity', 403), ('/admin/legends', 403), ('/admin/videos', 403), ('/admin/notice', 403)]:
    s, h, t = req(m, pg); check(f'moderator {pg} -> {ok}', s == ok, s)
s, h, t = req(m, '/admin/enquiries?s=all'); check('moderator does not see owner-desk partner enquiry', 'Partnership enquiry' not in t)
s, h, t = req(m, '/admin'); check('moderator nav hides Team', '/admin/team' not in t)
