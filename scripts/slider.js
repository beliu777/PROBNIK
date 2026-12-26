document.addEventListener('DOMContentLoaded', function () {
  const slides = document.querySelectorAll('.slider img');
  if (!slides.length) return;
  let i = 0;
  function show(n) {
    slides.forEach(s => s.classList.remove('active'));
    i = (n + slides.length) % slides.length;
    slides[i].classList.add('active');
  }
  show(0);
  const timer = setInterval(() => show(i + 1), 4000);
  const prev = document.querySelector('.slider .prev');
  const next = document.querySelector('.slider .next');
  if (prev) prev.onclick = () => { clearInterval(timer); show(i - 1); };
  if (next) next.onclick = () => { clearInterval(timer); show(i + 1); };
});