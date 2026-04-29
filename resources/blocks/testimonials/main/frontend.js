import "./frontend.css";

let swiperModules = null;

const getSwiperModules = () => {
    if (swiperModules) return Promise.resolve(swiperModules);
    return Promise.all([
        import(/* webpackChunkName: "swiper-frontend" */ "swiper"),
        import(/* webpackChunkName: "swiper-frontend" */ "swiper/modules"),
        import(/* webpackChunkName: "swiper-frontend" */ "swiper/css"),
        import(
            /* webpackChunkName: "swiper-frontend" */ "swiper/css/navigation"
        ),
    ]).then(([{ default: Swiper }, { Navigation }]) => {
        swiperModules = { Swiper, Navigation };
        return swiperModules;
    });
};

const initContainer = (container) => {
    getSwiperModules()
        .then(({ Swiper, Navigation }) => {
            if (container.swiper) return;

            const wrapper = container.closest(".testimonials");
            const nextButton = wrapper?.querySelector(
                ".testimonials-slider-button-next"
            );
            const prevButton = wrapper?.querySelector(
                ".testimonials-slider-button-prev"
            );

            new Swiper(container, {
                modules: [Navigation],
                slidesPerView: 1,
                spaceBetween: 20,
                breakpoints: {
                    1025: { spaceBetween: 0 },
                },
                navigation: {
                    nextEl: nextButton,
                    prevEl: prevButton,
                },
            });
        })
        // eslint-disable-next-line no-console
        .catch((e) => console.error("Failed to load Swiper:", e));
};

const initTestimonialsSlider = () => {
    const containers = document.querySelectorAll(".testimonials-slider");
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
    initTestimonialsSlider();
});
