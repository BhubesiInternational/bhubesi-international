/* Football Connection · site script
   Every block checks that its section exists, so one file serves every page. */
"use strict";
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const still = matchMedia("(prefers-reduced-motion: reduce)").matches;
const IMG = n => `/assets/img/${n}.jpg`;
const fmtN = n => n.toLocaleString("en-ZA").replace(/\s/g, ",");
const fmtD = d => new Date(d + "T12:00:00").toLocaleDateString("en-ZA", { day: "numeric", month: "short", year: "numeric" });

/* ================= DATA: edit here ================= */
/* Journey milestones (home page stepper and story page timeline) */
const JOURNEY = [
  { short: "The dream", when: "Before 2026", title: "A Pirates fan in Nigeria", img: "studio-duo",
    text: "Miracle Ebubechi Michael, known online as Anoda Mirakle, followed Orlando Pirates from Nigeria because of her father. She had tried once before to raise the money to see a Soweto Derby live, and fallen short.",
    src: [["Saturday Star", "https://sundayindependent.co.za/saturday-star/news/2026-10-31-orlando-pirates-fan-vows-to-walk-to-nigeria-if-her-team-loses-to-kaizer-chiefs/"], ["AfricaSoccer", "https://africasoccer.com/orlando-pirates-fans-raise-funds-to-bring-nigerian-supporter-to-soweto-derby/"]] },
  { short: "The appeal", when: "2 September 2026", title: "R34,000 of R40,600 raised", img: "podcast-cast",
    text: "In a fundraiser update on TikTok, she reported R34,000 raised towards a R40,600 target, with gifts from supporters of Orlando Pirates, Kaizer Chiefs and Mamelodi Sundowns.",
    src: [["Briefly News", "https://briefly.co.za/people/252221-south-africans-donate-nigerian-woman-watch-soweto-derby-live/"]] },
  { short: "The team", when: "September 2026", title: "Supporters organise", img: "team-salute",
    text: "Co-founders Princess Ndobe and Sphiwe built the campaign. Pirates branch supporter Phillip Jwarah lent it credibility, and Chiefs supporter China argued for unity: football unites people.",
    src: [["AfricaSoccer", "https://africasoccer.com/orlando-pirates-fans-raise-funds-to-bring-nigerian-supporter-to-soweto-derby/"]] },
  { short: "Travel", when: "October 2026", title: "Travel granted", img: "arrival",
    text: "Getting her here took more than money. The Department of International Relations and Cooperation (DIRCO) was key in ensuring her travel to South Africa was granted.", src: [] },
  { short: "Arrival", when: "26 October 2026", title: "Welcome to South Africa", img: "arrival",
    text: "Supporters met her at O.R. Tambo International Airport. More than R40,000 had been raised by fans to bring her from Nigeria to Johannesburg.",
    src: [["Briefly News", "https://briefly.co.za/sports/football/257257-nigerian-orlando-pirates-fans-soweto-derby-dream-true-south-africans-rally-help/"]] },
  { short: "Derby week", when: "26 – 30 October 2026", title: "A week in the spotlight", img: "sabc-sport",
    text: "Appearances on SABC Sport and SABC News, Vilakazi Street and Soweto, and a meeting with Pirates legend and fellow Nigerian Willy Okpara on 28 October.",
    src: [["Briefly News", "https://briefly.co.za/sports/football/257455-former-orlando-pirates-goalkeeper-willy-okpara-meets-nigerian-fan-sa-reacts/"], ["Saturday Star", "https://sundayindependent.co.za/saturday-star/news/2026-10-31-orlando-pirates-fan-vows-to-walk-to-nigeria-if-her-team-loses-to-kaizer-chiefs/"]] },
  { short: "Derby day", when: "31 October 2026", title: "On the pitch at FNB Stadium", img: "derby-flag",
    text: "Princess Ndobe secured Orlando Pirates FC approvals for the stadium logistics. On derby day, Anoda Mirakle walked onto the pitch with the Nigerian flag in front of the Pirates faithful.", src: [] },
];

/* Impact feed. To add a post, copy one line and fill in:
   type: "tiktok" | "x" | "facebook" | "youtube" | "press" | "moment"
   date: "YYYY-MM-DD", title, text, by, url (public link), img (photo for moments),
   id: the video id for tiktok/youtube (enables the player on this site). */
const FEED = [
  { type: "tiktok", date: "2026-09-02", title: "Fundraiser update: R34,000 raised", text: "Anoda Mirakle thanks supporters of Pirates, Chiefs and Sundowns as the fund nears its R40,600 target.", by: "@anodamirakle", url: "https://www.tiktok.com/@anodamirakle/video/7680566963755617558", id: "7680566963755617558" },
  { type: "press", date: "2026-09-05", title: "South Africans donate to help Nigerian woman watch Soweto Derby live", text: "Briefly News reports on the crowdfunding campaign and the fans behind it.", by: "Briefly News", url: "https://briefly.co.za/people/252221-south-africans-donate-nigerian-woman-watch-soweto-derby-live/" },
  { type: "press", date: "2026-09-21", title: "Orlando Pirates fans raise funds to bring Nigerian supporter to Soweto Derby", text: "AfricaSoccer on the supporters organising the trip, with Chiefs and Sundowns fans contributing.", by: "AfricaSoccer", url: "https://africasoccer.com/orlando-pirates-fans-raise-funds-to-bring-nigerian-supporter-to-soweto-derby/" },
  { type: "moment", date: "2026-10-26", title: "Arrival at O.R. Tambo", text: "Supporters welcome Anoda Mirakle to South Africa.", by: "Football Connection", img: "arrival" },
  { type: "press", date: "2026-10-27", title: "Nigerian Orlando Pirates fan's Soweto Derby dream comes true", text: "Briefly News: South Africans rally to help, with more than R40,000 raised.", by: "Briefly News", url: "https://briefly.co.za/sports/football/257257-nigerian-orlando-pirates-fans-soweto-derby-dream-true-south-africans-rally-help/" },
  { type: "x", date: "2026-10-28", title: "Meeting Pirates legend Willy Okpara", text: "Video of Anoda Mirakle greeting the former Pirates goalkeeper and fellow Nigerian in Johannesburg.", by: "@AnodaMirakle", url: "https://twitter.com/AnodaMirakle/status/2115545692588458017", id: "2115545692588458017" },
  { type: "press", date: "2026-10-28", title: "Former Pirates goalkeeper Willy Okpara meets Nigerian fan", text: "Briefly News on the meeting and how South African fans reacted.", by: "Briefly News", url: "https://briefly.co.za/sports/football/257455-former-orlando-pirates-goalkeeper-willy-okpara-meets-nigerian-fan-sa-reacts/" },
  { type: "moment", date: "2026-10-28", title: "On set at SABC Sport", text: "Derby-week appearance on national television.", by: "Football Connection", img: "sabc-sport" },
  { type: "moment", date: "2026-10-29", title: "Supporters together in Soweto", text: "The campaign team and supporters together during the visit.", by: "Football Connection", img: "team-salute" },
  { type: "moment", date: "2026-10-29", title: "Soweto", text: "Taking in the streets of Soweto during derby week.", by: "Football Connection", img: "soweto-sign" },
  { type: "press", date: "2026-10-31", title: "Orlando Pirates fan vows to walk to Nigeria if her team loses", text: "Saturday Star on her derby-eve promise and her interview with SABC.", by: "Saturday Star", url: "https://sundayindependent.co.za/saturday-star/news/2026-10-31-orlando-pirates-fan-vows-to-walk-to-nigeria-if-her-team-loses-to-kaizer-chiefs/" },
  { type: "moment", date: "2026-10-31", title: "Derby day: the flag on the pitch", text: "FNB Stadium, Soweto Derby. The moment the campaign was built for.", by: "Football Connection", img: "derby-flag" },
  { type: "press", date: "2026-11-01", noDate: true, title: "'She's one of us': Nigerian Buccaneer at Soweto Derby", text: "The EastAfrican on a fan who crossed borders for her club.", by: "The EastAfrican", url: "https://www.theeastafrican.co.ke/tea/magazine/-she-s-one-of-us-nigerian-buccaneer-at-soweto-derby-5650772" },
];
const LABEL = { all: "All", tiktok: "TikTok", x: "X", facebook: "Facebook", youtube: "YouTube", press: "Press", moment: "Moments" };

/* ================= NAV ================= */
(() => {
  const menu = $("#menu"), mb = $("#menuBtn"); if (!menu || !mb) return;
  mb.onclick = () => { const o = menu.classList.toggle("open"); mb.setAttribute("aria-expanded", o); };
  $$("a", menu).forEach(a => a.addEventListener("click", () => { menu.classList.remove("open"); mb.setAttribute("aria-expanded", false); }));
  /* "More": a drop-down on desktop; inside the phone menu its links are simply listed. */
  const more = $("#navMore");
  if (more) {
    const phone = matchMedia("(max-width: 1000px)"), sync = () => { more.open = phone.matches; };
    sync(); phone.addEventListener("change", sync);
    document.addEventListener("click", e => { if (!phone.matches && more.open && !more.contains(e.target)) more.open = false; });
    document.addEventListener("keydown", e => { if (e.key === "Escape" && !phone.matches) more.open = false; });
  }
  const top = $(".top-btn");
  if (top) { addEventListener("scroll", () => top.classList.toggle("show", scrollY > 900), { passive: true }); top.onclick = () => scrollTo({ top: 0, behavior: still ? "auto" : "smooth" }); }
})();

/* ================= REVEAL + COUNT-UP ================= */
function countUp(el) {
  const end = +el.dataset.count, pre = el.dataset.prefix || "", suf = el.dataset.suffix || "", t0 = performance.now();
  const step = t => { const k = Math.min(1, (t - t0) / 1500), v = Math.round(end * (1 - Math.pow(1 - k, 3)));
    el.textContent = pre + fmtN(v) + suf; if (k < 1) requestAnimationFrame(step); };
  requestAnimationFrame(step);
}
const seen = still ? null : new IntersectionObserver(es => es.forEach(e => {
  if (!e.isIntersecting) return; seen.unobserve(e.target);
  if (e.target.dataset.count) countUp(e.target); else e.target.classList.add("in");
}), { threshold: .15 });
function reveal(els) {
  if (still) return;
  els.forEach((el, i) => { if (el.getBoundingClientRect().top > innerHeight * .95) { el.classList.add("reveal"); el.style.animationDelay = (i % 3) * 80 + "ms"; seen.observe(el); } });
}
if (!still) {
  $$("[data-count]").forEach(el => seen.observe(el));
  reveal($$(".p4, .notcard, .aud > div, .payflow > div, .releases > div, .proved > div, .phases > div, .browser, .hub, .jflow, .pillar, .member, .road > div, .tier, .board, .pitch, .teaser, .value, .fact, .steps > div, .tier-detail > div, .episode, .offer > div, .timeline li, .specs, .faq details, .youcards a, .pediment, .col, .plinth, .xrow, .flow"));
}

/* ================= HERO: count on scoreboard ================= */
$$(".board b").forEach(b => { if (/^\d+$/.test(b.textContent.trim()) && !b.dataset.count) { b.dataset.count = b.textContent.trim(); seen && seen.observe(b); } });

/* ================= PITCH DIAGRAM ================= */
(() => {
  const note = $("#pitchNote"); if (!note) return;
  const PITCH = {
    afc: ["The centre circle", "Rivals sit on either side of the halfway line. The platform sits in the centre circle, connecting every supporter community. Tap a community to see its role."],
    pirates: ["Orlando Pirates community", "Where it began: a Pirates fan from Nigeria, backed by Pirates branch supporters and the Orlando Pirates Supporters Forum. A dedicated key account manager will look after this community."],
    chiefs: ["Kaizer Chiefs community", "Chiefs supporters gave to bring a Pirates fan to the derby. That is the whole idea: rivalry on the pitch, respect in the stands."],
    sundowns: ["Mamelodi Sundowns community", "Sundowns supporters contributed too, making it three rival communities behind one fan."],
    africa: ["Africa fan network", "The connection goes beyond South Africa. Nigeria comes first, then other countries, linking fans of South African football across the continent."],
  };
  $$(".pitch .club").forEach(g => {
    const act = () => { $$(".pitch .club").forEach(x => x.classList.remove("on")); g.classList.add("on"); const [h, p] = PITCH[g.dataset.k]; note.innerHTML = `<h3>${h}</h3><p>${p}</p>`; };
    g.addEventListener("click", act);
    g.addEventListener("keydown", e => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); act(); } });
  });
})();

/* ================= JOURNEY STEPPER (home) ================= */
(() => {
  const rail = $("#rail"), stage = $("#stage"); if (!rail || !stage) return;
  let cur = 0;
  JOURNEY.forEach((j, i) => { const b = document.createElement("button"); b.className = "stop"; b.setAttribute("role", "tab"); b.innerHTML = `<i>${i + 1}</i><span>${j.short}</span>`; b.onclick = () => { setPlay(false); show(i); }; rail.appendChild(b); });
  function show(i) {
    cur = (i + JOURNEY.length) % JOURNEY.length; const j = JOURNEY[cur];
    [...rail.children].forEach((b, k) => { b.classList.toggle("on", k === cur); b.setAttribute("aria-selected", k === cur); });
    const src = j.src.length ? `<p class="src">Source: ${j.src.map(([n, u]) => `<a href="${u}" target="_blank" rel="noopener">${n}</a>`).join(" · ")}</p>` : "";
    stage.innerHTML = `<div><p class="when">${j.when}</p><h3>${j.title}</h3><p>${j.text}</p>${src}
      <div class="stage-nav"><button class="btn ghost" data-go="-1">Back</button><button class="btn" data-go="1">${cur === JOURNEY.length - 1 ? "Start again" : "Next"}</button></div></div>
      <div class="photo"><img src="${IMG(j.img)}" alt="${j.title}"></div>`;
    $$("[data-go]", stage).forEach(b => b.onclick = () => { setPlay(false); show(cur + +b.dataset.go); });
    const r = rail.children[cur], rr = rail.getBoundingClientRect(), br = r.getBoundingClientRect();
    if (br.left < rr.left || br.right > rr.right) rail.scrollBy({ left: br.left - rr.left - rr.width / 2 + br.width / 2, behavior: "smooth" });
  }
  const apBtn = $("#apBtn"), apBar = $("#apBar"); let playing = !still, t0 = performance.now(); const DWELL = 6500;
  function setPlay(p) { playing = p; if (apBtn) { apBtn.textContent = p ? "Pause" : "Play"; apBtn.setAttribute("aria-pressed", p); } t0 = performance.now(); if (!p && apBar) apBar.style.width = "0%"; }
  if (apBtn) apBtn.onclick = () => setPlay(!playing);
  let vis = false; new IntersectionObserver(es => { vis = es[0].isIntersecting; if (vis) t0 = performance.now(); }).observe(stage);
  (function tick(t) { if (playing && vis) { const k = (t - t0) / DWELL; if (apBar) apBar.style.width = Math.min(100, k * 100) + "%"; if (k >= 1) { t0 = t; show(cur + 1); } } requestAnimationFrame(tick); })(performance.now());
  show(0); if (still) setPlay(false);
})();

/* ================= STORY TIMELINE ================= */
(() => {
  const tl = $("#timeline"); if (!tl) return;
  tl.innerHTML = JOURNEY.map((j, i) => `<li><span class="dot">${i + 1}</span><div class="card"><div><p class="when">${j.when}</p><h3>${j.title}</h3><p>${j.text}</p>${j.src.length ? `<p class="src">Source: ${j.src.map(([n, u]) => `<a href="${u}" target="_blank" rel="noopener">${n}</a>`).join(" · ")}</p>` : ""}</div><div class="thumb"><img src="${IMG(j.img)}" alt="${j.title}" loading="lazy"></div></div></li>`).join("");
  reveal($$("li", tl));
})();

/* ================= FEED ================= */
(() => {
  const feed = $("#feed"), filters = $("#filters"); if (!feed) return;
  const limit = +feed.dataset.limit || 0;
  let filt = "all";
  try { const s = sessionStorage.getItem("afc-filter"); if (s && LABEL[s]) filt = s; } catch (e) {}
  const PLAY = '<span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 2l14 8-14 8z"/></svg></span>';
  function buildFilters() {
    if (!filters) return;
    const counts = { all: FEED.length }; FEED.forEach(p => counts[p.type] = (counts[p.type] || 0) + 1);
    filters.innerHTML = "";
    Object.keys(LABEL).filter(k => counts[k]).forEach(k => {
      const b = document.createElement("button"); b.innerHTML = `${LABEL[k]}<b>${counts[k]}</b>`; b.setAttribute("aria-pressed", k === filt);
      b.onclick = () => { filt = k; try { sessionStorage.setItem("afc-filter", k); } catch (e) {} buildFilters(); render(); };
      filters.appendChild(b);
    });
  }
  function render() {
    let items = FEED.filter(p => filt === "all" || p.type === filt).sort((a, b) => b.date.localeCompare(a.date));
    if (limit) items = items.slice(0, limit);
    feed.innerHTML = "";
    items.forEach(p => {
      const playable = (p.type === "tiktok" || p.type === "youtube" || p.type === "x" || p.type === "facebook") && p.url;
      const el = document.createElement(p.type === "press" ? "a" : "button");
      el.className = "post";
      if (p.type === "press") { el.href = p.url; el.target = "_blank"; el.rel = "noopener"; }
      else { el.type = "button"; el.onclick = () => p.type === "moment" ? openPhoto(p) : openPlayer(p); }
      const go = p.type === "press" ? "Read the story" : p.type === "moment" ? "View photo" : "Watch now";
      const thumb = p.type === "moment" ? `<img src="${IMG(p.img)}" alt="" loading="lazy">`
        : `<div class="type ${p.type}"><small>${p.type === "press" ? "In the press" : LABEL[p.type] + " video"}</small><q>${p.by}</q></div>${playable ? `<div class="play">${PLAY}</div>` : ""}`;
      el.innerHTML = `<div class="thumb">${thumb}</div><div class="body"><div class="meta"><span class="badge ${p.type}">${LABEL[p.type]}</span><span>${p.noDate ? "2026" : fmtD(p.date)}</span></div><h3>${p.title}</h3><p>${p.text}</p><p class="by">${p.by}</p><span class="go">${go} →</span></div>`;
      feed.appendChild(el);
    });
    if (!still) $$(".post", feed).forEach((el, i) => { el.classList.add("reveal", "in"); el.style.animationDelay = i * 50 + "ms"; });
  }
  buildFilters(); render();

  /* photo lightbox */
  const lb = $("#lightbox");
  function openPhoto(p) { if (!lb) return; $("#lbImg").src = IMG(p.img); $("#lbImg").alt = p.title; $("#lbCap").textContent = `${p.title} · ${fmtD(p.date)}`; lb.hidden = false; $("#lbClose").focus(); }
  if (lb) { $("#lbClose").onclick = () => lb.hidden = true; lb.addEventListener("click", e => { if (e.target === lb) lb.hidden = true; }); }

  /* video player: loads the platform's own embed only when asked */
  const pl = $("#player");
  function openPlayer(p) {
    if (!pl) { window.open(p.url, "_blank", "noopener"); return; }
    $("#plTitle").textContent = p.title; $("#plLink").href = p.url; $("#plLink").textContent = `Open on ${LABEL[p.type]}`;
    const fr = $("#plFrame"); fr.innerHTML = "";
    if (p.type === "tiktok" && p.id) fr.innerHTML = `<iframe src="https://www.tiktok.com/embed/v2/${p.id}" title="${p.title}" allow="encrypted-media; fullscreen" allowfullscreen></iframe>`;
    else if (p.type === "youtube" && p.id) fr.innerHTML = `<iframe class="ifr-yt" src="https://www.youtube-nocookie.com/embed/${p.id}" title="${p.title}" allow="encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>`;
    else if (p.type === "facebook") fr.innerHTML = `<iframe class="ifr-fb" src="https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(p.url)}&show_text=false" title="${p.title}" allow="encrypted-media; fullscreen" allowfullscreen></iframe>`;
    else { window.open(p.url, "_blank", "noopener"); return; }
    pl.hidden = false; $("#plClose").focus();
  }
  if (pl) {
    const close = () => { pl.hidden = true; $("#plFrame").innerHTML = ""; };
    $("#plClose").onclick = close; pl.addEventListener("click", e => { if (e.target === pl) close(); });
    addEventListener("keydown", e => { if (e.key === "Escape") close(); });
  }
  addEventListener("keydown", e => { if (e.key === "Escape" && lb) lb.hidden = true; });
})();

/* ================= MEMBERSHIP TIERS ================= */
(() => {
  const info = $("#tierInfo"); if (!$(".tier")) return;
  const TIERS = {
    black: "<b>Black</b> · for top-tier supporters and partners. Benefits and price to be announced at launch.",
    blue: "<b>Blue</b> · the core membership for committed supporters. Benefits and price to be announced at launch.",
    yellow: "<b>Yellow</b> · the entry membership, open to every fan. Benefits and price to be announced at launch.",
  };
  $$(".tier").forEach(t => {
    t.addEventListener("click", () => { $$(".tier").forEach(x => x.setAttribute("aria-expanded", x === t)); if (info) info.innerHTML = TIERS[t.dataset.t]; const sel = $("#tierSel"); if (sel) sel.value = t.dataset.t; });
    t.addEventListener("pointermove", e => { if (still) return; const r = t.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5; t.style.transform = `perspective(700px) rotateY(${x * 10}deg) rotateX(${-y * 10}deg) translateY(-4px)`; });
    t.addEventListener("pointerleave", () => t.style.transform = "");
  });
})();

/* Forms marked data-ajax are handled in app.js. */

/* copy buttons */
$$("[data-copy]").forEach(b => b.addEventListener("click", async () => {
  const el = $(b.dataset.copy), t = el.textContent.trim();
  try { await navigator.clipboard.writeText(t); b.textContent = "Copied"; }
  catch (e) { const r = document.createRange(); r.selectNodeContents(el); const s = getSelection(); s.removeAllRanges(); s.addRange(r); b.textContent = "Selected"; }
  setTimeout(() => b.textContent = "Copy", 2000);
}));

/* year in footer */
$$("[data-year]").forEach(el => el.textContent = new Date().getFullYear());

/* ================= EPICENTRE ================= */
/* epicentre: Orlando Towers, Soweto, rippling out to the world */
(function () {
  const cv = document.getElementById("map"); if (!cv) return; const ctx = cv.getContext("2d");
  const RINGS = [[.2, "Soweto"], [.45, "South Africa"], [.7, "Africa"], [.96, "The world"]];
  let seed = 7; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
  const DOTS = []; for (let r = .07; r <= 1.02; r += .035) { const n = Math.round(14 + r * 70); for (let i = 0; i < n; i++) DOTS.push([r, (i + rnd() * .6) / n * 6.283, rnd() * 6.28]); }
  const NODES = []; for (let i = 0; i < 26; i++) NODES.push({ r: .25 + rnd() * .75, a: rnd() * 6.283 });
  const lit = new Map();
  let W, H, cx, cy, R, K = .3;
  let S = 1;
  function size() { const dpr = Math.min(2, devicePixelRatio || 1); W = cv.getBoundingClientRect().width;
    const narrow = W < 640; R = narrow ? W * .64 : Math.min(W * .48, 640); K = narrow ? .42 : .3; S = Math.max(.62, Math.min(1.2, R / 520));
    cy = Math.round(120 * S + 70); H = Math.round(cy + R * K * 1.02 + 30); cv.style.height = H + "px"; cx = W / 2;
    cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
  const G = (r, a) => [cx + Math.cos(a) * r * R, cy + Math.sin(a) * r * R * K];
  const PERIOD = 4800, WAVES = 3;
  const waveAt = (r, t) => { let v = 0; for (let w = 0; w < WAVES; w++) { const ph = ((t / PERIOD) + w / WAVES) % 1, k = (r - ph * 1.05) / .045; v += Math.exp(-k * k / 2) * Math.pow(1 - ph, .6); } return Math.min(1, v); };
  function tower(x, base, w, h, tilt) {
    const top = base - h, waistY = base - h * .74, half = y => { const u = (y - waistY) / (y > waistY ? h * .74 : h * .26); return y > waistY ? w * (.3 + .2 * u * u) : w * (.3 + .045 * u * u); };
    ctx.beginPath(); const N = 24;
    for (let i = 0; i <= N; i++) { const y = base - h * i / N; ctx[i ? "lineTo" : "moveTo"](x - half(y), y); }
    for (let i = N; i >= 0; i--) { const y = base - h * i / N; ctx.lineTo(x + half(y), y); }
    ctx.closePath();
    const tw = half(top) * 2;
    const g = ctx.createLinearGradient(x - w / 2, 0, x + w / 2, 0);
    g.addColorStop(0, "#2B2828"); g.addColorStop(.45 + tilt, "#4A4545"); g.addColorStop(1, "#1A1818");
    ctx.fillStyle = g; ctx.fill();
    ctx.save(); ctx.clip();
    ctx.fillStyle = "#D40D12"; ctx.fillRect(x - w, top + h * .14, w * 2, h * .16);
    ctx.fillStyle = "#F2B705"; ctx.fillRect(x - w, top + h * .30, w * 2, h * .05);
    ctx.fillStyle = "rgba(244,242,241,.9)"; ctx.fillRect(x - w, top + h * .35, w * 2, h * .1);
    ctx.fillStyle = "#2E66C9"; ctx.fillRect(x - w, top + h * .45, w * 2, h * .05);
    ctx.restore();
    ctx.strokeStyle = "rgba(244,242,241,.55)"; ctx.lineWidth = 1.2; ctx.stroke();
    ctx.beginPath(); ctx.ellipse(x, top, tw / 2, tw * .1, 0, 0, 6.283); ctx.fillStyle = "#0B0B0C"; ctx.fill(); ctx.stroke();
    return top;
  }
  function frame(t) {
    ctx.clearRect(0, 0, W, H);
    const [ox, oy] = [cx, cy];
    // ground glow
    const gl = ctx.createRadialGradient(ox, oy, 0, ox, oy, R * .55); gl.addColorStop(0, "rgba(212,13,18,.28)"); gl.addColorStop(1, "rgba(212,13,18,0)");
    ctx.save(); ctx.translate(ox, oy); ctx.scale(1, K); ctx.translate(-ox, -oy); ctx.fillStyle = gl; ctx.beginPath(); ctx.arc(ox, oy, R * .55, 0, 6.283); ctx.fill(); ctx.restore();
    // labelled rings
    RINGS.forEach(([r, name]) => {
      const v = still ? 0 : waveAt(r, t);
      ctx.beginPath(); ctx.ellipse(ox, oy, r * R, r * R * K, 0, 0, 6.283); ctx.setLineDash([2, 6]);
      ctx.strokeStyle = `rgba(244,242,241,${.16 + .5 * v})`; ctx.lineWidth = 1; ctx.stroke(); ctx.setLineDash([]);
      const [lx, ly] = G(r, Math.PI / 2), txt = name.toUpperCase();
      ctx.font = "600 10.5px Oswald, Arial Narrow, sans-serif"; ctx.textAlign = "center";
      const pw = ctx.measureText(txt).width + 12; ctx.fillStyle = "rgba(20,18,18,.85)"; ctx.fillRect(lx - pw / 2, ly - 7, pw, 15);
      ctx.fillStyle = `rgba(${Math.round(185 + 70 * v)},${Math.round(180 - 100 * v)},${Math.round(178 - 100 * v)},1)`;
      ctx.fillText(txt, lx, ly + 4);
    });
    // wave fronts
    if (!still) for (let w = 0; w < WAVES; w++) { const ph = ((t / PERIOD) + w / WAVES) % 1, r = ph * 1.05;
      ctx.beginPath(); ctx.ellipse(ox, oy, r * R, r * R * K, 0, 0, 6.283); ctx.strokeStyle = `rgba(255,74,79,${.85 * Math.pow(1 - ph, 1.4)})`; ctx.lineWidth = 2.2; ctx.stroke(); }
    // the crowd: dots on the ground ride the wave
    for (const [r, a, ph] of DOTS) {
      const [x, y] = G(r, a), v = still ? 0 : waveAt(r, t), depth = .55 + .45 * (Math.sin(a) + 1) / 2;
      ctx.beginPath(); ctx.arc(x, y - v * 6 * depth, (1 + 1.6 * v) * depth * Math.max(.8, S), 0, 6.283);
      ctx.fillStyle = v > .05 ? `rgba(255,${Math.round(120 - 70 * v)},${Math.round(110 - 70 * v)},${.3 + .7 * v})` : `rgba(244,242,241,${(.12 + .05 * Math.sin(t / 800 + ph)) * depth + .05})`;
      ctx.fill();
    }
    // connection points: light beams rise when a wave arrives
    const towerTop = { x: ox - 24 * S, y: oy - 110 * S };
    NODES.forEach(n => {
      const [x, y] = G(n.r, n.a), v = still ? (n.main ? 1 : 0) : waveAt(n.r, t);
      if (v > .6 && (!lit.has(n) || t - lit.get(n) > PERIOD / WAVES)) lit.set(n, t);
      const age = lit.has(n) ? (t - lit.get(n)) / 1500 : 9, on = n.main || age < 1.2;
      if (on) {
        const a = n.main ? 1 : Math.max(0, 1 - age / 1.2), bh = (n.main ? 46 : 30) * S;
        const bg = ctx.createLinearGradient(0, y, 0, y - bh); bg.addColorStop(0, `rgba(255,74,79,${.9 * a})`); bg.addColorStop(1, "rgba(255,74,79,0)");
        ctx.fillStyle = bg; ctx.fillRect(x - 1.5, y - bh, 3, bh);
        if (!n.main && age < 1) { ctx.beginPath(); ctx.ellipse(x, y, 3 + age * 14, (3 + age * 14) * K, 0, 0, 6.283); ctx.strokeStyle = `rgba(255,74,79,${1 - age})`; ctx.lineWidth = 1.4; ctx.stroke(); }
      }
      ctx.beginPath(); ctx.arc(x, y, n.main ? 4.5 : 2.6, 0, 6.283); ctx.fillStyle = on ? "#FF4A4F" : "rgba(140,133,132,.9)"; ctx.fill();
    });
    // the landmark: Orlando Towers
    const s = S, tw = 46 * s, th = 120 * s, beat = (t / 1400) % 1;
    if (!still) { ctx.beginPath(); ctx.ellipse(ox, oy, 30 * s + beat * 60 * s, (30 * s + beat * 60 * s) * K, 0, 0, 6.283); ctx.strokeStyle = `rgba(255,255,255,${.7 * (1 - beat)})`; ctx.lineWidth = 2; ctx.stroke(); }
    ctx.beginPath(); ctx.ellipse(ox, oy, 46 * s, 46 * s * K, 0, 0, 6.283); ctx.fillStyle = "rgba(11,11,12,.85)"; ctx.fill();
    const t1 = tower(ox - 24 * s, oy + 4 * s, tw, th, -.1), t2 = tower(ox + 26 * s, oy - 2 * s, tw * .96, th * 1.02, .1);
    ctx.strokeStyle = "rgba(244,242,241,.8)"; ctx.lineWidth = 1.6 * s;
    ctx.beginPath(); ctx.moveTo(ox - 24 * s + tw * .3, t1 + th * .08); ctx.lineTo(ox + 26 * s - tw * .3, t2 + th * .08); ctx.stroke();
    const blink = Math.sin(t / 300) > 0 ? 1 : .25;
    [[ox - 24 * s, t1], [ox + 26 * s, t2]].forEach(([x, y]) => { ctx.beginPath(); ctx.arc(x, y - 3, 2.6 * s, 0, 6.283); ctx.fillStyle = `rgba(255,74,79,${still ? 1 : blink})`; ctx.fill(); });
    const ly = Math.min(t1, t2) - 34;
    ctx.font = `700 ${Math.round(16 * s + 3)}px Oswald, Arial Narrow, sans-serif`; ctx.textAlign = "center"; ctx.fillStyle = "#FFFFFF";
    ctx.fillText("SOWETO", ox, ly); ctx.font = `500 ${Math.round(8 * s + 3)}px Poppins, Arial, sans-serif`; ctx.fillStyle = "#B9B4B2";
    ctx.fillText("Orlando Towers · the epicentre", ox, ly + 15);
  }
  size(); frame(performance.now());
  addEventListener("resize", () => { size(); frame(performance.now()); });
  if (!still) { let vis = true; new IntersectionObserver(es => vis = es[0].isIntersecting).observe(cv); const loop = t => { if (vis) frame(t); requestAnimationFrame(loop); }; requestAnimationFrame(loop); }
})();


/* ================= HUB: fragmentation -> connected ================= */
(() => {
  const was = $("#hubWas"), now = $("#hubNow"); if (!was) return;
  const HUB = {
    core: ["Football Connection", "Today, supporter football runs on goodwill, group chats and spreadsheets.", "One trusted layer that connects identity, community, commerce and partners. Tap a group to see what changes."],
    supporters: ["Supporters", "Scattered groups and informal records. Your membership lives in a WhatsApp group.", "One verified identity, a digital membership card, benefits and trusted local businesses in one place."],
    branches: ["Branches", "Different tools and limited visibility. Committees chase paper lists and payments.", "A branch console: member directory, notices, activities, communications and reporting."],
    businesses: ["Businesses", "Supporter-owned businesses struggle to reach trusted local buyers.", "Listings, enquiries and requests for quotes from fellow supporters, in a verified marketplace."],
    legends: ["Legends", "Former players have no unified channel for bookings, visibility or support.", "Verified profiles, appearance bookings, events and transparently governed support campaigns."],
    partners: ["Partners", "Sponsors and institutions get little measurable engagement.", "Sponsored benefits and programmes with aggregated, consent-based impact reporting."],
  };
  const set = k => { const [t, a, b] = HUB[k]; was.innerHTML = `<small>Today</small><h3>${t}</h3><p>${a}</p>`; now.innerHTML = `<small>With Football Connection</small><p>${b}</p>`;
    $$(".hub .node").forEach(n => n.classList.toggle("on", n.dataset.k === k)); };
  $$(".hub .node").forEach(n => { n.addEventListener("click", () => { auto = false; set(n.dataset.k); }); n.addEventListener("keydown", e => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); auto = false; set(n.dataset.k); } }); });
  set("core");
  let auto = !still, i = 0; const order = ["supporters", "branches", "businesses", "legends", "partners"];
  let vis = false; new IntersectionObserver(es => vis = es[0].isIntersecting).observe($(".hub"));
  setInterval(() => { if (auto && vis) set(order[i++ % order.length]); }, 4200);
})();

/* ================= JOURNEYS ================= */
(() => {
  const tabs = $("#jtabs"), flow = $("#jflow"); if (!tabs) return;
  const J = [
    ["Join", ["Discover the network", "Register", "Select your branch", "Verify", "Digital membership"], "Membership that travels with you: one verified identity, linked to your branch, with your card always on your phone."],
    ["Buy / sell", ["Find a supporter business", "Browse listings", "Request a quote", "Agree directly", "Deliver"], "Supporters buy from supporters. Request a quote on the platform, then agree the details with the business directly. We never handle payments."],
    ["Book a legend", ["View the profile", "Send an enquiry", "We contact the legend", "Agree terms", "Appearance"], "Branches, businesses and partners can ask about appearances. Football Connection manages each legend's profile and passes on every enquiry with care."],
    ["Honour a supporter", ["Nominate", "Committee review", "Family consent", "Tribute published", "Candles and messages"], "The memorial remembers supporters, legends and friends of the game. Every tribute is reviewed with care, and families keep control."],
  ];
  let cur = 0, timer = null;
  J.forEach(([name], k) => { const b = document.createElement("button"); b.role = "tab"; b.textContent = name; b.onclick = () => { stop(); show(k); }; tabs.appendChild(b); });
  function show(k) {
    cur = k; const [, steps, text] = J[k];
    $$("button", tabs).forEach((b, j) => b.setAttribute("aria-selected", j === k));
    flow.innerHTML = `<div class="chain">${steps.map((s, j) => `${j ? '<span class="arrow" aria-hidden="true">→</span>' : ""}<span class="step"><i>${j + 1}</i>${s}</span>`).join("")}</div><p>${text}</p>`;
    const parts = $$(".step, .arrow", flow);
    if (still) { parts.forEach(p => p.classList.add("lit")); return; }
    parts.forEach((p, j) => setTimeout(() => p.classList.add("lit"), 250 + j * 260));
  }
  function stop() { clearInterval(timer); timer = null; }
  let vis = false; new IntersectionObserver(es => vis = es[0].isIntersecting).observe(flow);
  show(0);
  if (!still) timer = setInterval(() => { if (vis) show((cur + 1) % J.length); }, 6000);
})();

/* ================= ROLE PICKER (join page) ================= */
(() => {
  const roles = $("#roles"), sel = $("#j-role"); if (!roles || !sel) return;
  const pick = v => { $$("button", roles).forEach(b => b.setAttribute("aria-pressed", b.dataset.v === v)); sel.value = v; };
  $$("button", roles).forEach(b => b.onclick = () => { pick(b.dataset.v); $("#j-name").focus(); });
  sel.addEventListener("change", () => pick(sel.value));
  const q = new URLSearchParams(location.search).get("role"); pick(q && [...sel.options].some(o => o.value === q) ? q : sel.value);
})();
