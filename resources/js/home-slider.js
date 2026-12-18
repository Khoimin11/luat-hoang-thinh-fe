import Swiper from 'swiper';
import { Autoplay } from 'swiper/modules';

export function initHomeSlider(slider) {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const swiper = new Swiper(slider.querySelector('.swiper'), {
    modules: [Autoplay],
    loop: true,
    speed: reducedMotion.matches ? 0 : 650,
    allowTouchMove: false,
    autoplay: {
      enabled: !reducedMotion.matches,
      delay: 5000,
      waitForTransition: false,
    },
  });

  const updateMotion = () => {
    swiper.params.speed = reducedMotion.matches ? 0 : 650;
    if (reducedMotion.matches) swiper.autoplay.stop();
    else swiper.autoplay.start();
  };
  reducedMotion.addEventListener('change', updateMotion);

  return () => {
    reducedMotion.removeEventListener('change', updateMotion);
    swiper.destroy(true, true);
  };
}
