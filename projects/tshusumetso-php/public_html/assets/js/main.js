(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- geography ---------- */
  const AFR=[[-5.9,35.8],[-2,35.2],[3,36.8],[10.2,37.3],[11,33.5],[15,32.3],[19,30.3],[20.1,32.2],[23,32.6],[25,31.6],[29,30.9],[32.3,31.3],[32.6,30],[35.5,24],[37.3,19],[38.5,18],[39.5,15.5],[43.1,12.7],[43.3,11.5],[51.2,11.8],[49,6],[47.5,3],[43.5,-0.8],[41.5,-2],[39.5,-5],[39,-8],[40.5,-11],[40.5,-15],[36,-19],[35,-22],[35.5,-24],[33,-25.8],[32.8,-28.5],[30,-31],[27,-33.5],[22,-34],[19,-34.8],[18.4,-34],[18,-31],[15.2,-27],[14.5,-22],[12,-18],[11.8,-15],[13.5,-12],[12.3,-6],[9.4,-1],[9.5,3.5],[8.5,4.6],[6,4.3],[4.5,6.3],[1.5,6.2],[-2,4.8],[-4,5.2],[-7.5,4.4],[-11,6.8],[-13.2,8.5],[-15,11],[-16.8,12.5],[-17.5,14.7],[-16.5,19],[-17,21],[-15.9,23.7],[-13,27.7],[-9.8,29.5],[-9.7,31],[-8.5,33.5],[-6.8,34]];
  const MAD=[[49.3,-12],[50.4,-15.5],[47.5,-24.8],[45,-25.5],[43.3,-22],[44.4,-16.2],[47,-15]];
  const LON0=-19,LON1=53,LAT0=-36,LAT1=38,SX=LON1-LON0,SY=LAT1-LAT0;
  const inside=(poly,x,y)=>{let c=false;for(let i=0,j=poly.length-1;i<poly.length;j=i++){const a=poly[i],b=poly[j];if((a[1]>y)!==(b[1]>y)&&x<(b[0]-a[0])*(y-a[1])/(b[1]-a[1])+a[0])c=!c}return c};
  const dots=[];
  for(let row=0,lat=LAT1-1;lat>LAT0;lat-=1.4,row++){
    for(let lon=LON0+(row%2?.75:0);lon<LON1;lon+=1.5){
      if(inside(AFR,lon,lat)||inside(MAD,lon,lat))dots.push({lon,lat,x:0,y:0,ox:0,oy:0,heat:0,lit:0,ph:Math.random()*6.28});
    }
  }
  const HUB={name:'Johannesburg',lon:28.05,lat:-26.2,glow:0};
  const CITIES=[
    {name:'Casablanca',lon:-7.6,lat:33.6},{name:'Dakar',lon:-17.4,lat:14.7},{name:'Accra',lon:-0.2,lat:5.6},
    {name:'Lagos',lon:3.4,lat:6.5},{name:'Cairo',lon:31.2,lat:30},{name:'Addis Ababa',lon:38.7,lat:9},
    {name:'Nairobi',lon:36.8,lat:-1.3},{name:'Dar es Salaam',lon:39.3,lat:-6.8},{name:'Kinshasa',lon:15.3,lat:-4.3},
    {name:'Luanda',lon:13.2,lat:-8.8},{name:'Lusaka',lon:28.3,lat:-15.4}
  ].map(c=>({...c,glow:0}));

  /* ---------- main canvas ---------- */
  const stage=document.getElementById('stage'),cv=document.getElementById('map'),ctx=cv.getContext('2d');
  let W=0,H=0,dpr=1,S=1,spacing=10,dotR=2,mapW=600,T=0,nextSpawn=.3,lastPicks=[];
  const ripples=[],pulses=[],ptr={x:0,y:0,on:false};
  const proj=(lon,lat)=>[ox+(lon-LON0)*S,oy+(LAT1-lat)*S];
  let ox=0,oy=0;

  function layout(){
    const r=stage.getBoundingClientRect();W=Math.max(1,r.width);H=Math.max(1,r.height);
    dpr=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(W*dpr);cv.height=Math.round(H*dpr);
    const desktop=W>=860;
    if(desktop){const left=W*.46,aw=W-left-40;S=Math.min(aw/SX,H*.94/SY);ox=left+(aw-SX*S)/2;oy=(H-SY*S)/2}
    else{const rh=H-36;S=Math.min(W*.96/SX,rh*.96/SY);ox=(W-SX*S)/2;oy=(rh-SY*S)/2}
    spacing=1.5*S;dotR=Math.max(1,spacing*.2);mapW=SX*S;
    dots.forEach(d=>{[d.x,d.y]=proj(d.lon,d.lat);d.ox=d.oy=d.heat=d.lit=0});
    [HUB,...CITIES].forEach(n=>{[n.x,n.y]=proj(n.lon,n.lat);n.glow=0});
    CITIES.forEach(c=>{
      const dx=c.x-HUB.x,dy=c.y-HUB.y,len=Math.hypot(dx,dy)||1;let nx=-dy/len,ny=dx/len;if(ny>0){nx=-nx;ny=-ny}
      c.cx=(HUB.x+c.x)/2+nx*len*.26;c.cy=(HUB.y+c.y)/2+ny*len*.26;
    });
    ripples.length=0;pulses.length=0;T=0;nextSpawn=.2;
  }
  const bez=(a,c,b,t)=>{const u=1-t;return[u*u*a[0]+2*u*t*c[0]+t*t*b[0],u*u*a[1]+2*u*t*c[1]+t*t*b[1]]};

  function spawn(from,to,child){
    let ctrl;
    if(!child){ctrl=[to.cx,to.cy]}
    else{
      const dx=to.x-from.x,dy=to.y-from.y,len=Math.hypot(dx,dy)||1;let nx=-dy/len,ny=dx/len;if(ny>0){nx=-nx;ny=-ny}
      ctrl=[(from.x+to.x)/2+nx*len*.2,(from.y+to.y)/2+ny*len*.2];
    }
    pulses.push({from,to,ctrl,t:0,dur:child?1.3:1.7,child});
    if(!child)from.glow=1;
  }
  function pick(){
    let c,tries=0;do{c=CITIES[Math.floor(Math.random()*CITIES.length)];tries++}while(lastPicks.includes(c)&&tries<12);
    lastPicks.push(c);if(lastPicks.length>4)lastPicks.shift();return c;
  }
  function arrive(p){
    const n=p.to;n.glow=1;ripples.push({x:n.x,y:n.y,t0:T,big:!p.child});
    if(!p.child&&Math.random()<.7){
      const near=CITIES.filter(c=>c!==n).sort((a,b)=>Math.hypot(a.x-n.x,a.y-n.y)-Math.hypot(b.x-n.x,b.y-n.y)).slice(0,3);
      spawn(n,near[Math.floor(Math.random()*near.length)],true);
    }
  }

  function step(dt){
    T+=dt;
    nextSpawn-=dt;if(nextSpawn<=0){spawn(HUB,pick(),false);nextSpawn=.8+Math.random()*.7}
    for(let i=pulses.length-1;i>=0;i--){const p=pulses[i];p.t+=dt/p.dur;if(p.t>=1){arrive(p);pulses.splice(i,1)}}
    [HUB,...CITIES].forEach(n=>{n.glow=Math.max(0,n.glow-dt*.7)});
    const band=mapW*.045,speed=mapW*.3;
    for(let i=ripples.length-1;i>=0;i--){const r=ripples[i],life=r.big?2.8:1.9;if(T-r.t0>life)ripples.splice(i,1)}
    for(const d of dots){
      d.lit=0;d.heat=Math.max(0,d.heat-dt*.04);
      for(const r of ripples){
        const life=r.big?2.8:1.9,age=T-r.t0,R=age*speed*(r.big?1:.7),amp=1-age/life,rmax=mapW*(r.big?.3:.17);
        const dx=d.x-r.x,dy=d.y-r.y,dist=Math.hypot(dx,dy);
        if(dist<rmax+band){
          const w=Math.exp(-(((dist-R)/band)**2))*amp;if(w>d.lit)d.lit=w;
          if(dist<R)d.heat=Math.min(1,d.heat+dt*.5*Math.max(0,1-dist/rmax)*amp);
        }
      }
      if(ptr.on){
        const dx=d.x-ptr.x,dy=d.y-ptr.y,dist=Math.hypot(dx,dy),R=spacing*4.5;
        if(dist<R){const f=1-dist/R;if(f*.9>d.lit)d.lit=f*.9;const k=spacing*.45*f/(dist||1);d.ox+=(dx*k-d.ox)*.2;d.oy+=(dy*k-d.oy)*.2}
        else{d.ox*=.9;d.oy*=.9}
      }else{d.ox*=.9;d.oy*=.9}
    }
  }

  function draw(){
    ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,W,H);
    /* routes */
    ctx.lineWidth=1;
    for(const c of CITIES){
      ctx.strokeStyle=`rgba(91,224,198,${.07+c.glow*.35})`;
      ctx.beginPath();ctx.moveTo(HUB.x,HUB.y);ctx.quadraticCurveTo(c.cx,c.cy,c.x,c.y);ctx.stroke();
    }
    /* dots: dim in one path, lit individually */
    ctx.fillStyle='#244A73';ctx.beginPath();
    const lit=[];
    for(const d of dots){
      const b=Math.max(d.lit,d.heat*.75);
      if(b<.1){const x=d.x+d.ox,y=d.y+d.oy;ctx.moveTo(x+dotR,y);ctx.arc(x,y,dotR,0,6.283)}else lit.push([d,b]);
    }
    ctx.fill();
    for(const [d,b] of lit){
      const x=d.x+d.ox,y=d.y+d.oy;
      if(b>.3){ctx.fillStyle=`rgba(91,224,198,${.12*b})`;ctx.beginPath();ctx.arc(x,y,dotR*3.4,0,6.283);ctx.fill()}
      ctx.fillStyle=`rgba(91,224,198,${.3+.7*b})`;ctx.beginPath();ctx.arc(x,y,dotR*(1+b*.7),0,6.283);ctx.fill();
    }
    /* pulses */
    for(const p of pulses){
      const a=[p.from.x,p.from.y],b=[p.to.x,p.to.y];
      for(let k=14;k>=0;k--){
        const tt=Math.max(0,p.t-k*.014),pos=bez(a,p.ctrl,b,tt),f=1-k/15;
        ctx.fillStyle=k===0?'#fff':`rgba(91,224,198,${f*.8})`;
        ctx.beginPath();ctx.arc(pos[0],pos[1],Math.max(.8,(k===0?2.8:2.4-k*.1)*Math.max(.8,S/7)),0,6.283);ctx.fill();
      }
    }
    /* nodes and labels */
    ctx.font='500 11px "IBM Plex Mono",monospace';ctx.textBaseline='middle';
    for(const n of [HUB,...CITIES]){
      const hub=n===HUB;
      ctx.strokeStyle=`rgba(91,224,198,${n.glow*.9})`;ctx.lineWidth=1.5;
      if(n.glow>.02){ctx.beginPath();ctx.arc(n.x,n.y,4+(1-n.glow)*14,0,6.283);ctx.stroke()}
      ctx.fillStyle=hub?'#fff':'#5BE0C6';ctx.beginPath();ctx.arc(n.x,n.y,hub?4:2.4,0,6.283);ctx.fill();
      if(hub||n.glow>.08){
        const left=n.x>W*.86;ctx.textAlign=left?'right':'left';
        ctx.fillStyle=`rgba(232,241,245,${hub?.9:Math.min(1,n.glow*1.4)})`;
        ctx.fillText(n.name,n.x+(left?-10:10),n.y-(hub?0:9));
      }
    }
  }

  let raf=0,last=0,running=false;
  function frame(ts){
    if(!running)return;
    const dt=Math.min(.05,(ts-last)/1000||.016);last=ts;step(dt);draw();raf=requestAnimationFrame(frame);
  }
  function start(){if(running||reduce)return;running=true;last=performance.now();raf=requestAnimationFrame(frame)}
  function stop(){running=false;cancelAnimationFrame(raf)}
  function warm(){for(let i=0;i<260;i++)step(1/60);draw()}

  function init(){layout();warm()}
  init();
  let rt;new ResizeObserver(()=>{clearTimeout(rt);rt=setTimeout(()=>{init()},120)}).observe(stage);
  if(document.fonts&&document.fonts.ready)document.fonts.ready.then(()=>{if(!running)draw()});
  new IntersectionObserver(es=>{es[0].isIntersecting&&!document.hidden?start():stop()},{threshold:0}).observe(stage);
  document.addEventListener('visibilitychange',()=>{document.hidden?stop():start()});
  cv.addEventListener('pointermove',e=>{const r=cv.getBoundingClientRect();ptr.x=e.clientX-r.left;ptr.y=e.clientY-r.top;ptr.on=true});
  cv.addEventListener('pointerleave',()=>{ptr.on=false});
  cv.addEventListener('pointerdown',e=>{const r=cv.getBoundingClientRect();ripples.push({x:e.clientX-r.left,y:e.clientY-r.top,t0:T,big:false});if(reduce)draw()});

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
    glyphs.push(g);new ResizeObserver(size).observe(cvs);
    new IntersectionObserver(es=>{g.vis=es[0].isIntersecting;if(g.vis)g.live=true;gloop()},{threshold:0}).observe(cvs);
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
  document.addEventListener('visibilitychange',()=>{if(!document.hidden)gloop()});

  /* ---------- form ---------- */
  const f=document.getElementById('enquiry');
  if(f&&window.fetch){
    const st=document.getElementById('status'),btn=f.querySelector('button[type=submit]');
    const say=(t,err)=>{st.textContent=t;st.className='status'+(err?' err':'')};
    f.addEventListener('submit',e=>{
      e.preventDefault();
      if(!f.reportValidity())return;
      btn.disabled=true;const old=btn.textContent;btn.textContent='Sending...';
      fetch(f.action,{method:'POST',body:new FormData(f),headers:{'Accept':'application/json'}})
        .then(r=>r.json().then(j=>({ok:r.ok&&j.ok,j})))
        .then(x=>{if(x.ok){say(x.j.message||'Thank you. We will be in touch shortly.');f.reset()}else say((x.j&&x.j.message)||'Sorry, something went wrong. Please email info@tshusumetso.com.',true)})
        .catch(()=>say('Network error. Please email info@tshusumetso.com.',true))
        .then(()=>{btn.disabled=false;btn.textContent=old});
    });
  }
  const yr=document.getElementById('yr');if(yr)yr.textContent=new Date().getFullYear();
})();
