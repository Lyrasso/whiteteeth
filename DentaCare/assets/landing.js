(function(){
'use strict';
var doc=document, root=doc.documentElement;

/* ---------- Бургер-меню ---------- */
var nav=doc.getElementById('dn'), burger=doc.getElementById('dnBurger');
if(nav&&burger){
  var toggle=function(open){
    nav.classList.toggle('open',open);
    burger.setAttribute('aria-expanded',String(open));
    if(window.innerWidth<768) doc.body.classList.toggle('lock',open);
  };
  burger.addEventListener('click',function(){toggle(!nav.classList.contains('open'))});
  doc.getElementById('dnBackdrop').addEventListener('click',function(){toggle(false)});
  nav.querySelectorAll('.dn-panel a').forEach(function(a){a.addEventListener('click',function(){toggle(false)})});
  doc.addEventListener('keydown',function(e){if(e.key==='Escape')toggle(false)});
  window.addEventListener('resize',function(){if(window.innerWidth>=768)toggle(false)});
}

/* ---------- Появление блоков по очереди (IntersectionObserver) ---------- */
function staggeredReveal(){
  var groups=doc.querySelectorAll('[data-reveal]');
  if(!('IntersectionObserver' in window)){groups.forEach(function(g){g.classList.add('in')});return}
  var io=new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if(en.isIntersecting){en.target.classList.add('in');io.unobserve(en.target)}
    });
  },{threshold:.15,rootMargin:'0px 0px -6% 0px'});
  groups.forEach(function(g){
    g.querySelectorAll('.rv').forEach(function(el,i){el.style.setProperty('--i',i)});
    io.observe(g);
  });
}

/* ---------- Мозаика: общая картинка режется на карточки ---------- */
function maskMosaics(){
  var grids=doc.querySelectorAll('.mosaic');
  if(!grids.length) return;
  var img=new Image(), ratio=0;
  function layout(){
    if(!ratio) return;
    grids.forEach(function(grid){
      var gw=grid.clientWidth, gh=grid.clientHeight; if(!gw||!gh) return;
      // «cover» для всей сетки: картинка растягивается на сетку целиком
      var scale=Math.max(gw/img.naturalWidth,gh/img.naturalHeight);
      var iw=img.naturalWidth*scale, ih=img.naturalHeight*scale;
      var ox=(gw-iw)/2, oy=(gh-ih)/2;
      grid.querySelectorAll('.mask').forEach(function(card){
        // offsetLeft/Top не зависят от transform анимации появления
        card.style.backgroundSize=iw+'px '+ih+'px';
        card.style.backgroundPosition=(ox-card.offsetLeft)+'px '+(oy-card.offsetTop)+'px';
      });
    });
  }
  img.onload=function(){ratio=img.naturalWidth/img.naturalHeight;layout()};
  img.src='assets/mosaic.svg';
  if('ResizeObserver' in window){
    var ro=new ResizeObserver(layout);
    grids.forEach(function(g){ro.observe(g)});
  }else window.addEventListener('resize',layout);
}

/* ---------- Заставка 0→100 ---------- */
function splash(done){
  var el=doc.getElementById('splash');
  var seen=false; try{seen=sessionStorage.getItem('dc-splash')==='1'}catch(e){}
  if(!el||seen){if(el)el.remove();doc.body.classList.remove('lock');return done()}
  var num=el.querySelector('b'), n=0;
  var t=setInterval(function(){            // 100 шагов × 20 мс = 2000 мс
    n++; num.textContent=n;
    if(n>=100){
      clearInterval(t);
      try{sessionStorage.setItem('dc-splash','1')}catch(e){}
      el.classList.add('out');             // fade 700 мс
      doc.body.classList.remove('lock');
      done();
      setTimeout(function(){el.remove()},700);
    }
  },20);
}

maskMosaics();
splash(staggeredReveal);
})();
