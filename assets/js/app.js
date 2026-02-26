const slides = [...document.querySelectorAll('.slide')];
let slideIndex = 0;
if (slides.length > 1) {
  setInterval(() => {
    slides[slideIndex].classList.remove('active');
    slideIndex = (slideIndex + 1) % slides.length;
    slides[slideIndex].classList.add('active');
  }, 3500);
}

document.querySelectorAll('[data-modal]').forEach((btn) => {
  btn.addEventListener('click', () => {
    const modal = document.getElementById(btn.dataset.modal);
    if (modal) {
      modal.style.display = 'block';
      document.getElementById('tapSound')?.play().catch(() => {});
    }
  });
});

document.querySelectorAll('.close-modal').forEach((btn) => {
  btn.addEventListener('click', () => btn.closest('.modal').style.display = 'none');
});

setInterval(() => {
  document.querySelectorAll('.countdown').forEach((el) => {
    let seconds = parseInt(el.dataset.seconds || '0', 10);
    if (seconds > 0) {
      seconds -= 1;
      el.dataset.seconds = String(seconds);
      const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
      const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
      const s = String(seconds % 60).padStart(2, '0');
      el.textContent = `${h}:${m}:${s}`;
    }
  });
}, 1000);

setInterval(() => {
  const chat = document.querySelector('[data-live-chat]');
  if (!chat) return;
  const msg = document.createElement('p');
  msg.innerHTML = `<strong>Sistem</strong>: Güncel online oyuncu akışı ${new Date().toLocaleTimeString('tr-TR')}`;
  chat.prepend(msg);
  if (chat.children.length > 8) chat.removeChild(chat.lastElementChild);
}, 8000);
