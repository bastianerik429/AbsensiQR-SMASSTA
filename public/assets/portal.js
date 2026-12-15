const sidebar = document.querySelector('aside');
const toggle = document.querySelector('#toggle');
function setMenu(open) {
    sidebar.classList.toggle('expanded', open);
    toggle.setAttribute('aria-expanded', String(open));
}
toggle.addEventListener('click', () => setMenu(!sidebar.classList.contains('expanded')));
document.querySelectorAll('nav a').forEach(link => link.addEventListener('click', () => setMenu(false)));
document.querySelectorAll('[data-panel]').forEach(button => {
    button.addEventListener('click', () => document.getElementById(button.dataset.panel).showModal());
});
function highlightSection() {
    if (location.pathname !== '/') return;
    const links = document.querySelectorAll('nav a[href^="/#"], nav a[href="/"]');
    links.forEach(link => link.removeAttribute('aria-current'));
    const selected = Array.from(links).find(link => link.hash === location.hash);
    (selected || links[0]).setAttribute('aria-current','page');
    if (location.hash === '#cek') document.querySelector('#cek input[name=name]').focus({preventScroll:true});
}
window.addEventListener('hashchange',highlightSection);
highlightSection();
const clock = new Intl.DateTimeFormat('id-ID', {timeZone:'Asia/Makassar',timeStyle:'medium',dateStyle:'medium'});
function showTime() {
    document.querySelector('#local-time').textContent = clock.format(new Date());
}
showTime();
setInterval(showTime,1000);
