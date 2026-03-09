 <div class="widthCT section-playlist">
     

     <div class="swiper swiper-video">
         <div class="swiper-wrapper border-start">
             <div class="swiper-slide">
                 <a
                     href="https://www.youtube.com/watch?v=IvUjjpDOsHo"
                     data-fancybox
                     class="video-link">
                     <div class="card ">
                         <div class="poster-wrapper">
                             <img
                                 src="https://i.pinimg.com/736x/ee/6e/80/ee6e80df53fbdd92d01045c04d84ece0.jpg"
                                 alt="Video poster"
                                 class="card-img-top"
                                 alt="..." />
                             <span class="des fs-4"><i class="fa-regular fa-circle-play"></i></span>
                         </div>

                         <div class="card-body">
                             <p class="card-text">
                                 Some quick example text to build on the card title and
                                 make up the bulk of the card’s content.
                             </p>
                         </div>
                     </div>
                 </a>
             </div>
             <div class="swiper-slide">
                 <a
                     href="https://youtu.be/PUdyuKaGQd4"
                     data-fancybox
                     class="video-link">
                     <div class="card">
                         <div class="poster-wrapper">
                             <img
                                 src="https://i.pinimg.com/736x/bf/28/38/bf2838050757325aef880f1b5a982f14.jpg"
                                 alt="Video poster"
                                 class="card-img-top"
                                 alt="..." />
                             <span class="des fs-4"><i class="fa-regular fa-circle-play"></i></span>
                         </div>

                         <div class="card-body">
                             <p class="card-text">
                                 Some quick example text to build on the card title and
                                 make up the bulk of the card’s content.
                             </p>
                         </div>
                     </div>
                 </a>
             </div>

             <div class="swiper-slide">
                 <a
                     href="https://youtu.be/PUdyuKaGQd4"
                     data-fancybox
                     class="video-link">
                     <div class="card">
                         <div class="poster-wrapper">
                             <img
                                 src="https://i.pinimg.com/736x/bf/28/38/bf2838050757325aef880f1b5a982f14.jpg"
                                 alt="Video poster"
                                 class="card-img-top"
                                 alt="..." />
                             <span class="des fs-4"><i class="fa-regular fa-circle-play"></i></span>
                         </div>

                         <div class="card-body">
                             <h5 class="card-title text-truncate">
                                 Yêu những khoảnh khắc
                             </h5>

                             <p class="card-text cart-truncate">
                                 Some quick example text to build on the card title and
                                 make up the bulk of the card’s content.
                             </p>
                         </div>
                     </div>
                 </a>
             </div>

             <div class="swiper-slide">
                 <a
                     href="https://youtu.be/PUdyuKaGQd4"
                     data-fancybox
                     class="video-link">
                     <div class="card">
                         <div class="poster-wrapper">
                             <img
                                 src="https://i.pinimg.com/736x/bf/28/38/bf2838050757325aef880f1b5a982f14.jpg"
                                 alt="Video poster"
                                 class="card-img-top"
                                 alt="..." />
                             <span class="des fs-4"><i class="fa-regular fa-circle-play"></i></span>
                         </div>

                         <div class="card-body">
                             <h5 class="card-title">Yêu những khoảnh khắc</h5>

                             <p class="card-text">
                                 Some quick example text to build on the card title and
                                 make up the bulk of the card’s content.
                             </p>
                         </div>
                     </div>
                 </a>
             </div>
             <div class="swiper-slide">
                 <a
                     href="https://youtu.be/PUdyuKaGQd4"
                     data-fancybox
                     class="video-link">
                     <div class="card">
                         <div class="poster-wrapper">
                             <img
                                 src="https://i.pinimg.com/736x/bf/28/38/bf2838050757325aef880f1b5a982f14.jpg"
                                 alt="Video poster"
                                 class="card-img-top"
                                 alt="..." />
                             <span class="des fs-4"><i class="fa-regular fa-circle-play"></i></span>
                         </div>

                         <div class="card-body">
                             <h5 class="card-title">Yêu những khoảnh khắc</h5>
                             <p class="card-text">
                                 Some quick example text to build on the card title and
                                 make up the bulk of the card’s content.
                             </p>
                         </div>
                     </div>
                 </a>
             </div>
         </div>
         <div class="swiper-pagination"></div>
     </div>
 </div>

 <script>
     document.addEventListener("DOMContentLoaded", function() {

         if (typeof Swiper === "undefined") {
             console.warn("Swiper not loaded");
             return;
         }

         const videoEl = document.querySelector(".swiper-video");

         if (videoEl) {

             const videoSwiper = new Swiper(".swiper-video", {

                 slidesPerView: 4,
                 slidesPerGroup: 3,
                 spaceBetween: 12,
                 speed: 600,

                 navigation: {
                     nextEl: ".swiper-video .swiper-button-next",
                     prevEl: ".swiper-video .swiper-button-prev",
                 },

                 pagination: {
                     el: ".swiper-video .swiper-pagination",
                     clickable: true,
                 },

                 breakpoints: {
                     320: {
                         slidesPerView: 1,
                         slidesPerGroup: 1,
                         spaceBetween: 15,
                     },
                     800: {
                         slidesPerView: 2,
                         slidesPerGroup: 2,
                         spaceBetween: 20,
                     },
                     1024: {
                         slidesPerView: 4,
                         slidesPerGroup: 3,
                         spaceBetween: 12,
                     },
                 },

                 observer: true,
                 observeParents: true,
                 resizeObserver: true,

             });

         }

     });
 </script>