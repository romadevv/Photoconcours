
  const imageGrande = document.getElementById('imageGrande');
  const overlay = document.getElementById('overlay');
  const imgs = document.querySelectorAll('section img');

  imgs.forEach(img => {
    img.addEventListener('click', () => {
      imageGrande.src = img.src;
      overlay.style.visibility = 'visible';
    });
  });

  overlay.addEventListener('click', () => {
    overlay.style.visibility = 'hidden';
  });
