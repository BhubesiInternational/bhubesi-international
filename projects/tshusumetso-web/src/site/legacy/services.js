/* eslint-disable */
// Original tshusumetso.com script (services.js), kept as written and run inside a tracked scope (see ./scope.js) so
// React can stop it on unmount. Changes: wrapped as mount(__S); listeners go through __S.on; observers, timers and
// animation frames are the scope's; data comes from /api/feeds/*.json instead of the old PHP endpoints.
export default function mount(__S) {
  const { requestAnimationFrame, cancelAnimationFrame, setTimeout, clearTimeout, setInterval, clearInterval } = __S;

  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const y=document.getElementById('yr');if(y)y.textContent=new Date().getFullYear();
  /* ---------- service glyphs ---------- */
  const rng=s=>()=>{s|=0;s=s+0x6D2B79F5|0;let t=Math.imul(s^s>>>15,1|s);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296};
  const ease=x=>x<0?0:x>1?1:x*x*(3-2*x);
  const MINT='91,224,198',MUTE='157,178,196';
  const painters={
    derisk(g,t){
      const{ctx:c,w,h}=g,cols=11,rows=4,dx=(w-32)/(cols-1),dy=(h-32)/(rows-1),A=.5+.5*Math.cos(t*.9);
      for(let j=0;j<rows;j++)for(let i=0;i<cols;i++){
        const s=g.seed[j*cols+i],jx=A*9*Math.sin(t*2.3+s*6),jy=A*9*Math.cos(t*2.9+s*9);
        c.fillStyle=A>.3?`rgba(${MUTE},.7)`:`rgba(${MINT},${1-A})`;
        c.beginPath();c.arc(16+i*dx+jx,16+j*dy+jy,2.6,0,6.283);c.fill();
      }
    },
    stack(g,t){
      const{ctx:c,w,h}=g,cyc=(t%7)/7,fade=1-ease((cyc-.86)/.14),cols=['#127369','#1F8C80','#3FB7A6','#5BE0C6'],bh=14,gap=6,total=4*bh+3*gap,y0=(h+total)/2-bh;
      for(let i=0;i<4;i++){
        const p=ease((cyc-i*.13)/.28),bw=(w-40)*[1,.82,.62,.4][i]*p;
        c.globalAlpha=fade;c.fillStyle=cols[i];c.beginPath();if(c.roundRect)c.roundRect(20,y0-i*(bh+gap),Math.max(0,bw),bh,4);else c.rect(20,y0-i*(bh+gap),Math.max(0,bw),bh);c.fill();
      }
      c.globalAlpha=1;
    },
    arcs(g,t){
      const{ctx:c,w,h}=g,ox=w*.14,oy=h*.84;
      c.lineWidth=3.4;c.lineCap='round';
      for(let i=0;i<6;i++){
        const r=14+i*17,a=.2+.8*Math.max(0,Math.sin(t*2.2-i*.8));
        c.strokeStyle=`rgba(${MINT},${a})`;c.beginPath();c.arc(ox,oy,r,-1.45,-.1);c.stroke();
      }
      c.fillStyle=`rgb(${MINT})`;c.beginPath();c.arc(ox,oy,4.5,0,6.283);c.fill();
    },
    net(g,t){
      const{ctx:c}=g,N=g.pts.length,n=Math.min(N,1+Math.floor(((t%9)/9)*(N+2)));
      c.lineWidth=1.2;
      for(let i=1;i<n;i++){const p=g.pts[i],q=g.pts[p.par];c.strokeStyle=`rgba(${MINT},.5)`;c.beginPath();c.moveTo(q.x,q.y);c.lineTo(p.x,p.y);c.stroke()}
      for(let i=0;i<n;i++){
        const p=g.pts[i],fresh=i===n-1;c.fillStyle=`rgb(${MINT})`;c.beginPath();c.arc(p.x,p.y,fresh?4.2:3,0,6.283);c.fill();
        if(fresh){c.strokeStyle=`rgba(${MINT},.5)`;c.beginPath();c.arc(p.x,p.y,7+3*Math.sin(t*6),0,6.283);c.stroke()}
      }
    }
  };
  const glyphs=[];
  document.querySelectorAll('canvas[data-glyph]').forEach((cvs,idx)=>{
    const g={cvs,ctx:cvs.getContext('2d'),kind:cvs.dataset.glyph,vis:false,w:0,h:0,seed:[],pts:[]};
    const r=rng(41+idx*7);for(let i=0;i<60;i++)g.seed.push(r());
    const size=()=>{
      const b=cvs.getBoundingClientRect(),d=Math.min(2,devicePixelRatio||1);g.w=b.width;g.h=b.height;cvs.width=Math.round(b.width*d);cvs.height=Math.round(b.height*d);
      g.ctx.setTransform(d,0,0,d,0,0);
      if(g.kind==='net'){const q=rng(77);g.pts=[];for(let i=0;i<12;i++){g.pts.push({x:20+q()*(g.w-40),y:14+q()*(g.h-28),par:0})}
        g.pts.forEach((p,i)=>{if(!i)return;let best=0,bd=1e9;for(let j=0;j<i;j++){const dd=Math.hypot(p.x-g.pts[j].x,p.y-g.pts[j].y);if(dd<bd){bd=dd;best=j}}p.par=best})}
      paint(g,reduce||!g.live?REST[g.kind]:T0());
    };
    glyphs.push(g);new __S.ResizeObserver(size).observe(cvs);
    new __S.IntersectionObserver(es=>{g.vis=es[0].isIntersecting;if(g.vis)g.live=true;gloop()},{threshold:0}).observe(cvs);
  });
  const t00=performance.now(),T0=()=>(performance.now()-t00)/1000;
  const REST={derisk:2.4,stack:5,arcs:2,net:7.4};
  function paint(g,t){g.ctx.clearRect(0,0,g.w,g.h);painters[g.kind](g,t)}
  let graf=0;
  function gloop(){
    if(reduce||graf||!glyphs.some(g=>g.vis))return;
    const tick=()=>{graf=0;if(document.hidden||!glyphs.some(g=>g.vis))return;const t=T0();glyphs.forEach(g=>g.vis&&paint(g,t));graf=requestAnimationFrame(tick)};
    graf=requestAnimationFrame(tick);
  }
  __S.on(document, 'visibilitychange',()=>{if(!document.hidden)gloop()});


  /* ---------- scroll reveal ---------- */
  const els=document.querySelectorAll('.mk-reveal');
  if(reduce||!('IntersectionObserver' in window)){els.forEach(e=>e.classList.add('in'))}
  else{const io=new __S.IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.12});els.forEach(e=>io.observe(e));
    const sweep=()=>els.forEach(e=>{if(!e.classList.contains('in')&&e.getBoundingClientRect().top<innerHeight){e.classList.add('in');io.unobserve(e)}});__S.on(window, 'scroll',sweep,{passive:true});__S.on(window, 'load',sweep)}
}
