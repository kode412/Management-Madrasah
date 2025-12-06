(function(){
  var body=document.body;
  function add(c){ body.classList.add(c); }
  function rem(c){ body.classList.remove(c); }
  add('fade-enter');
  requestAnimationFrame(function(){
    add('fade-enter-active');
    setTimeout(function(){ rem('fade-enter'); rem('fade-enter-active'); }, 450);
  });
  function isLocal(href){
    try{ var u=new URL(href, location.href); return u.origin===location.origin; }
    catch(e){ return false; }
  }
  document.addEventListener('click', function(e){
    var a=e.target.closest('a');
    if(!a) return;
    if(a.target==='_blank') return;
    var href=a.getAttribute('href')||'';
    if(href.startsWith('#')) return;
    if(!isLocal(href)) return;
    e.preventDefault();
    add('fade-exit');
    requestAnimationFrame(function(){
      add('fade-exit-active');
      setTimeout(function(){ location.href=a.href; }, 260);
    });
  }, true);
  if(location.hash){
    var el=document.querySelector(location.hash);
    if(el){
      el.classList.add('section-highlight');
      setTimeout(function(){ el.classList.remove('section-highlight'); }, 1200);
    }
  }
})();