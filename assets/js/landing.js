(function(){
  var header=document.querySelector('.landing-header');
  var toggle=document.querySelector('.mobile-menu-toggle');
  if(toggle&&header){toggle.addEventListener('click',function(){var open=header.classList.toggle('menu-open');toggle.setAttribute('aria-expanded',open?'true':'false');toggle.setAttribute('aria-label',open?'Close navigation':'Open navigation');});header.querySelectorAll('.landing-nav a').forEach(function(a){a.addEventListener('click',function(){header.classList.remove('menu-open');toggle.setAttribute('aria-expanded','false');});});}
  var items=document.querySelectorAll('.reveal');
  if('IntersectionObserver' in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){var observer=new IntersectionObserver(function(entries){entries.forEach(function(entry){if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}});},{threshold:.12,rootMargin:'0px 0px -35px 0px'});items.forEach(function(item){observer.observe(item);});}else{items.forEach(function(item){item.classList.add('is-visible');});}
})();
