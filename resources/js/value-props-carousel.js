import Swiper from 'swiper';
import { Pagination } from 'swiper/modules';

export function initValuePropsCarousel(carousel) {
  const mobile = window.matchMedia('(max-width: 767px)');
  const pagination = carousel.querySelector('.swiper-pagination');
  let swiper;

  const update = () => {
    swiper?.destroy(true, true);
    swiper = null;
    if (mobile.matches) {
      swiper = new Swiper(carousel, {
        modules: [Pagination],
        pagination: { el: pagination },
      });
    }
  };

  update();
  mobile.addEventListener('change', update);

  return () => {
    mobile.removeEventListener('change', update);
    swiper?.destroy(true, true);
  };
}
