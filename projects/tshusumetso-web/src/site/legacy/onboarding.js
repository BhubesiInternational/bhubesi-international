/* eslint-disable */
// Original tshusumetso.com script (onboarding.js), kept as written and run inside a tracked scope (see ./scope.js) so
// React can stop it on unmount. Changes: wrapped as mount(__S); listeners go through __S.on; observers, timers and
// animation frames are the scope's; data comes from /api/feeds/*.json instead of the old PHP endpoints.
export default function mount(__S) {
  const { requestAnimationFrame, cancelAnimationFrame, setTimeout, clearTimeout, setInterval, clearInterval } = __S;

  var f=document.getElementById('onboard');
  if(!f)return;
  var $=function(s,r){return (r||document).querySelector(s)};
  var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};
  var yr=document.getElementById('yr');if(yr)yr.textContent=new Date().getFullYear();

  /* today's date for display (server date is authoritative) */
  var sd=document.getElementById('sign_date');
  if(sd){try{sd.value=new Date().toLocaleDateString('en-ZA',{day:'numeric',month:'long',year:'numeric'})}catch(e){sd.value=new Date().toISOString().slice(0,10)}}

  /* entity type switches labels, registration field and FICA checklist */
  function entity(){var r=$('input[name=entity_type]:checked');return r?r.value:''}
  function applyEntity(){
    var e=entity(),ind=e==='Individual';
    $('#ln-l').textContent=ind?'Full legal name':'Legal name of the entity';
    $('#reg-f').hidden=ind;$('#vat-f').hidden=ind;
    $('#reg_number').required=!ind&&!!e;
    $('#docs-entity').hidden=ind;$('#docs-ind').hidden=!ind;
    $$('input',$('#docs-entity')).forEach(function(i){i.disabled=ind});
    $$('input',$('#docs-ind')).forEach(function(i){i.disabled=!ind});
    if(!e){$('#docs-ind').hidden=true;$('#docs-entity').hidden=false;$$('input',$('#docs-entity')).forEach(function(i){i.disabled=false});$$('input',$('#docs-ind')).forEach(function(i){i.disabled=true})}
  }

  /* "other" reveal fields */
  function applyOther(){
    var so=$('#sector').value==='Other / not listed';
    $('#sector-o').hidden=!so;$('#sector_other').required=so;
    var co=$('input[name="countries[]"][value=Other]').checked;
    $('#country-o').hidden=!co;$('#country_other').required=co;
  }

  /* checkbox groups need at least one ticked */
  function groups(){
    $$('[data-group]').forEach(function(g){
      var boxes=$$('input[type=checkbox]',g),any=boxes.some(function(b){return b.checked});
      boxes.forEach(function(b,i){b.setCustomValidity(!any&&i===0?'Please choose at least one option.':'')});
    });
  }

  /* section tick marks in the side navigation */
  function progress(){
    $$('.ob-sec').forEach(function(sec){
      var els=$$('input,select,textarea',sec).filter(function(el){return !el.disabled&&el.type!=='hidden'&&!el.readOnly});
      var hasReq=els.some(function(el){return el.required});
      var ok=hasReq?els.every(function(el){return el.checkValidity()}):els.some(function(el){return el.checked});
      var a=$('.ob-nav a[data-s='+sec.id+']');if(a)a.classList.toggle('done',ok);
    });
  }
  function refresh(){applyEntity();applyOther();groups();progress()}
  __S.on(f, 'input',refresh);__S.on(f, 'change',refresh);
  refresh();

  /* submit */
  var st=$('#ob-status'),btn=$('#ob-submit');
  function say(t,err){st.textContent=t;st.className='status'+(err?' err':'')}
  if(/[?&]error=1/.test(location.search))say('Your form could not be submitted. Please check the fields and try again, or email info@tshusumetso.com.',true);
  __S.on(f, 'submit',function(e){
    refresh();
    if(!f.checkValidity()){e.preventDefault();f.reportValidity();say('Please complete the highlighted fields.',true);return}
        e.preventDefault();
    btn.disabled=true;var old=btn.textContent;btn.textContent='Submitting...';say('');
    __S.submit(new FormData(f))
      .then(function(x){
        if(x.ok){__S.done(x.j.ref)}
        else{say((x.j&&x.j.message)||'Sorry, something went wrong. Please email info@tshusumetso.com.',true);btn.disabled=false;btn.textContent=old}
      })
      .catch(function(){say('Network error. Please try again or email info@tshusumetso.com.',true);btn.disabled=false;btn.textContent=old});
  });
}
