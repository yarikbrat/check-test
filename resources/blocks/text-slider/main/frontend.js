import "./frontend.css";

let swiperModules = null;

const getSwiperModules = () => {
    if (swiperModules) return Promise.resolve(swiperModules);
    return Promise.all([
        import(/* webpackChunkName: "swiper-text-slider" */ "swiper"),
        import(/* webpackChunkName: "swiper-text-slider" */ "swiper/modules"),
        import(/* webpackChunkName: "swiper-text-slider" */ "swiper/css"),
        import(/* webpackChunkName: "swiper-text-slider" */ "swiper/css/pagination"),
    ]).then(([{ default: Swiper }, { Pagination }]) => {
        swiperModules = { Swiper, Pagination };
        return swiperModules;
    });
};

const initContainer = (container) => {
    getSwiperModules()
        .then(({ Swiper, Pagination }) => {
            if (container.swiper) return;

            const wrapper = container.closest(".text-slider-wrapper");
            const desktopSlides = parseInt(wrapper?.dataset.desktopSlides || "4", 10);
            const slideCount = container.querySelectorAll(".swiper-slide").length;
            const desktopPerPage = Math.min(Math.max(1, desktopSlides), slideCount || 1);

            new Swiper(container, {
                modules: [Pagination],
                slidesPerView: slideCount > 1 ? 1.2 : 1,
                spaceBetween: 8,
                pagination: {
                    el: container.querySelector(".swiper-pagination"),
                    clickable: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: Math.min(2, slideCount),
                        spaceBetween: 12,
                    },
                    1024: {
                        slidesPerView: desktopPerPage,
                        spaceBetween: 12,
                    },
                },
            });
        })
        .catch((e) => console.error("Failed to load Swiper:", e));
};

const initTextSlider = () => {
    const containers = document.querySelectorAll(".text-slider.swiper");
    if (!containers.length) return;

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        obs.unobserve(entry.target);
                        initContainer(entry.target);
                    }
                });
            },
            { rootMargin: "200px" }
        );
        containers.forEach((container) => observer.observe(container));
    } else {
        containers.forEach(initContainer);
    }
};

document.addEventListener("DOMContentLoaded", () => {
    initTextSlider();
});
