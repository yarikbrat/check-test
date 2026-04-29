import "./editor.css";
import "swiper/css";
import "swiper/css/pagination";
import domReady from "@wordpress/dom-ready";

let swiperModules = null;

const getSwiperModules = () => {
    if (swiperModules) return Promise.resolve(swiperModules);
    return Promise.all([
        import("swiper"),
        import("swiper/modules"),
    ]).then(([{ default: Swiper }, { Pagination }]) => {
        swiperModules = { Swiper, Pagination };
        return swiperModules;
    });
};

const countSlides = (container) =>
    container.querySelectorAll(".wp-block-baseline-text-carousel-slide").length;

const initSlider = (container) => {
    if (!document.contains(container)) return;
    if (!container.querySelector(".block-editor-block-list__layout")) return;

    getSwiperModules().then(({ Swiper, Pagination }) => {
        if (!document.contains(container)) return;
        if (!container.querySelector(".block-editor-block-list__layout")) return;

        if (container.swiper) {
            container.swiper.destroy(true, true);
        }

        const wrapper = container.closest(".text-slider-wrapper");
        const desktopSlides = parseInt(wrapper?.dataset.desktopSlides || "4", 10);
        const slideCount = countSlides(container);
        const desktopPerPage = Math.min(Math.max(1, desktopSlides), slideCount || 1);

        new Swiper(container, {
            modules: [Pagination],
            slidesPerView: desktopPerPage,
            spaceBetween: 12,
            // Disable interaction so block selection works normally in the editor
            allowTouchMove: false,
            simulateTouch: false,
            touchStartPreventDefault: false,
            preventClicks: false,
            preventClicksPropagation: false,
            pagination: {
                el: container.querySelector(".swiper-pagination"),
                clickable: false,
            },
            breakpoints: {
                768: {
                    slidesPerView: Math.min(2, slideCount),
                },
            },
            wrapperClass: "block-editor-block-list__layout",
            slideClass: "wp-block-baseline-text-carousel-slide",
        });
    });
};

const reinitTimers = new WeakMap();

const scheduleInit = (container, delay = 200) => {
    if (reinitTimers.has(container)) clearTimeout(reinitTimers.get(container));
    reinitTimers.set(
        container,
        setTimeout(() => {
            reinitTimers.delete(container);
            initSlider(container);
        }, delay)
    );
};

const observeContainer = (container) => {
    let lastCount = -1;

    const observer = new MutationObserver(() => {
        const newCount = countSlides(container);
        if (newCount !== lastCount) {
            lastCount = newCount;
            scheduleInit(container);
        }
    });

    observer.observe(container, { childList: true, subtree: true });

    const initial = countSlides(container);
    if (initial > 0) {
        lastCount = initial;
        scheduleInit(container, 50);
    }
};

const setupEditorObserver = () => {
    const seen = new WeakSet();

    const tryPickupSliders = () => {
        document.querySelectorAll(".text-slider.swiper").forEach((el) => {
            if (!seen.has(el)) {
                seen.add(el);
                observeContainer(el);
            }
        });
    };

    const rootObserver = new MutationObserver(tryPickupSliders);
    rootObserver.observe(document.querySelector("#editor") || document.body, {
        childList: true,
        subtree: true,
    });

    tryPickupSliders();
};

domReady(() => {
    setupEditorObserver();
});
