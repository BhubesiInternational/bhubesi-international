/* Opening story.
   1. The Football Connection logo arrives, lifted by supporters' hands.
   2. Africa draws itself. A ball drops into Ethiopia, bounces to Kenya, then Mozambique, and lands in South Africa.
   3. The ball rises into the heart of the continent and hands from across Africa come together around it.
   4. "More than just a fan." is written across the top. */
(function(){
  const stage=document.getElementById('intro'), cv=document.getElementById('africa');
  if(!stage||!cv) return;
  const ctx=cv.getContext('2d');
  const PSTR="M649.0,499.3L643.9,513.0L644.6,519.3L651.7,523.4L652.0,526.3L649.0,533.1L649.6,536.5L648.9,541.8L652.8,548.9L657.4,560.0L661.4,562.4L663.2,567.5L662.8,578.8L664.1,588.7L664.5,606.6L666.5,612.2L663.2,620.4L658.9,628.4L651.8,635.6L641.7,640.0L629.2,645.6L616.7,658.2L612.4,660.3L604.6,668.7L600.0,671.4L599.1,679.8L604.4,688.8L606.5,695.8L606.7,699.4L608.7,698.8L608.3,710.6L606.5,716.2L609.1,718.2L607.5,723.3L602.9,727.6L593.7,731.7L580.4,738.4L575.5,742.9L576.5,748.1L579.3,749.0L578.3,755.5L575.5,764.6L574.3,775.0L571.4,780.7L563.8,787.1L561.6,788.9L556.9,795.4L553.9,802.0L547.5,811.3L535.0,824.7L527.2,832.6L518.8,838.6L507.2,843.8L501.6,844.5L500.1,848.2L493.4,846.2L487.9,848.8L475.8,846.2L469.1,847.8L464.5,847.1L453.1,852.4L443.6,854.5L436.8,859.6L431.7,860L427.0,855.2L423.3,854.9L418.5,848.9L417.9,850.8L416.5,847.2L416.5,839.4L413.0,830.5L416.5,828.1L416.2,818.1L409.0,805.9L403.4,795.0L403.4,795.0L395.4,778.5L387.1,769.0L382.8,759.8L380.4,747.7L377.6,738.8L373.9,720.0L373.6,705.6L372.2,699.0L367.9,694.1L362.2,684.2L356.3,670.1L353.9,662.7L344.9,651.3L344.2,642.3L343.2,635.0L344.7,624.9L348.6,614.3L349.2,609.4L352.8,599.1L355.4,594.4L361.7,587.0L365.3,581.9L366.5,573.5L365.9,567.1L362.6,563.1L359.6,556.2L356.9,549.5L357.5,547.2L360.9,542.7L357.5,531.9L355.3,524.4L349.7,517.3L350.8,515.1L349.2,511.7L346.2,503.3L337.1,491.5L325.7,480.3L318.4,471.1L311.6,459.7L312.0,456.0L314.4,452.4L317.1,444.4L319.4,436.1L317.3,434.4L321.1,422.0L322.7,413.2L318.4,405.9L313.3,404.0L311.1,399.0L308.2,397.4L308.4,394.3L296.8,398.3L292.6,397.7L288.4,400.2L279.5,400.0L273.5,393.0L269.9,385.0L262.0,377.6L253.7,377.8L243.9,377.7L234.7,379.0L225.8,381.4L208.4,387.9L202.2,391.8L192.2,395.0L182.3,391.8L177.3,392.0L169.5,389.8L162.4,389.9L149.3,391.9L141.6,395.1L130.6,399.1L128.4,398.9L125.5,399.0L114.1,393.6L104.0,385.2L94.6,379.1L87.1,371.9L84.1,371.0L76.1,366.5L70.4,360.5L68.4,356.4L67.0,348.1L62.2,341.5L57.9,337.1L55.0,335.6L52.3,333.4L51.0,328.4L49.3,325.9L46.1,324.0L40.2,319.3L35.5,318.6L33.0,315.4L33.0,313.7L29.7,311.3L29.0,308.8L27.1,300.1L28.6,295.0L24.0,286.1L18.5,282.1L23.3,279.9L28.7,271.8L31.3,265.9L30.4,259.6L33.5,253.9L34.8,242.9L33.6,231.4L32.3,225.5L33.4,219.7L30.5,214.0L24.7,208.9L25.2,203.9L25.7,198.3L29.9,195.1L33.6,188.8L32.8,184.8L36.7,176.2L42.9,168.5L46.6,166.5L49.5,159.4L49.8,152.9L53.8,145.2L61.2,140.7L68.2,128.0L68.4,127.8L74.0,123.0L84.3,121.6L93.0,113.0L98.6,109.6L107.9,98.9L105.1,82.9L109.3,71.7L110.8,64.8L118.0,55.8L129.1,49.8L137.3,44.2L144.7,30.3L148.2,21.9L156.4,22.0L163.1,27.8L173.6,26.8L185.1,29.8L190.0,30.0L200.6,22.5L212.6,20.2L219.6,14.5L230.3,10.3L249.1,7.8L267.5,6.7L273.1,8.8L283.5,3.3L295.4,3.2L299.9,6.4L307.5,5.6L319.6,0L327.3,1.6L327.0,8.7L336.4,3.6L337.2,6.2L331.7,13.0L331.6,19.4L335.4,22.8L334.0,34.5L326.7,41.3L328.8,48.6L334.5,48.8L337.3,55.2L341.5,57.2L354.5,61.8L359.2,60.6L368.5,62.8L383.2,68.7L388.4,80.3L398.4,82.8L414.0,88.3L425.8,94.7L431.3,91.3L436.6,85.4L434.0,75.4L437.4,69.1L445.4,62.9L453.1,61.1L468.1,63.8L471.9,69.7L476.0,69.7L479.5,72.0L490.6,73.5L493.3,77.8L508.0,77.6L518.7,81.0L529.7,84.9L534.9,86.9L543.4,82.8L548.0,79.1L557.8,78.0L565.7,79.6L568.7,86.1L571.3,81.8L580.1,84.9L588.8,85.6L594.3,82.4L600.5,101.1L601.6,104.5L598.4,109.6L596.0,119.1L593.0,125.7L590.4,127.9L586.7,123.8L581.7,118.2L573.8,100.0L572.7,101.1L577.3,114.6L584.1,127.2L592.5,146.6L596.6,153.3L600.2,160.3L610.1,173.8L607.9,175.9L608.3,183.7L621.2,194.5L623.1,197.0L626.7,208.7L624.3,210.8L625.9,223.0L630.0,237.1L634.2,239.9L640.3,244.3L646.7,257.7L649.8,268.3L655.8,273.9L671.0,284.8L677.1,291.3L683.2,297.9L686.6,301.8L692.1,305.2L694.7,308.8L694.4,313.5L688.0,316.2L692.8,319.3L688.7,325.3L686.3,329.3L690.4,335.5L694.5,341.0L698.7,345.0L735.0,358.3L744.3,358.2L752.1,348.9L757.1,342.0L757.1,336.1L757.1,324.7L757.1,320.0L757.2,319.9L760.7,319.6L765.9,318.0L771.7,316.8L777.0,312.9L781.2,312.9L781.4,316.0L780.4,322.6L780.5,328.6L778.1,332.6L775.0,344.8L769.7,357.3L762.8,371.6L753.3,388.0L743.8,400.5L730.7,415.6L719.6,424.6L703.1,435.6L692.7,444.1L680.6,457.5L678.0,463.4L675.5,466.0L667.7,470.5L665.0,475.1L660.8,475.9L659.2,483.7L655.7,488.2L653.5,495.6ZM763.8,586.8L766.7,591.6L769.5,599.2L771.3,612.9L774.2,618.3L773.0,623.8L771.1,627.2L767.3,620.5L765.2,623.9L767.3,632.4L766.4,637.3L763.3,640.0L762.6,649.9L758.2,663.5L752.8,679.8L745.9,702.4L741.7,719.2L736.7,733.3L727.6,736.2L717.9,741.4L711.5,738.2L702.7,733.9L699.7,727.4L698.9,716.6L695.0,707.0L694.0,698.4L696.0,689.8L701.1,687.7L701.1,683.7L706.5,674.8L707.5,667.3L704.9,661.7L702.8,654.3L701.9,643.6L705.7,637.1L707.3,629.7L712.8,629.3L719.0,626.9L723.1,624.8L727.9,624.7L734.3,618.1L743.4,611.1L746.7,605.3L745.2,600.4L749.9,601.8L756.0,593.9L756.3,587.0L759.9,581.9Z";
  const SHAPE=new Path2D(PSTR);
  const PLEN=(()=>{let L=0,px=null,py=null,sx=0,sy=0;PSTR.replace(/([MLZ])([\d.]*),?([\d.]*)/g,(m,c,x,y)=>{if(c==='Z'){if(px!==null)L+=Math.hypot(sx-px,sy-py);return m;}x=+x;y=+y;if(c==='M'){sx=x;sy=y;}else if(px!==null)L+=Math.hypot(x-px,y-py);px=x;py=y;return m;});return L;})();
  const VW=800, VH=860, CX=478, CY=430, R=62, RS=19;
  const still=matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Real positions on the map (equirectangular, about 11.1 px per degree of longitude, 11.9 px per degree of latitude)
  const STOPS=[
    {n:'Ethiopia',  s:'Lalibela, where the journey begins', x:641,y:338, flag:['#078930','#FCDD09','#DA121A'], icon:lalibela},
    {n:'Kenya',     s:'Maasai pride on the savannah',      x:620,y:461, flag:['#BB0000','#006600','#ffffff'], icon:shield},
    {n:'Mozambique',s:'Dhows on the Indian Ocean',         x:606,y:650, flag:['#007168','#FCE100','#D21034'], icon:dhow},
    {n:'South Africa',s:'Soweto, home of the derby',       x:521,y:758, flag:['#007A4D','#FFB612','#DE3831','#002395','#ffffff'], icon:ndebele}
  ];
  // Timeline in seconds
  const TL={logo:[0.3,1.7], lift:[0.5,2.1], logoOut:[3.0,3.8], outline:[3.3,5.0], drop:[4.8,5.9],
    hops:[[6.5,7.3],[8.0,8.8],[9.5,10.7]], labelsOut:[11.4,12.0], rise:[11.5,12.6], hands:11.9,
    caption:[12.9,14.4], cam:[14.0,15.2], title:14.2, end:15.4};
  const DROP_X0=CX+90;

  const KITS=[['#111111','#f4f4f4'],['#F2B705','#111111'],['#FFD200','#1D4FA3'],['#0B7A3E','#ffffff'],['#C8102E','#ffffff'],['#1D4FA3','#ffffff'],['#f4f4f4','#0B7A3E'],['#FFC72C','#007A4D'],['#7A0019','#F2B705'],['#111111','#D40D12']];
  const SKIN=['#3b2219','#8d5524','#5a3524','#c68642','#2e1b14','#e0ac69','#6b4130','#f1c27d','#4a2c1f'];
  const N=9, HZ=70, D=R*0.92+HZ*1.36;
  const hands=[];
  for(let i=0;i<N;i++) hands.push({a:-Math.PI/2+i*2*Math.PI/N+0.17,k:KITS[i%KITS.length],skin:SKIN[i%SKIN.length],flip:i%2?1:-1,ph:i*0.7,z:HZ*(0.94+((i*37)%10)/80)});
  const LIFT=[ // the hands that carry the logo in: [finger direction, kit, skin, flip]
    {d:-1.05,k:KITS[0],skin:SKIN[0],flip:1},{d:-2.09,k:KITS[4],skin:SKIN[3],flip:-1},
    {d:-0.35,k:KITS[3],skin:SKIN[5],flip:-1},{d:-2.79,k:KITS[1],skin:SKIN[2],flip:1}];
  const SPARK=[...Array(70)].map((_,i)=>({x:((i*73)%100)/100,y:((i*37+11)%100)/100,s:0.6+((i*13)%10)/8,p:i*1.7}));
  const CONF=[...Array(26)].map((_,i)=>({a:-Math.PI*(0.1+0.8*((i*53)%26)/26),v:90+((i*31)%40)*3,c:STOPS[3].flag[i%5],r:((i*17)%6)*0.5}));

  const logo=new Image(); logo.src='assets/img/logo.png?v=5';
  const titleEl=stage.querySelector('.intro-title'), skip=document.getElementById('introSkip'), replay=document.getElementById('introReplay');

  let W=0,H=0,dpr=1,sc=1,ox=0,oy=0;
  function size(){dpr=Math.min(2,devicePixelRatio||1);const r=cv.getBoundingClientRect();W=r.width;H=r.height;cv.width=Math.round(W*dpr);cv.height=Math.round(H*dpr);}
  const wide=()=>W>=900;
  const cardW=()=>wide()?Math.min(270,Math.max(200,W*0.2)):Math.min(320,W-32);
  function fit(final){
    let top=20, bot=H-20, maxW=wide()?W*0.54:W*0.94;
    if(!wide()) bot=H-150;                       // room for the docked story card
    if(final){ top=(titleEl?titleEl.offsetTop+titleEl.offsetHeight:H*0.25)+6; bot=H-44; }
    const s=Math.min(maxW/VW,(bot-top)/VH);
    let x=(W-VW*s)/2; if(wide()&&!final) x=Math.min(x,W-cardW()-48-VW*s);
    return {s,x,y:top+((bot-top)-VH*s)/2};
  }
  const clamp=v=>Math.min(1,Math.max(0,v));
  const prog=(T,[a,b])=>clamp((T-a)/(b-a));
  const ease=t=>1-Math.pow(1-clamp(t),3);
  const inout=t=>{t=clamp(t);return t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2;};
  const back=t=>{t=clamp(t);const c=1.6;return 1+(c+1)*Math.pow(t-1,3)+c*Math.pow(t-1,2);};
  const lerp=(a,b,t)=>a+(b-a)*t;
  const S=(x,y)=>[ox+x*sc,oy+y*sc];

  /* ---------- drawing helpers ---------- */
  function rrect(x,y,w,h,r){ctx.beginPath();ctx.moveTo(x+r,y);ctx.arcTo(x+w,y,x+w,y+h,r);ctx.arcTo(x+w,y+h,x,y+h,r);ctx.arcTo(x,y+h,x,y,r);ctx.arcTo(x,y,x+w,y,r);ctx.closePath();}
  const OUT='rgba(250,236,226,.5)';
  // a hand: wrist at (tx,ty), fingers pointing along dir
  function hand(tx,ty,dir,z,k,skin,flip){
    ctx.save(); ctx.translate(tx,ty); ctx.rotate(dir); ctx.scale(1,flip);
    const fade=(c,x0,x1)=>{const g=ctx.createLinearGradient(x0,0,x1,0);g.addColorStop(0,c);g.addColorStop(1,c+'00');return g;};
    ctx.fillStyle=fade(k[0],-z*1.4,-z*3.2); ctx.fillRect(-z*3.2,-z*0.42,z*2.7,z*0.84);
    ctx.fillStyle=k[1]; ctx.fillRect(-z*0.68,-z*0.42,z*0.14,z*0.84);
    for(const pass of [0,1]){
      const e=pass?0:3, c=pass?skin:OUT;
      ctx.strokeStyle=c; ctx.fillStyle=c;
      ctx.lineCap='butt'; ctx.lineWidth=z*0.56+e; ctx.beginPath(); ctx.moveTo(-z*0.5,0); ctx.lineTo(z*0.25,0); ctx.stroke();
      rrect(-e/2,-z*0.45-e/2,z*0.95+e,z*0.9+e,z*0.3); ctx.fill();
      ctx.lineCap='round';
      const fy=[-0.33,-0.11,0.11,0.33], fl=[0.52,0.64,0.66,0.54];
      for(let f=0;f<4;f++){const y=fy[f]*z,L=fl[f]*z,sp=fy[f]*0.22;ctx.lineWidth=z*0.2+e;ctx.beginPath();ctx.moveTo(z*0.72,y);ctx.lineTo(z*0.72+L*Math.cos(sp),y+L*Math.sin(sp));ctx.stroke();}
      ctx.lineWidth=z*0.25+e; ctx.beginPath(); ctx.moveTo(z*0.28,-z*0.3); ctx.lineTo(z*0.28+z*0.48*Math.cos(-0.85),-z*0.3+z*0.48*Math.sin(-0.85)); ctx.stroke();
    }
    ctx.fillStyle='rgba(255,255,255,.07)'; rrect(z*0.05,-z*0.4,z*0.8,z*0.38,z*0.2); ctx.fill();
    ctx.restore();
  }
  function pent(x,y,r,a){ctx.beginPath();for(let i=0;i<5;i++){const t=a+i*2*Math.PI/5;ctx.lineTo(x+r*Math.cos(t),y+r*Math.sin(t));}ctx.closePath();ctx.fill();}
  function ball(x,y,r,rot,glow,sq){
    ctx.save(); ctx.translate(x,y);
    if(glow>0){const g=ctx.createRadialGradient(0,0,r*0.6,0,0,r*2.6);g.addColorStop(0,'rgba(214,17,26,'+(0.5*glow)+')');g.addColorStop(1,'rgba(214,17,26,0)');ctx.fillStyle=g;ctx.beginPath();ctx.arc(0,0,r*2.6,0,7);ctx.fill();}
    if(sq){ctx.translate(0,r);ctx.scale(1+sq*0.55,1-sq);ctx.translate(0,-r);}
    ctx.shadowColor='rgba(0,0,0,.5)'; ctx.shadowBlur=r*0.25; ctx.fillStyle='#f7f6f2';
    ctx.beginPath(); ctx.arc(0,0,r,0,7); ctx.fill(); ctx.shadowBlur=0;
    ctx.save(); ctx.clip(); ctx.rotate(rot);
    ctx.fillStyle='#141414'; pent(0,0,r*0.34,-Math.PI/2);
    ctx.strokeStyle='#2a2a2a'; ctx.lineWidth=Math.max(1,r*0.026);
    for(let i=0;i<5;i++){const a=-Math.PI/2+i*2*Math.PI/5,b=a+Math.PI/5;pent(r*0.98*Math.cos(a),r*0.98*Math.sin(a),r*0.34,a+Math.PI);
      ctx.beginPath();ctx.moveTo(r*0.34*Math.cos(a),r*0.34*Math.sin(a));ctx.lineTo(r*0.64*Math.cos(a),r*0.64*Math.sin(a));ctx.moveTo(r*0.28*Math.cos(b),r*0.28*Math.sin(b));ctx.lineTo(r*Math.cos(b),r*Math.sin(b));ctx.stroke();}
    ctx.restore();
    const s=ctx.createRadialGradient(-r*0.35,-r*0.4,r*0.1,0,0,r);s.addColorStop(0,'rgba(255,255,255,.35)');s.addColorStop(0.6,'rgba(0,0,0,0)');s.addColorStop(1,'rgba(0,0,0,.35)');
    ctx.fillStyle=s; ctx.beginPath(); ctx.arc(0,0,r,0,7); ctx.fill();
    ctx.restore();
  }

  /* ---------- country icons (drawn in a square of size s at x,y) ---------- */
  function lalibela(x,y,s){ // the rock-hewn cross church of Bete Giyorgis, seen from above
    ctx.fillStyle='#2b1d14'; rrect(x,y,s,s,8); ctx.fill();
    const c=(a,w,col)=>{ctx.fillStyle=col;ctx.fillRect(x+s/2-w/2,y+s/2-a,w,a*2);ctx.fillRect(x+s/2-a,y+s/2-w/2,a*2,w);};
    c(s*0.42,s*0.3,'#7d4f33'); c(s*0.34,s*0.22,'#b47a4e'); c(s*0.26,s*0.13,'#e2ad7c');
  }
  function shield(x,y,s){ // Maasai shield with crossed spears
    ctx.fillStyle='#1d1410'; rrect(x,y,s,s,8); ctx.fill();
    ctx.strokeStyle='#cfcfcf'; ctx.lineWidth=2; ctx.lineCap='round';
    ctx.beginPath(); ctx.moveTo(x+s*0.16,y+s*0.9); ctx.lineTo(x+s*0.84,y+s*0.1); ctx.moveTo(x+s*0.84,y+s*0.9); ctx.lineTo(x+s*0.16,y+s*0.1); ctx.stroke();
    ctx.fillStyle='#e6e6e6'; [[0.84,0.1,-0.86],[0.16,0.1,-2.28]].forEach(([a,b,r])=>{ctx.save();ctx.translate(x+s*a,y+s*b);ctx.rotate(r);ctx.beginPath();ctx.ellipse(0,0,s*0.09,s*0.035,0,0,7);ctx.fill();ctx.restore();});
    ctx.save(); ctx.beginPath(); ctx.ellipse(x+s/2,y+s/2,s*0.21,s*0.38,0,0,7); ctx.fillStyle='#f1e6d6'; ctx.fill(); ctx.clip();
    ctx.fillStyle='#111'; ctx.fillRect(x,y,s,s*0.27); ctx.fillRect(x,y+s*0.73,s,s*0.3);
    ctx.fillStyle='#b3121a'; ctx.beginPath(); ctx.ellipse(x+s/2,y+s/2,s*0.07,s*0.36,0,0,7); ctx.fill();
    ctx.fillStyle='#b3121a'; [0.32,0.68].forEach(q=>{ctx.beginPath();ctx.arc(x+s*q,y+s/2,s*0.04,0,7);ctx.fill();});
    ctx.restore(); ctx.strokeStyle='#111'; ctx.lineWidth=1.5; ctx.beginPath(); ctx.ellipse(x+s/2,y+s/2,s*0.21,s*0.38,0,0,7); ctx.stroke();
  }
  function dhow(x,y,s){ // a dhow under a lateen sail
    const g=ctx.createLinearGradient(0,y,0,y+s); g.addColorStop(0,'#f0a24a'); g.addColorStop(0.55,'#c2502e'); g.addColorStop(0.56,'#13405c'); g.addColorStop(1,'#0b2536');
    ctx.fillStyle=g; rrect(x,y,s,s,8); ctx.fill();
    ctx.fillStyle='rgba(255,230,160,.9)'; ctx.beginPath(); ctx.arc(x+s*0.24,y+s*0.4,s*0.09,0,7); ctx.fill();
    ctx.strokeStyle='#3a2414'; ctx.lineWidth=2; ctx.beginPath(); ctx.moveTo(x+s*0.52,y+s*0.66); ctx.lineTo(x+s*0.52,y+s*0.18); ctx.stroke();
    ctx.fillStyle='#f6efe2'; ctx.beginPath(); ctx.moveTo(x+s*0.26,y+s*0.56); ctx.lineTo(x+s*0.82,y+s*0.12); ctx.lineTo(x+s*0.66,y+s*0.6); ctx.closePath(); ctx.fill();
    ctx.fillStyle='#5b3418'; ctx.beginPath(); ctx.moveTo(x+s*0.14,y+s*0.62); ctx.quadraticCurveTo(x+s*0.5,y+s*0.68,x+s*0.88,y+s*0.58); ctx.lineTo(x+s*0.74,y+s*0.76); ctx.lineTo(x+s*0.28,y+s*0.76); ctx.closePath(); ctx.fill();
    ctx.strokeStyle='rgba(140,210,240,.8)'; ctx.lineWidth=1.6;
    [0.84,0.92].forEach(q=>{ctx.beginPath();for(let i=0;i<=12;i++){const px=x+s*0.08+i*s*0.07;ctx.lineTo(px,y+s*q+Math.sin(i*1.3)*1.6);}ctx.stroke();});
  }
  function ndebele(x,y,s){ // Ndebele wall pattern with a vuvuzela
    ctx.save(); rrect(x,y,s,s,8); ctx.clip();
    ctx.fillStyle='#f4f2ef'; ctx.fillRect(x,y,s,s);
    const cols=['#D40D12','#F2B705','#1D4FA3','#0B7A3E'], w=s/4;
    for(let i=0;i<4;i++){ctx.fillStyle=cols[i];ctx.beginPath();ctx.moveTo(x+i*w+2,y+4);ctx.lineTo(x+i*w+w/2,y+s*0.42);ctx.lineTo(x+(i+1)*w-2,y+4);ctx.closePath();ctx.fill();
      ctx.fillStyle=cols[(i+2)%4];ctx.fillRect(x+i*w+w*0.22,y+s*0.58,w*0.56,s*0.3);}
    ctx.strokeStyle='#111'; ctx.lineWidth=2.2;
    for(let i=0;i<=4;i++){ctx.beginPath();ctx.moveTo(x+i*w,y);ctx.lineTo(x+i*w,y+s);ctx.stroke();}
    ctx.beginPath(); ctx.moveTo(x,y+s*0.5); ctx.lineTo(x+s,y+s*0.5); ctx.stroke();
    ctx.translate(x+s*0.5,y+s*0.55); ctx.rotate(-0.65);
    ctx.fillStyle='#007A4D'; ctx.beginPath(); ctx.moveTo(-s*0.42,-s*0.035); ctx.lineTo(s*0.3,-s*0.13); ctx.lineTo(s*0.3,s*0.13); ctx.lineTo(-s*0.42,s*0.035); ctx.closePath(); ctx.fill();
    ctx.fillStyle='#FFB612'; ctx.fillRect(s*0.02,-s*0.1,s*0.07,s*0.2); ctx.fillRect(s*0.27,-s*0.14,s*0.05,s*0.28);
    ctx.strokeStyle='#111'; ctx.lineWidth=1.4; ctx.stroke();
    ctx.restore();
  }

  /* ---------- the ball's journey ---------- */
  const impacts=[]; // [time, stopIndex or -1]
  { const [a,b]=TL.drop,d=b-a; impacts.push([a+d*0.45,0],[a+d*0.78,-1],[b,-1]);
    TL.hops.forEach(([a,b],i)=>{impacts.push([a+(b-a)*0.8,i+1],[b,-1]);}); }
  function ballAt(T){
    const [d0,d1]=TL.drop;
    if(T<d0) return null;
    let x,y,gy,h=0;
    if(T<d1){
      const u=(T-d0)/(d1-d0), st=STOPS[0], top=-60-oy/sc;
      x=lerp(DROP_X0,st.x,ease(Math.min(1,u/0.45))); gy=st.y;
      if(u<0.45){const q=u/0.45;y=lerp(top,st.y,q*q);h=st.y-y;}
      else if(u<0.78){const q=(u-0.45)/0.33;h=58*Math.sin(Math.PI*q);y=st.y-h;}
      else {const q=(u-0.78)/0.22;h=16*Math.sin(Math.PI*q);y=st.y-h;}
      return {x,y,gy,h,r:RS,rot:(x-DROP_X0)/RS};
    }
    let at=STOPS[0], rot=(STOPS[0].x-DROP_X0)/RS;
    for(let i=0;i<3;i++){
      const [a,b]=TL.hops[i], A=STOPS[i], B=STOPS[i+1], H0=i===2?120:76;
      if(T<a) return {x:A.x,y:A.y,gy:A.y,h:0,r:RS,rot};
      if(T<b){const u=(T-a)/(b-a);
        if(u<0.8){const q=u/0.8;x=lerp(A.x,B.x,inout(q));gy=lerp(A.y,B.y,inout(q));h=H0*Math.sin(Math.PI*q);}
        else {const q=(u-0.8)/0.2;x=B.x;gy=B.y;h=(i===2?22:14)*Math.sin(Math.PI*q);}
        return {x,y:gy-h,gy,h,r:RS,rot:rot+(gy-A.y)/RS*0.8};}
      rot+=(B.y-A.y)/RS*0.8; at=B;
    }
    const [r0,r1]=TL.rise;
    if(T<r0) return {x:at.x,y:at.y,gy:at.y,h:0,r:RS,rot};
    const q=inout((T-r0)/(r1-r0));
    return {x:lerp(at.x,CX,q),y:lerp(at.y,CY,q)-Math.sin(Math.PI*q)*40,gy:null,h:0,r:lerp(RS,R,q),rot:rot+q*2+(T-r0)*0.18,risen:q};
  }
  function squash(T){let s=0;for(const [t] of impacts){const d=(T-t)/0.07;s=Math.max(s,Math.exp(-d*d)*0.3);}return s;}

  /* ---------- the story cards ---------- */
  function cardFor(i,T){ // returns 0..1 for full card, and whether it is the active one
    const land=impacts.find(m=>m[1]===i)[0];
    const next=i<3?TL.hops[i][0]+0.2:TL.labelsOut[0];
    return {on:T>=land, full:T>=land&&T<next, pop:ease((T-land)/0.35), out:1-prog(T,TL.labelsOut)};
  }
  function drawCards(T){
    const cw=cardW(), ch=84, ip=56;
    STOPS.forEach((st,i)=>{
      const c=cardFor(i,T); if(!c.on||c.out<=0) return;
      const [px,py]=S(st.x,st.y);
      ctx.save(); ctx.globalAlpha=c.out;
      if(wide()){
        const x=ox+VW*sc+24;
        if(c.full){
          const k=0.86+0.14*back(c.pop), y=py-ch/2;
          ctx.globalAlpha=c.out*clamp(c.pop*1.4);
          ctx.strokeStyle='rgba(255,90,95,.7)'; ctx.lineWidth=1.5; ctx.setLineDash([3,5]);
          ctx.beginPath(); ctx.moveTo(px+10,py); ctx.lineTo(x,py); ctx.stroke(); ctx.setLineDash([]);
          ctx.translate(x,py); ctx.scale(k,k); ctx.translate(-x,-py);
          storyCard(x,y,cw,ch,ip,st);
        } else {
          ctx.globalAlpha=c.out*0.75;
          ctx.fillStyle='rgba(255,255,255,.06)'; rrect(x,py-14,Math.min(cw,150),28,14); ctx.fill();
          ctx.fillStyle=st.flag[0]; ctx.beginPath(); ctx.arc(x+14,py,4,0,7); ctx.fill();
          ctx.fillStyle='#e9e4e1'; ctx.font='500 12px Oswald, "Arial Narrow", sans-serif'; ctx.textBaseline='middle'; ctx.textAlign='left';
          ctx.fillText(st.n.toUpperCase(),x+26,py+1);
        }
      } else {
        // on phones: a small name beside the pin, and the active card docked at the bottom
        ctx.fillStyle='#f1ecea'; ctx.font='500 11px Oswald, "Arial Narrow", sans-serif'; ctx.textAlign='right'; ctx.textBaseline='middle';
        ctx.globalAlpha=c.out*clamp(c.pop*1.5)*0.9; ctx.fillText(st.n.toUpperCase(),px-12,py);
        if(c.full){
          const x=(W-cw)/2, y=H-ch-58, k=0.9+0.1*back(c.pop);
          ctx.globalAlpha=c.out*clamp(c.pop*1.4);
          ctx.translate(W/2,y+ch/2); ctx.scale(k,k); ctx.translate(-W/2,-(y+ch/2));
          storyCard(x,y,cw,ch,ip,st);
        }
      }
      ctx.restore();
    });
  }
  function storyCard(x,y,w,h,ip,st){
    ctx.shadowColor='rgba(0,0,0,.5)'; ctx.shadowBlur=18;
    ctx.fillStyle='rgba(22,18,18,.94)'; rrect(x,y,w,h,12); ctx.fill(); ctx.shadowBlur=0;
    ctx.save(); rrect(x,y,w,h,12); ctx.clip();
    const fw=w/st.flag.length; st.flag.forEach((c,j)=>{ctx.fillStyle=c;ctx.fillRect(x+j*fw,y,fw+1,4);});
    ctx.restore();
    st.icon(x+12,y+(h-ip)/2+2,ip);
    const tx=x+12+ip+12, tw=w-(tx-x)-10;
    ctx.textAlign='left'; ctx.textBaseline='alphabetic';
    ctx.fillStyle='#fff'; ctx.font='600 19px Oswald, "Arial Narrow", sans-serif'; ctx.fillText(st.n.toUpperCase(),tx,y+36,tw);
    ctx.fillStyle='#cfc9c6'; ctx.font='400 12px Poppins, system-ui, sans-serif';
    wrap(st.s,tx,y+56,tw,15,2);
  }
  function wrap(t,x,y,w,lh,max){const ws=t.split(' ');let line='',n=0;for(let i=0;i<ws.length;i++){const test=line?line+' '+ws[i]:ws[i];if(ctx.measureText(test).width>w&&line){ctx.fillText(line,x,y+n*lh);n++;line=ws[i];if(n>=max-1){line=ws.slice(i).join(' ');break;}}else line=test;}ctx.fillText(line,x,y+n*lh,w);}

  /* ---------- scenes ---------- */
  function atmosphere(T){
    const g=ctx.createRadialGradient(W*0.5,H*0.42,10,W*0.5,H*0.42,Math.max(W,H)*0.75);
    g.addColorStop(0,'rgba(120,10,16,.55)'); g.addColorStop(0.45,'rgba(40,8,10,.35)'); g.addColorStop(1,'rgba(0,0,0,0)');
    ctx.fillStyle=g; ctx.fillRect(0,0,W,H);
    for(const p of SPARK){const a=0.15+0.35*(0.5+0.5*Math.sin(T*1.4+p.p));ctx.fillStyle='rgba(255,220,200,'+a.toFixed(3)+')';ctx.beginPath();ctx.arc(p.x*W,(p.y*H+T*4*p.s)%H,p.s,0,7);ctx.fill();}
  }
  function logoScene(T){
    const pin=ease(prog(T,TL.logo)), pout=ease(prog(T,TL.logoOut));
    if(pin<=0||pout>=1) return;
    const ar=logo.naturalWidth?logo.naturalHeight/logo.naturalWidth:0.7;
    const lw=Math.min(W*(wide()?0.46:0.64),400,H*0.42/ar), lh=lw*ar, cx=W/2, cy=H*0.45;
    const a=pin*(1-pout);
    ctx.save(); ctx.globalAlpha=a;
    // rays behind the badge
    ctx.save(); ctx.translate(cx,cy); ctx.rotate(T*0.12);
    for(let i=0;i<14;i++){ctx.rotate(Math.PI/7);const g=ctx.createLinearGradient(0,0,lw*1.2,0);g.addColorStop(0,'rgba(255,60,64,.28)');g.addColorStop(1,'rgba(255,60,64,0)');ctx.fillStyle=g;ctx.beginPath();ctx.moveTo(0,0);ctx.lineTo(lw*1.2,-lw*0.06);ctx.lineTo(lw*1.2,lw*0.06);ctx.closePath();ctx.fill();}
    ctx.restore();
    const glow=ctx.createRadialGradient(cx,cy,lw*0.1,cx,cy,lw*0.9); glow.addColorStop(0,'rgba(214,17,26,.55)'); glow.addColorStop(1,'rgba(214,17,26,0)');
    ctx.fillStyle=glow; ctx.beginPath(); ctx.arc(cx,cy,lw*0.9,0,7); ctx.fill();
    // hands lift the badge in from below and from the sides
    const z=lw*0.26, lift=ease(prog(T,TL.lift)), away=pout;
    const tips=[[cx-lw*0.26,cy+lh*0.5],[cx+lw*0.26,cy+lh*0.5],[cx-lw*0.55,cy+lh*0.05],[cx+lw*0.55,cy+lh*0.05]];
    LIFT.forEach((h,i)=>{
      const li=ease((lift*1.25)-i*0.12), off=(1-li)*H*0.6+away*z*2+Math.sin(T*1.6+i)*2;
      const dx=Math.cos(h.d),dy=Math.sin(h.d);
      const [tx,ty]=tips[i]; const wx=tx-dx*(z*1.36+off), wy=ty-dy*(z*1.36+off);
      hand(wx,wy,h.d,z,h.k,h.skin,h.flip);
    });
    const k=(0.72+0.28*back(pin))*(1+pout*0.18);
    if(logo.complete&&logo.naturalWidth){ctx.save();ctx.translate(cx,cy-(1-lift)*20);ctx.scale(k,k);ctx.shadowColor='rgba(0,0,0,.6)';ctx.shadowBlur=24;ctx.drawImage(logo,-lw/2,-lh/2,lw,lh);ctx.restore();}
    const tA=ease(prog(T,[1.2,2.0]));
    ctx.globalAlpha=a*tA; ctx.fillStyle='#f4f2f1'; ctx.textAlign='center'; ctx.textBaseline='top';
    ctx.font='500 '+Math.round(Math.max(13,Math.min(20,W*0.018)))+'px Oswald, "Arial Narrow", sans-serif';
    ctx.textBaseline='bottom'; spaced('FOOTBALL CONNECTION',cx,cy-lh*0.62-18,0.32);
    ctx.restore();
  }
  function spaced(t,x,y,em){const px=parseFloat(ctx.font.match(/(\d+)px/)[1])*em;let w=0;for(const ch of t)w+=ctx.measureText(ch).width+px;w-=px;let cx=x-w/2;ctx.textAlign='left';for(const ch of t){ctx.fillText(ch,cx,y);cx+=ctx.measureText(ch).width+px;}ctx.textAlign='center';}

  function continent(T){
    const oP=prog(T,TL.outline); if(oP<=0) return;
    const hP=prog(T,[TL.hands,TL.hands+2]);
    ctx.save(); ctx.translate(ox,oy); ctx.scale(sc,sc);
    ctx.fillStyle='rgba(214,17,26,'+(0.05*ease(oP)+0.05*hP).toFixed(3)+')'; ctx.fill(SHAPE);
    // warmth spreading from the centre when the hands meet
    if(hP>0){ctx.save();ctx.clip(SHAPE);const g=ctx.createRadialGradient(CX,CY,10,CX,CY,420*ease(hP)+40);g.addColorStop(0,'rgba(255,70,60,.28)');g.addColorStop(1,'rgba(255,70,60,0)');ctx.fillStyle=g;ctx.fillRect(0,0,VW,VH);ctx.restore();}
    // the journey trail
    const tOut=1-0.7*prog(T,TL.labelsOut);
    ctx.save(); ctx.globalAlpha=tOut; ctx.strokeStyle='rgba(255,110,110,.75)'; ctx.lineWidth=2.6; ctx.setLineDash([1,9]); ctx.lineCap='round';
    TL.hops.forEach(([a,b],i)=>{const p=clamp((T-a)/((b-a)*0.8)); if(p<=0) return; const A=STOPS[i],B=STOPS[i+1],H0=i===2?120:76;
      ctx.beginPath(); for(let k=0;k<=30*p;k++){const q=k/30;ctx.lineTo(lerp(A.x,B.x,inout(q)),lerp(A.y,B.y,inout(q))-H0*Math.sin(Math.PI*q));} ctx.stroke();});
    ctx.restore(); ctx.setLineDash([]);
    // pins and flag-coloured ripples where the ball lands
    STOPS.forEach((st,i)=>{
      const land=impacts.find(m=>m[1]===i)[0]; if(T<land) return;
      const e=T-land;
      ctx.globalAlpha=tOut; const pg=ctx.createRadialGradient(st.x,st.y,0,st.x,st.y,18); pg.addColorStop(0,'rgba(255,90,95,.9)'); pg.addColorStop(1,'rgba(255,90,95,0)');
      ctx.fillStyle=pg; ctx.beginPath(); ctx.arc(st.x,st.y,18,0,7); ctx.fill();
      ctx.fillStyle='#fff'; ctx.beginPath(); ctx.arc(st.x,st.y,4.5,0,7); ctx.fill(); ctx.globalAlpha=1;
      const big=i===3?1.7:1;
      st.flag.forEach((c,j)=>{const q=(e-j*0.13)/1.4; if(q<=0||q>=1) return; ctx.strokeStyle=c; ctx.globalAlpha=(1-q)*0.95; ctx.lineWidth=3.2; ctx.beginPath(); ctx.arc(st.x,st.y,8+80*big*ease(q),0,7); ctx.stroke();});
      ctx.globalAlpha=1;
      if(i===3&&e<2){ // a burst of celebration in South Africa's colours
        CONF.forEach(p=>{const q=e;const x=st.x+Math.cos(p.a)*p.v*q, y=st.y+Math.sin(p.a)*p.v*q+90*q*q; ctx.globalAlpha=clamp(1-q/2); ctx.fillStyle=p.c; ctx.save(); ctx.translate(x,y); ctx.rotate(q*8+p.r); ctx.fillRect(-3,-1.5,6,3); ctx.restore();});
        ctx.globalAlpha=1;
      }
    });
    // hands from across the continent come together around the ball
    if(T>=TL.hands){
      ctx.save(); ctx.clip(SHAPE);
      hands.forEach((h,i)=>{const intro=ease((T-TL.hands-0.13*i)/1.4); if(intro<=0) return; const reach=(1-intro)*150+Math.sin(T*1.3+h.ph)*2.5;
        const wx=CX+Math.cos(h.a)*(D+reach), wy=CY+Math.sin(h.a)*(D+reach); hand(wx,wy,h.a+Math.PI,h.z,h.k,h.skin,h.flip);});
      ctx.restore();
    }
    // the outline draws itself
    ctx.lineJoin='round'; ctx.lineWidth=3/Math.max(.6,sc); ctx.strokeStyle='rgba(244,242,241,.88)';
    if(oP<1){ctx.setLineDash([PLEN,PLEN]); ctx.lineDashOffset=PLEN*(1-ease(oP));}
    ctx.stroke(SHAPE); ctx.setLineDash([]);
    // the ball
    const b=ballAt(T);
    if(b){
      if(b.gy!=null){const sh=clamp(1-b.h/160);ctx.fillStyle='rgba(0,0,0,'+(0.45*sh).toFixed(3)+')';ctx.beginPath();ctx.ellipse(b.x,b.gy+b.r*0.85,b.r*(0.6+0.5*sh),b.r*0.28,0,0,7);ctx.fill();}
      const glow=b.risen!=null?ease(b.risen)*(0.8+0.2*Math.sin(T*1.6)):0.35;
      ball(b.x,b.y,b.r,b.rot,glow,b.gy!=null?squash(T):0);
    }
    ctx.restore();
  }
  function caption(T){
    const a=ease(prog(T,[TL.caption[0],TL.caption[0]+0.6]))*(1-ease(prog(T,[TL.caption[1]-0.5,TL.caption[1]])));
    if(a<=0) return;
    ctx.save(); ctx.globalAlpha=a; ctx.fillStyle='#fff'; ctx.textBaseline='top';
    const fs=Math.round(Math.max(15,Math.min(28,W*0.024)));
    ctx.font='500 '+fs+'px Oswald, "Arial Narrow", sans-serif';
    spaced('ONE CONTINENT. ONE BALL. MANY HANDS.',W/2,Math.max(26,H*0.06),0.14);
    ctx.restore();
  }

  /* ---------- loop ---------- */
  let t0=performance.now(), paused=0, vis=true, raf=0, titled=false, ended=false;
  const now=()=>still?TL.end+1:(performance.now()-t0)/1000;
  function frame(){
    raf=0;
    const T=now();
    const A=fit(false), B=fit(true), c=inout(prog(T,TL.cam));
    sc=lerp(A.s,B.s,c); ox=lerp(A.x,B.x,c); oy=lerp(A.y,B.y,c);
    ctx.setTransform(dpr,0,0,dpr,0,0); ctx.clearRect(0,0,W,H);
    atmosphere(T); logoScene(T); continent(T); drawCards(T); caption(T);
    const want=T>=TL.title;
    if(want!==titled){titled=want; stage.classList.toggle('titled',titled);}
    const done=T>=TL.end;
    if(done!==ended){ended=done; if(skip) skip.hidden=done; if(replay) replay.hidden=!done;}
    if(!still&&vis) raf=requestAnimationFrame(frame);
  }
  function kick(){ if(!raf) raf=requestAnimationFrame(frame); }
  if(skip) skip.addEventListener('click',()=>{t0=performance.now()-TL.end*1000; kick();});
  if(replay) replay.addEventListener('click',()=>{t0=performance.now(); kick();});
  size(); kick();
  if(document.fonts&&document.fonts.ready) document.fonts.ready.then(kick);
  logo.onload=kick;
  let rt; addEventListener('resize',()=>{clearTimeout(rt); rt=setTimeout(()=>{size(); kick();},120);});
  new IntersectionObserver(es=>{const v=es[0].isIntersecting;
    if(!v&&vis){paused=performance.now();} if(v&&!vis){t0+=performance.now()-paused; vis=true; kick(); return;} vis=v;}).observe(stage);
})();


/* Slideshow: from the pitch outwards */
(function(){
  const ss=document.getElementById('slides'); if(!ss) return;
  const sl=[...ss.querySelectorAll('.fslide')], dots=document.getElementById('sdots');
  let i=0, timer;
  sl.forEach((s,k)=>{const b=document.createElement('button'); b.setAttribute('aria-label','Show slide '+(k+1)); b.onclick=()=>{go(k);restart()}; dots.appendChild(b)});
  function go(k){ i=(k+sl.length)%sl.length; sl.forEach((s,j)=>s.classList.toggle('on',j===i)); [...dots.children].forEach((d,j)=>d.classList.toggle('on',j===i)); }
  function restart(){ clearInterval(timer); if(!matchMedia('(prefers-reduced-motion: reduce)').matches) timer=setInterval(()=>go(i+1),4800); }
  document.getElementById('sprev').onclick=()=>{go(i-1);restart()};
  document.getElementById('snext').onclick=()=>{go(i+1);restart()};
  ss.addEventListener('mouseenter',()=>clearInterval(timer)); ss.addEventListener('mouseleave',restart);
  go(0); restart();
})();
