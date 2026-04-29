import './frontend.scss';

let swiperModules = null;

const getSwiperModules = () => {
	if (swiperModules) return Promise.resolve(swiperModules);
	return Promise.all([
		import(/* webpackChunkName: "swiper-text-slider" */ 'swiper'),
		import(/* webpackChunkName: "swiper-text-slider" */ 'swiper/modules'),
		import(/* webpackChunkName: "swiper-text-slider" */ 'swiper/css'),
		import(/* webpackChunkName: "swiper-text-slider" */ 'swiper/css/pagination'),
	]).then(([{ default: Swiper }, { Pagination }]) => {
		swiperModules = { Swiper, Pagination };
		return swiperModules;
	});
};

function initTextSlider({ Swiper, Pagination }) {
	const sliders = document.querySelectorAll('.text-slider.swiper');
	if (!sliders.length) return;

	sliders.forEach((sliderEl) => {
		if (sliderEl.swiper) return;

		const wrapperEl = sliderEl.closest('.text-slider-wrapper');
		const desktopSlides = Number.parseInt(wrapperEl?.dataset.desktopSlides || '', 10);
		const slideCount = sliderEl.querySelectorAll('.text-slider__slide').length;
		if (!slideCount) return;

		const desktopPerPageBase = Number.isFinite(desktopSlides) && desktopSlides > 0 ? desktopSlides : 4;
		const desktopPerPage = Math.min(desktopPerPageBase, slideCount);

		new Swiper(sliderEl, {
			modules: [Pagination],
			wrapperClass: 'text-slider__list',
			slideClass: 'text-slider__slide',
			slidesPerView: slideCount > 1 ? 1.6 : 1,
			spaceBetween: 8,
			allowTouchMove: slideCount > 1,
			pagination: {
				el: sliderEl.querySelector('.swiper-pagination'),
				clickable: true,
				enabled: slideCount > 1,
			},
			breakpoints: {
				681: {
					slidesPerView: slideCount >= 2 ? 2 : slideCount,
					spaceBetween: 12,
					allowTouchMove: slideCount > 2,
					pagination: { enabled: slideCount > 2 },
				},
				981: {
					slidesPerView: desktopPerPage,
					spaceBetween: 12,
					allowTouchMove: slideCount > desktopPerPage,
					pagination: { enabled: slideCount > desktopPerPage },
				},
			},
		});
	});
}

document.addEventListener('DOMContentLoaded', function () {
	const sliders = document.querySelectorAll('.text-slider.swiper');
	if (!sliders.length) return;

	const observer = new IntersectionObserver(
		async (entries, obs) => {
			for (const entry of entries) {
				if (!entry.isIntersecting) continue;
				obs.unobserve(entry.target);
				try {
					const modules = await getSwiperModules();
					initTextSlider(modules);
				} catch (error) {
					console.error(error);
				}
			}
		},
		{ threshold: 0.1 }
	);

	sliders.forEach((slider) => observer.observe(slider));
});
