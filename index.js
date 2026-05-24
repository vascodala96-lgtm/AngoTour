
// Carregar navbar
fetch("menubar.html")
  .then(res => res.text())
  .then(data => {
    document.getElementById("navbar").innerHTML = data;

    // Ativar link atual
    const links = document.querySelectorAll(".menu a");
    links.forEach(link => {
      if (link.href === window.location.href) {
        link.classList.add("active");
      }
      link.addEventListener("click", () => {
        const menu = document.querySelector(".menu");
        const hamburger = document.querySelector(".hamburger");
        if (menu) menu.classList.remove("active");
        if (hamburger) hamburger.classList.remove("open");
      });
    });

    const hamburger = document.querySelector(".hamburger");
    const menu = document.querySelector(".menu");
    if (hamburger && menu) {
      hamburger.addEventListener("click", () => {
        menu.classList.toggle("active");
        hamburger.classList.toggle("open");
      });
    }
  });

function initCarousel() {
  const wrappers = document.querySelectorAll('.carousel-wrapper');
  wrappers.forEach(wrapper => {
    const carousel = wrapper.querySelector('.carrossel');
    const prev = wrapper.querySelector('.carousel-button.prev');
    const next = wrapper.querySelector('.carousel-button.next');
    if (!carousel || !prev || !next) return;

    const scrollAmount = () => Math.round(wrapper.clientWidth * 0.8);

    prev.addEventListener('click', () => {
      carousel.scrollBy({ left: -scrollAmount(), behavior: 'smooth' });
    });

    next.addEventListener('click', () => {
      carousel.scrollBy({ left: scrollAmount(), behavior: 'smooth' });
    });
  });
}

document.addEventListener('DOMContentLoaded', initCarousel);

/*
<div class="card-img">
            <img src="imagem/serra da leba.jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>
        
        
        <div class="card-img">
            <img src="imagem/paisagem.webp" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/epic_sana/epic-luanda.jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/luanda1.jfif" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/epic_sana/epic.jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/baiafarta.jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/epic_sana/epic-sana-luanda-hotel (2).jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>

        <div class="card-img">
            <img src="imagem/epic_sana/epic-sana-luanda-hotel (3).jpg" alt="">
            <div class="destino-info">
            <h3>Luanda</h3> 
            <p>A capital vibrante à beira-mar</p>
        </div>
        </div>
    </div>
*/