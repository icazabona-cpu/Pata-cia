const botaoMenu = document.querySelector('.menu-btn');
const menu = document.querySelector('.menu');

if (botaoMenu && menu) {
  botaoMenu.addEventListener('click', () => {
    const aberto = menu.classList.toggle('aberto');
    botaoMenu.setAttribute('aria-expanded', aberto ? 'true' : 'false');
  });
}

const chat = document.getElementById('chat');
if (chat) {
  chat.scrollTop = chat.scrollHeight;
}
