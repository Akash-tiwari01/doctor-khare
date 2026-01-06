
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      576: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 4 }
    }
  });


  var swiper = new Swiper(".myRewardSwiper", {
    slidesPerView: 1,
    spaceBetween: 10,
    loop: true,
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
        576: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 3 },
    }
  });

  var swiper = new Swiper(".myawardSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay:{
        delay:4000,
        disableOnInteraction:false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      576: { slidesPerView: 1 },   // mobile
      768: { slidesPerView: 2 },   // tablets
      992: { slidesPerView: 3 }    // desktops
    }
  });


  var newsSwiper = new Swiper(".news-swiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay:{
        delay:4000,
        disableOnInteraction:false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    
    breakpoints: {
      576: { slidesPerView: 1 },   // mobile
      768: { slidesPerView: 2 },   // tablets
      992: { slidesPerView: 3 }    // desktops
    }
  });

  var swiper = new Swiper(".mysocialSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay:{
        delay:4000,
        disableOnInteraction:false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      576: { slidesPerView: 1 },   // mobile
      768: { slidesPerView: 2 },   // tablets
      992: { slidesPerView: 3 }    // desktops
    }
  });