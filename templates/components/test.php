<div class="swiper swiper-highlight">
    <div class="swiper-wrapper list-concept-menu combo-menu">

        <!-- Slide 1 -->
        <div class="swiper-slide"
            data-name="Concept 1"
            data-src="#concept_1">

            <div class="card boder-card hover-room-image">
                <a href="javascript:;" class="room-link">

                    <div class="room-image">
                        <img src="https://via.placeholder.com/600x400"
                            class="card-img-top text-truncate"
                            alt="Concept 1" />
                    </div>

                    <div class="card-body">
                        <h5 class="card-title titl-700">
                            Concept 1
                        </h5>

                        <span class="sub-title titl-300">Studio</span>
                    </div>

                </a>
            </div>
        </div>
    </div>

    <div class="swiper-pagination"></div>
</div>

<div class="swiper-button-next">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6.99997 23C7.26516 23 7.51948 22.8946 7.70697 22.707L17.707 12.707C17.8944 12.5195 17.9998 12.2652 17.9998 12C17.9998 11.7349 17.8944 11.4806 17.707 11.293L7.70697 1.29304C7.51837 1.11088 7.26577 1.01009 7.00357 1.01237C6.74137 1.01465 6.49056 1.11981 6.30515 1.30522C6.11974 1.49063 6.01457 1.74144 6.01229 2.00364C6.01002 2.26584 6.11081 2.51844 6.29297 2.70704L15.586 12L6.29297 21.293C6.15316 21.4329 6.05795 21.6111 6.01939 21.805C5.98082 21.999 6.00062 22.2 6.07629 22.3827C6.15196 22.5654 6.2801 22.7216 6.44451 22.8314C6.60892 22.9413 6.80222 23 6.99997 23Z" fill="white" />
    </svg>
</div>
<div class="swiper-button-prev">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M17 23C16.7348 23 16.4805 22.8946 16.293 22.707L6.293 12.707C6.10553 12.5195 6.00021 12.2652 6.00021 12C6.00021 11.7349 6.10553 11.4806 6.293 11.293L16.293 1.29304C16.4816 1.11088 16.7342 1.01009 16.9964 1.01237C17.2586 1.01465 17.5094 1.11981 17.6948 1.30522C17.8802 1.49063 17.9854 1.74144 17.9877 2.00364C17.99 2.26584 17.8892 2.51844 17.707 2.70704L8.414 12L17.707 21.293C17.8468 21.4329 17.942 21.6111 17.9806 21.805C18.0192 21.999 17.9993 22.2 17.9237 22.3827C17.848 22.5654 17.7199 22.7216 17.5555 22.8314C17.391 22.9413 17.1978 23 17 23Z" fill="white" />
    </svg>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        if (typeof Swiper === "undefined") return;

        /* =========================
           SWIPER PREVIEW
        ========================== */
        const previewElement = document.querySelector(".swiper-highlight");

        if (previewElement) {
            const previewSwiper = new Swiper(".swiper-highlight", {

                slidesPerView: 4,
                slidesPerGroup: 4,
                spaceBetween: 25,
                speed: 600,

                navigation: {
                    nextEl: ".swiper-preview .swiper-button-next",
                    prevEl: ".swiper-preview .swiper-button-prev",
                },

                breakpoints: {
                    0: {
                        slidesPerView: 1,
                        slidesPerGroup: 1,
                        spaceBetween: 15,
                    },
                    1024: {
                        slidesPerView: 4,
                        slidesPerGroup: 4,
                        spaceBetween: 25,
                    }
                }
            });
        }

        const highlightElement = document.querySelector(".swiper-preview");

        if (highlightElement) {
            const highlightSwiper = new Swiper(".swiper-preview", {
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: true,
                },

                slidesPerView: 1,
                slidesPerGroup: 1,
                speed: 600,

                pagination: {
                    el: ".paginationBox .swiper-pagination",
                    type: "fraction",
                    clickable: true,
                }
            });
        }

    });
</script>