const menuButton=document.querySelector('.menu-toggle');
const menu=document.querySelector('#site-nav');
const plus=document.querySelector('.plus');
const note=document.querySelector('.newsletter-note');
function setMenu(open){menu.hidden=!open;menuButton.setAttribute('aria-expanded',String(open));menuButton.textContent=open?'Close':'☰ Menu';}
function setNewsletter(open){note.hidden=!open;plus.setAttribute('aria-expanded',String(open));}
menuButton.addEventListener('click',()=>{setNewsletter(false);setMenu(menu.hidden);});
menu.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>setMenu(false)));
plus.addEventListener('click',()=>{setMenu(false);setNewsletter(note.hidden);});
document.addEventListener('click',e=>{if(!menu.contains(e.target)&&!menuButton.contains(e.target))setMenu(false);if(!note.contains(e.target)&&!plus.contains(e.target))setNewsletter(false);});
document.addEventListener('keydown',e=>{if(e.key==='Escape'){if(!menu.hidden){setMenu(false);menuButton.focus();}else if(!note.hidden){setNewsletter(false);plus.focus();}}});
