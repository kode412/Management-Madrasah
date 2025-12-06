
(function(){
  // AOS init
  if (window.AOS) AOS.init({ duration: 650, once: true, offset: 80 });

  // Theme toggle (light/dark) using :root class
  var root = document.documentElement;
  var toggle = document.getElementById('themeToggle');
  var saved = localStorage.getItem('theme');
  if(saved === 'dark'){ root.classList.add('dark'); }
  function applyLabel(){
    if(!toggle) return;
    var dark = root.classList.contains('dark');
    toggle.innerHTML = (dark ? '<i class="bi bi-sun"></i> Mode Terang' : '<i class="bi bi-moon-stars"></i> Mode Gelap');
  }
  applyLabel();
  if(toggle){
    toggle.addEventListener('click', function(){
      root.classList.toggle('dark');
      localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
      applyLabel();
    });
  }

  // Smooth scroll for same-page anchors
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    a.addEventListener('click', function(e){
      var target = document.querySelector(this.getAttribute('href'));
      if(target){
        e.preventDefault();
        target.scrollIntoView({behavior: 'smooth', block: 'start'});
      }
    });
  });
})();
