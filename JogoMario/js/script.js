// @ts-nocheck
document.addEventListener('DOMContentLoaded', () => {
  const mario = document.querySelector('.mario');
  const pipe = document.querySelector('.pipe');

  if (!mario || !pipe) {
    console.warn('Elemento .mario ou .pipe não encontrado — verifique seu HTML.');
    return;
  }

  const jump = () => {
    mario.classList.add('jump');

    setTimeout(() => {
      mario.classList.remove('jump');
    }, 500);
  };

  const loop = setInterval(() => {
    const pipePosition = pipe.offsetLeft;
    const marioPosition = +window
      .getComputedStyle(mario)
      .bottom.replace('px', '');

    // Se o Mario encostar no cano verde
    if (pipePosition < 120 && pipePosition > 0 && marioPosition < 80) {
      // Parar a animação do cano
      pipe.style.animation = 'none';
      pipe.style.left = `${pipePosition}px`;

      // Parar o Mario
      mario.style.animation = 'none';
      mario.style.bottom = `${marioPosition}px`;

      // Trocar imagem do Mario para "game over"
      mario.src = './images/game-over.png';
      mario.style.width = '75px';
      mario.style.marginLeft = '50px';

      // Parar o loop do jogo
      clearInterval(loop);

    document.addEventListener('keydown', (event) => {
    if (event.code === 'Space') {
        location.reload(); // recarrega a página
    }
    });

    }
  }, 10);

  document.addEventListener('keydown', jump);

});
