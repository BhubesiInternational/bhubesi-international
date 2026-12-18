/* Football Connection · shared behaviour for the website, My space and management.
   No inline scripts or styles anywhere, so the strict Content-Security-Policy holds. */
"use strict";
(() => {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const esc = s => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const CSRF = () => ($('meta[name="csrf"]') || {}).content || "";

  /* ---------- site notice: dismissed per notice version ---------- */
  const n = $(".site-notice[data-notice]");
  if (n) {
    const key = "fc-notice-" + n.dataset.notice;
    try { if (localStorage.getItem(key)) n.remove(); } catch (e) {}
    const x = $(".notice-x", n); if (x) x.addEventListener("click", () => { n.remove(); try { localStorage.setItem(key, "1"); } catch (e) {} });
  }
  $$("[data-back]").forEach(b => b.addEventListener("click", () => history.back()));

  /* ---------- request dialogs: saved to the enquiries inbox (/api/enquiry) ---------- */
  // [label, name, type, required, options]
  const FORMS = {
    "join-supporter": { title: "Connect with a supporters group", intro: "Tell us which branch you belong to, or the area where you would like to find one. A branch representative will review your request.",
      fields: [["Branch name, or the area you want to connect in", "branch", "text", 1], ["Province", "province", "text"], ["Your role", "role", "select", 0, ["Supporter", "Branch member", "Volunteer", "Branch executive"]]] },
    "branch-register": { title: "Register a branch", intro: "Branch registration and branch membership are separate. We verify every branch and its authorised representatives before it is listed. Signed-in members can also register a branch from their space.",
      fields: [["Branch name", "branch", "text", 1], ["Town or area", "area", "text", 1], ["Province", "province", "text", 1], ["Chairperson or authorised representative", "rep", "text", 1], ["Approximate number of members", "members", "text"], ["Anything else we should know", "message", "textarea"]] },
    "branch-update": { title: "Update your branch details", intro: "Keep your branch leadership, contacts and activities up to date. Only authorised representatives can change a verified listing.",
      fields: [["Branch name", "branch", "text", 1], ["Your position in the branch", "position", "text", 1], ["What needs updating?", "message", "textarea", 1]] },
    "heritage-submit": { title: "Contribute to the heritage archive", intro: "Share a photograph, a membership card, memorabilia or a story. Your story remains yours: we confirm ownership and permission before anything is published.",
      fields: [["What are you contributing?", "item", "select", 1, ["Photograph", "Membership card", "Memorabilia", "Oral history", "Written story", "Memorial tribute"]], ["Year or era", "era", "text"], ["Tell us the story behind it", "message", "textarea", 1], ["Publication preference", "publish", "select", 0, ["Public, once reviewed", "Private, for the archive only", "Not sure yet"]]] },
    "support-request": { title: "Community support enquiry", intro: "Tell us what you or your branch need and we will connect you with the right programme or partner. Please don't share sensitive health or personal details here.",
      note: "In an emergency, call SAPS on 10111 or the GBV Command Centre on 0800 428 428.",
      fields: [["Area or branch", "area", "text", 1], ["Topic", "topic2", "select", 1, ["Food support", "Wellbeing and recovery", "Heritage and recreation", "Youth development and skills", "Legends' academies", "Other"]], ["How can we help?", "message", "textarea", 1]] },
    "stokvel": { title: "Stokvel network: register your interest", intro: "Supporters at Legends Unite discussed building a 4,000-strong stokvel network. Register your interest and we will invite you to the next discussion.",
      note: "Registering interest commits you to nothing. Football Connection does not collect, hold or invest anyone's money.",
      fields: [["Area or branch", "area", "text", 1], ["Your interest", "interest", "select", 1, ["Learn about the network", "I represent an existing stokvel", "Help organise a discussion"]], ["Anything else", "message", "textarea"]] },
    "business-submit": { title: "List a supporter-owned business", intro: "Tell us about your business. We verify every listing before it appears in the directory.",
      fields: [["Business name", "business", "text", 1], ["Area", "area", "text", 1], ["Branch you belong to", "branch", "text"], ["Products or services", "message", "textarea", 1]] },
    "opportunity-submit": { title: "Share an opportunity", intro: "Jobs, training, mentorship, procurement or sponsorship that could benefit supporters. Every opportunity is reviewed before it is shared.",
      fields: [["Organisation", "org", "text", 1], ["Type of opportunity", "opp_type", "select", 1, ["Employment", "Training", "Skills", "Mentorship", "Procurement", "Sponsorship"]], ["Closing date (if any)", "closing", "text"], ["Describe the opportunity", "message", "textarea", 1]] },
    "event-submit": { title: "Propose a branch event", intro: "Tell us the host branch, purpose, venue and date. The relevant structure will review the proposal with you.",
      fields: [["Event name", "event", "text", 1], ["Host branch", "branch", "text", 1], ["Proposed date", "date", "text"], ["Venue or area", "venue", "text"], ["Purpose and programme", "message", "textarea", 1]] },
    "partner-submit": { title: "Partnership enquiry", intro: "Describe the supporter or community need you want to meet, and the practical contribution your organisation can make.",
      fields: [["Organisation", "organisation", "text", 1], ["Area of collaboration", "area2", "select", 1, ["Supporters and branches", "Heritage", "Wellbeing", "Economic empowerment", "Youth development", "Events"]], ["Your proposal", "message", "textarea", 1]] },
    "legend-enquiry": { title: "Speak to the legends desk", intro: "Football Connection manages legend profiles on behalf of legends and their families. Tell us who you are and how we can help. Nothing is published without the legend's or family's approval.",
      fields: [["I am", "relation", "select", 1, ["The legend", "A family member", "A representative or manager", "Organising an event", "Media", "Other"]], ["Which legend?", "legend", "text", 1], ["How can we help?", "message", "textarea", 1]] },
    "legend-correction": { title: "Suggest a correction to the legends register", intro: "Help us get the record right. If you are a legend, a family member or a researcher, tell us what should change and where it comes from.",
      fields: [["Legend's name", "legend", "text", 1], ["What should be corrected?", "message", "textarea", 1], ["Source (link, book or personal knowledge)", "source", "text"]] }
  };
  let dlg;
  function panel(html) {
    if (!dlg) { dlg = document.createElement("dialog"); dlg.className = "fcd"; dlg.setAttribute("aria-labelledby", "fcdTitle"); dlg.addEventListener("click", e => { if (e.target === dlg) dlg.close(); }); document.body.appendChild(dlg); }
    dlg.innerHTML = `<div class="fcd-box"><button type="button" class="fcd-x" aria-label="Close">×</button>${html}</div>`;
    $(".fcd-x", dlg).onclick = () => dlg.close();
    if (!dlg.open) dlg.showModal();
    return dlg;
  }
  function field([label, name, type, req, opts], pre) {
    const id = "f-" + name, r = req ? " required" : "", v = esc(pre[name] || "");
    let input;
    if (type === "textarea") input = `<textarea id="${id}" name="${name}"${r}>${v}</textarea>`;
    else if (type === "select") input = `<select id="${id}" name="${name}"${r}>${opts.map(o => `<option${o === pre[name] ? " selected" : ""}>${esc(o)}</option>`).join("")}</select>`;
    else input = `<input id="${id}" name="${name}" type="${type}" value="${v}"${r}>`;
    return `<label for="${id}">${esc(label)}${req ? "" : " <small>(optional)</small>"} ${input}</label>`;
  }
  function openForm(key, pre = {}) {
    const F = FORMS[key]; if (!F) return;
    const me = document.body.dataset;
    const d = panel(`<p class="eyebrow">Football Connection</p><h2 id="fcdTitle">${esc(F.title)}</h2><p class="fcd-intro">${esc(F.intro)}</p>
      ${F.note ? `<p class="fcd-note">${esc(F.note)}</p>` : ""}
      <form class="form fcd-form" action="/api/enquiry" method="post" data-ajax>
        <input type="hidden" name="csrf" value="${esc(CSRF())}"><input type="hidden" name="kind" value="${esc(key)}"><input type="hidden" name="topic" value="${esc(F.title)}"><input type="hidden" name="page" value="${esc(location.pathname)}">
        <label class="hp" aria-hidden="true">Leave empty <input name="website" tabindex="-1" autocomplete="off"></label>
        <div class="row2"><label for="f-name">Full name <input id="f-name" name="name" required autocomplete="name" value="${esc(me.name || "")}"></label><label for="f-email">Email <input id="f-email" name="email" type="email" required autocomplete="email" value="${esc(me.email || "")}"></label></div>
        <label for="f-phone">Mobile <small>(optional)</small> <input id="f-phone" name="phone" type="tel" autocomplete="tel"></label>
        ${F.fields.map(f => field(f, pre)).join("")}
        <label class="check"><input type="checkbox" name="consent" value="1" required><span>I agree that Football Connection may keep my details to respond to this request. See the <a href="/privacy">privacy notice</a>.</span></label>
        <button class="btn" type="submit">Send</button>
        <p class="msg" hidden role="status"></p>
      </form>`);
    setTimeout(() => { const first = $("input:not([type=hidden]):not([tabindex='-1'])", d); first && first.focus(); }, 30);
  }
  document.addEventListener("click", e => {
    const t = e.target.closest("[data-form]"); if (!t || !FORMS[t.dataset.form]) return;
    e.preventDefault();
    const pre = {}; (t.dataset.prefill || "").split(";").forEach(p => { const i = p.indexOf("="); if (i > 0) pre[p.slice(0, i)] = p.slice(i + 1); });
    openForm(t.dataset.form, pre);
  });
  const qf = new URLSearchParams(location.search).get("form"); if (qf && FORMS[qf]) openForm(qf);

  /* Any form marked data-ajax is sent in the background; without JavaScript it posts normally
     and the server answers with a page, so nothing depends on this script. */
  document.addEventListener("submit", async e => {
    const f = e.target; if (!f.matches("form[data-ajax]")) return;
    e.preventDefault();
    const msg = $(".msg", f), btn = $("button[type=submit]", f);
    if (!f.checkValidity()) { f.reportValidity(); return; }
    const label = btn.textContent; btn.disabled = true; btn.textContent = "Sending…"; if (msg) msg.hidden = true;
    try {
      const r = await fetch(f.action, { method: "POST", body: new FormData(f), headers: { Accept: "application/json", "X-CSRF": CSRF() }, credentials: "same-origin" });
      const j = await r.json().catch(() => ({}));
      if (!r.ok || !j.ok) throw new Error(j.error || "We couldn't send your message.");
      const done = document.createElement("div"); done.className = "fcd-done"; done.setAttribute("role", "status");
      done.innerHTML = `<b>Thank you.</b><p>${esc(j.message || "Your message has reached the Football Connection team. We'll reply by email.")}</p>${j.ref ? `<p class="muted">Your reference: ${esc(j.ref)}</p>` : ""}`;
      if (f.closest("dialog")) { const c = document.createElement("button"); c.type = "button"; c.className = "btn"; c.textContent = "Close"; c.onclick = () => f.closest("dialog").close(); done.appendChild(c); }
      f.replaceWith(done);
    } catch (err) {
      if (msg) { msg.className = "msg err"; msg.textContent = `${err.message} Please try again, or email info@footballconnection.org.`; msg.hidden = false; }
      btn.disabled = false; btn.textContent = label;
    }
  });


  /* ---------- journey map: fill the progress bar ---------- */
  document.querySelectorAll(".journey-meter em[data-pct]").forEach(el => requestAnimationFrame(() => { el.style.width = Math.min(100, +el.dataset.pct || 0) + "%"; }));

  /* ---------- Facebook: the live Page timeline and pinned posts ----------
     Loaded only when scrolled into view (saves mobile data), sized to the screen. The link inside
     each box stays as a fallback when Facebook is blocked or slow. */
  const fbFrame = (src, w, h, title) => { const f = document.createElement("iframe"); f.src = src; f.width = w; f.height = h; f.title = title; f.loading = "lazy";
    f.setAttribute("allow", "encrypted-media; picture-in-picture; web-share; clipboard-write"); f.setAttribute("allowfullscreen", ""); f.className = "fb-frame"; return f; };
  const fbLoad = el => {
    if (el.dataset.loaded) return; el.dataset.loaded = "1";
    const w = Math.max(180, Math.min(500, Math.floor(el.clientWidth || 340)));
    let f;
    if (el.dataset.fbPage) {
      const h = Math.min(+el.dataset.height || 640, Math.max(480, Math.round(innerHeight * .85)));
      f = fbFrame(`https://www.facebook.com/plugins/page.php?href=${encodeURIComponent(el.dataset.fbPage)}&tabs=timeline&width=${w}&height=${h}&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=false`, w, h, "Football Connection on Facebook");
    } else {
      const u = el.dataset.fbPost, video = el.dataset.kind === "video", reel = /\/reel\//i.test(u);
      const h = video ? (reel ? Math.min(640, Math.round(w * 16 / 9)) : Math.round(w * 9 / 16)) : Math.round(Math.min(720, w * 1.35));
      f = fbFrame(`https://www.facebook.com/plugins/${video ? "video" : "post"}.php?href=${encodeURIComponent(u)}&show_text=${video ? "false" : "true"}&width=${w}`, w, h, "Facebook post");
    }
    el.classList.add("fb-on"); el.insertBefore(f, el.querySelector(".fb-fallback"));
  };
  const fbEls = document.querySelectorAll("[data-fb-page],[data-fb-post]");
  if (fbEls.length) {
    if ("IntersectionObserver" in window) { const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { fbLoad(e.target); io.unobserve(e.target); } }), { rootMargin: "300px" }); fbEls.forEach(el => io.observe(el)); }
    else fbEls.forEach(fbLoad);
  }

  /* ---------- registration: guardian details only for ages 13 to 17 ---------- */
  const dob = $("#dob"), g = $("#guardian");
  if (dob && g) {
    const check = () => {
      const v = dob.value; let minor = false;
      if (/^\d{4}-\d{2}-\d{2}$/.test(v)) {
        const b = new Date(v + "T00:00:00"), now = new Date();
        let a = now.getFullYear() - b.getFullYear(); const m = now.getMonth() - b.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < b.getDate())) a--;
        minor = a < 18;
      }
      g.hidden = !minor; $$("input", g).forEach(i => i.required = minor);
    };
    dob.addEventListener("change", check); dob.addEventListener("input", check); check();
  }

  /* ---------- membership card QR ---------- */
  const qr = $("#qr");
  if (qr && window.qrcode) {
    const q = window.qrcode(0, "M"); q.addData(qr.dataset.url); q.make();
    qr.innerHTML = q.createSvgTag({ cellSize: 3, margin: 0, scalable: true });
    const svg = $("svg", qr); if (svg) { svg.setAttribute("width", "112"); svg.setAttribute("height", "112"); svg.setAttribute("role", "img"); svg.setAttribute("aria-label", "Membership QR code"); }
  }
  const pb = $("#printCard"); if (pb) pb.addEventListener("click", () => window.print());

  /* ---------- confirmations ---------- */
  $$("form[data-confirm]").forEach(f => f.addEventListener("submit", e => {
    const box = $("input[name=confirm]", f);
    if (box) { if (!box.checked) { e.preventDefault(); box.focus(); box.closest("label")?.classList.add("need"); } return; }
    if (!confirm(f.dataset.confirm)) e.preventDefault();
  }));

  /* ---------- character counters ---------- */
  $$("textarea[maxlength]").forEach(t => {
    const c = document.createElement("small"); c.className = "count"; t.after(c);
    const upd = () => c.textContent = `${t.value.length} / ${t.maxLength}`; t.addEventListener("input", upd); upd();
  });

  /* ---------- gallery: the server lists only videos that can play, and renders the first one.
     Cards are real links (?v=slug), so the gallery works without JavaScript; this swaps in place. ---------- */
  const stage = $("#vgStage"), grid = $("#vgGrid");
  if (stage && grid) {
    const player = $(".vg-player", stage);
    const show = (c, autoplay) => {
      const d = c.dataset; player.innerHTML = "";
      if (d.embed) {
        const i = document.createElement("iframe"); i.src = d.embed; i.title = d.title; i.allow = "encrypted-media; fullscreen; picture-in-picture"; i.allowFullscreen = true; player.appendChild(i);
      } else {
        const v = document.createElement("video"); v.controls = true; v.playsInline = true; v.preload = "metadata"; if (d.poster) v.poster = d.poster;
        const s = document.createElement("source"); s.src = d.src; s.type = "video/mp4"; v.appendChild(s);
        s.addEventListener("error", () => { player.innerHTML = '<div class="vg-ext"><p>This video could not play on your device. Please try again on Wi-Fi, or <a href="/contact">tell us</a>.</p></div>'; });
        player.appendChild(v); if (autoplay) v.play().catch(() => {});
      }
      $("#vgEvent").textContent = d.event || ""; $("#vgTitle").textContent = d.title; $("#vgSpeaker").textContent = d.speaker || "";
      $("#vgRole").textContent = d.role || ""; $("#vgDesc").textContent = d.text || ""; $("#vgMeta").textContent = d.meta || "";
      $$(".vg-card", grid).forEach(x => x.setAttribute("aria-current", x === c ? "true" : "false"));
      const cp = $("#vgCopied"); if (cp) cp.hidden = true;
      stage.dataset.slug = d.slug;
    };
    $$(".vg-card", grid).forEach(c => c.addEventListener("click", e => {
      e.preventDefault(); show(c, true); history.replaceState(null, "", "?v=" + encodeURIComponent(c.dataset.slug));
      stage.scrollIntoView({ behavior: matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block: "start" });
    }));
    const share = $("#vgShare");
    if (share) share.addEventListener("click", () => {
      const url = location.origin + "/gallery?v=" + encodeURIComponent(stage.dataset.slug || ""), out = $("#vgCopied");
      const ok = () => { out.textContent = "Link copied"; out.hidden = false; }, fail = () => { out.textContent = url; out.hidden = false; };
      if (navigator.clipboard) navigator.clipboard.writeText(url).then(ok, fail); else fail();
    });
    const v0 = $("video", player);
    if (v0) $$("source", v0).forEach(s => s.addEventListener("error", () => { player.innerHTML = '<div class="vg-ext"><p>This video could not play on your device. Please try again on Wi-Fi, or <a href="/contact">tell us</a>.</p></div>'; }));
  }

  /* ---------- filters on server-rendered lists (works without JS via ?q=) ---------- */
  $$("[data-filter]").forEach(inp => {
    const list = $(inp.dataset.filter); if (!list) return;
    const items = $$("[data-search]", list), count = $(inp.dataset.count || "#none");
    inp.addEventListener("input", () => {
      const s = inp.value.trim().toLowerCase(); let shown = 0;
      items.forEach(it => { const ok = !s || it.dataset.search.includes(s); it.hidden = !ok; if (ok) shown++; });
      if (count) count.textContent = shown === items.length ? `${items.length} listed` : `${shown} of ${items.length}`;
    });
  });
})();
