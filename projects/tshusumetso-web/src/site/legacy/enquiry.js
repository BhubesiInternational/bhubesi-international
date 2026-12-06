/* eslint-disable */
// The enquiry form handler from the original main.js, split out so the home page and the contact page share it.
// It posts through __S.submit (the submitEnquiry server function) instead of /contact.php.
export default function mount(__S) {
  /* ---------- form ---------- */
  const f=document.getElementById('enquiry');
  if(f&&window.fetch){
    const st=document.getElementById('status'),btn=f.querySelector('button[type=submit]');
    const say=(t,err)=>{st.textContent=t;st.className='status'+(err?' err':'')};
    __S.on(f, 'submit',e=>{
      e.preventDefault();
      if(!f.reportValidity())return;
      btn.disabled=true;const old=btn.textContent;btn.textContent='Sending...';
      __S.submit(new FormData(f))
        .then(x=>{if(x.ok){say(x.j.message||'Thank you. We will be in touch shortly.');f.reset()}else say((x.j&&x.j.message)||'Sorry, something went wrong. Please email info@tshusumetso.com.',true)})
        .catch(()=>say('Network error. Please email info@tshusumetso.com.',true))
        .then(()=>{btn.disabled=false;btn.textContent=old});
    });
  }
}
