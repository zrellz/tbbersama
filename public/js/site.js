
const bar=document.getElementById('bar'),up=document.getElementById('up'),links=[...document.querySelectorAll('nav a')];
function onScroll(){const d=document.documentElement,max=d.scrollHeight-innerHeight,end=scrollY>=max-2;
bar.style.transform=`scaleX(${max>0?scrollY/max:0})`;up.hidden=scrollY<500;
let cur;links.forEach(a=>{const t=document.querySelector(a.getAttribute('href'));if(t&&(end||t.getBoundingClientRect().top<innerHeight*.4))cur=a});
links.forEach(a=>a.classList.toggle('on',a===cur))}
addEventListener('scroll',onScroll,{passive:true});onScroll();
up.onclick=()=>scrollTo({top:0});
if('IntersectionObserver'in window){const io=new IntersectionObserver(es=>es.forEach(e=>e.target.classList.toggle('in',e.isIntersecting)),{threshold:0,rootMargin:'-14% 0px -14% 0px'});
document.querySelectorAll('.hero div,.hero>img,.stripe,section h2,#about .two>div:first-child p,#services .w>p,#support .w>p,.q,.three>div,li,.proj img,form').forEach(el=>{el.classList.add('rv');io.observe(el)})}
