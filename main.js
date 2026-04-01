// main.js - Funcionalidad principal para WARNMEX

// Menú hamburguesa

const menuToggle = document.querySelector('.menu-toggle');

const navLinks = document.querySelector('.nav-links');



if (menuToggle && navLinks) {

  menuToggle.addEventListener('click', (e) => {

    e.stopPropagation();

    navLinks.classList.toggle('active');

  });



  // Cerrar menú al hacer clic en un enlace

  const links = navLinks.querySelectorAll('a');

  links.forEach(link => {

    link.addEventListener('click', () => {

      navLinks.classList.remove('active');

    });

  });



  // Cerrar menú al hacer clic fuera

  document.addEventListener('click', (event) => {

    const nav = document.querySelector('.nav');

    if (nav && !nav.contains(event.target) && navLinks.classList.contains('active')) {

      navLinks.classList.remove('active');

    }

  });

}



// Carrusel Swiper

window.addEventListener('DOMContentLoaded', function() {

  if (window.Swiper) {

    new Swiper('.swiper', {

      loop: true,

      direction: 'horizontal',

      slidesPerView: 1,

      spaceBetween: 0,

      navigation: {

        nextEl: '.swiper-button-next',

        prevEl: '.swiper-button-prev',

      },

      pagination: {

        el: '.swiper-pagination',

        clickable: true,

      },

    });

  }

});

