import "./editor.css";
import "swiper/css";
import "swiper/css/navigation";
import domReady from "@wordpress/dom-ready";
import { addFilter } from "@wordpress/hooks";
import { createHigherOrderComponent } from "@wordpress/compose";
import { Fragment } from "@wordpress/element";

let swiperModules = null;

const getSwiperModules = () => {
    if (swiperModules) return Promise.resolve(swiperModules);
    return Promise.all([
        import(/* webpackChunkName: "swiper-testimonials" */ "swiper"),
        import(/* webpackChunkName: "swiper-testimonials" */ "swiper/modules"),
    ]).then(([{ default: Swiper }, { Navigation }]) => {
        swiperModules = { Swiper, Navigation };
        return swiperModules;
    });
};

const countSlides = (container) =>
    container.querySelectorAll(
        ".wp-block-baseline-testimonials-slide"
    ).length;

const initSlider = (container) => {
    if (!document.contains(container)) return;
    if (!container.querySelector(".block-editor-block-list__layout")) return;

    getSwiperModules().then(({ Swiper, Navigation }) => {
        if (!document.contains(container)) return;
        if (!container.querySelector(".block-editor-block-list__layout")) return;

        if (container.swiper) {
            container.swiper.destroy(true, true);
        }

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
            allowTouchMove: false,
            simulateTouch: false,
            touchStartPreventDefault: false,
            preventClicks: false,
            preventClicksPropagation: false,
            breakpoints: {
                1025: { spaceBetween: 0 },
            },
            navigation: {
                nextEl: nextButton,
                prevEl: prevButton,
            },
            wrapperClass: "block-editor-block-list__layout",
            slideClass: "wp-block-baseline-testimonials-slide",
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
    // Start with -1 so first countSlides result (even 0) always triggers init
    let lastCount = -1;

    const observer = new MutationObserver(() => {
        // countSlides only counts .wp-block-baseline-testimonials-slide nodes.
        // Swiper never adds/removes those — only Gutenberg does.
        // So this check filters out all Swiper-caused mutations for free.
        const newCount = countSlides(container);
        if (newCount !== lastCount) {
            lastCount = newCount;
            scheduleInit(container);
        }
    });

    // Watch entire subtree: handles both layout appearing late and slides added later
    observer.observe(container, { childList: true, subtree: true });

    // Trigger initial check
    const initial = countSlides(container);
    if (initial > 0) {
        lastCount = initial;
        scheduleInit(container, 50);
    }
};

const setupEditorObserver = () => {
    const seen = new WeakSet();

    const tryPickupSliders = () => {
        document.querySelectorAll(".testimonials-slider").forEach((el) => {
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

// Add swiper-slide class to testimonials-slide blocks via HOC
const withSwiperClass = createHigherOrderComponent(
    (BlockListBlock) => (props) => {
        if (props.name !== "baseline/testimonials-slide") {
            return <BlockListBlock {...props} />;
        }
        const extraClass = [props.className, "swiper-slide"]
            .filter(Boolean)
            .join(" ");
        return (
            <Fragment>
                <BlockListBlock {...props} className={extraClass} />
            </Fragment>
        );
    },
    "withSwiperClass"
);

addFilter(
    "editor.BlockListBlock",
    "baseline/testimonials-slide/swiper-class",
    withSwiperClass
);

domReady(() => {
    setupEditorObserver();
});
