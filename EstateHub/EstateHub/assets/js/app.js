document.addEventListener('mousemove',e=>{
  document.querySelectorAll('.tilt-card').forEach(el=>{
    const r=el.getBoundingClientRect();
    const x=e.clientX-r.left;
    const y=e.clientY-r.top;
    const cx=r.width/2;
    const cy=r.height/2;
    const rx=((y-cy)/cy)*4;
    const ry=-((x-cx)/cx)*4;
    el.style.transform=`perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg)`;
  });
});
document.querySelectorAll('.tilt-card').forEach(el=>{
  el.addEventListener('mouseleave',()=>{el.style.transform='';});
});
window.addEventListener('scroll',()=>{
  const s=window.scrollY;
  document.querySelectorAll('[data-parallax]').forEach(el=>{
    const sp=parseFloat(el.getAttribute('data-parallax'))||0.2;
    el.style.transform=`translateY(${s*sp}px)`;
  });
});
