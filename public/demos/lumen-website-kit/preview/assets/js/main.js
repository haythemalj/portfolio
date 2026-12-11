// Mobile menu: shows the links when the round button is tapped.
document.querySelectorAll('.menu-toggle').forEach(function(btn){
  btn.addEventListener('click',function(){
    var links=document.querySelector('.nav-links');
    var open=links.style.display==='flex';
    links.style.cssText=open?'':'display:flex;position:absolute;top:70px;left:0;right:0;flex-direction:column;gap:18px;padding:24px 22px;background:#F6F1EA;border-bottom:1px solid #E2D8CB';
  });
});
