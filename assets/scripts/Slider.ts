import Swiper from "swiper";
import { A11y, Autoplay, Navigation, Pagination, Thumbs } from "swiper/modules";
import type { SwiperOptions } from "swiper/types/swiper-options";

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/thumbs';

class Slider {
  private readonly rootElement: HTMLElement;
  private readonly _swiper: Swiper;

  constructor(element: HTMLElement) {
    this.rootElement = element;

    const options: SwiperOptions = {
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      a11y: {
        firstSlideMessage: "Это первый слайд",
        lastSlideMessage: "Это последний слайд",
        nextSlideMessage: "Следующий слайд",
        paginationBulletMessage: "Перейти к слайду {{index}}",
        prevSlideMessage: "Предыдущий слайд",
      },
      ...(JSON.parse(this.rootElement.dataset.jsSliderOptions ?? '{}') ?? {}),
      modules: [Navigation, Pagination, A11y, Autoplay, Thumbs],
    };

    console.log(options);

    this._swiper = new Swiper(this.rootElement, options);
  }

  get swiper(): Swiper {
    return this._swiper;
  }

  static init() {
    document.querySelectorAll('.swiper:not(.swiper-no-init)').forEach((element) => {
      new Slider(element as HTMLElement);
    })
  }
}

export default Slider;
