import "./main.scss";
import Slider from "./scripts/Slider";
import Dropdown from "bootstrap/js/dist/dropdown";
import "bootstrap/js/dist/modal";
import "bootstrap/js/dist/offcanvas";
import "bootstrap/js/dist/collapse";

if (window.fslightbox) {
  import("fslightbox");
}

Slider.init();

const rentalModal = document.getElementById('rentalModal') as HTMLElement;
rentalModal.addEventListener('show.bs.modal', (event: Event) => {
  const customEvent = event as unknown as { relatedTarget?: HTMLElement };
  const button = customEvent.relatedTarget;
  if (!button) return;

  const name = button.getAttribute('data-product-name') ?? '';
  const price = button.getAttribute('data-product-price') ?? '';
  const image = button.getAttribute('data-product-image') ?? '';
  const link = button.getAttribute('data-product-link') ?? '';

  const nameElement = rentalModal.querySelector('.product-name') as HTMLElement | null;
  const priceElement = rentalModal.querySelector('.product-price') as HTMLElement | null;
  const imageElement = rentalModal.querySelector('.product-image') as HTMLImageElement | null;

  if (nameElement) nameElement.textContent = name;
  if (priceElement) priceElement.innerHTML = price;
  if (imageElement) {
    imageElement.src = image;
    imageElement.alt = name;
  }

  const form = rentalModal.querySelector('form.wpcf7-form') as HTMLFormElement | null;
  if (form) {
    const inputName = form.querySelector<HTMLInputElement>('input[name="product-name"]');
    const inputLink = form.querySelector<HTMLInputElement>('input[name="product-link"]');

    if (inputName) inputName.value = name;
    if (inputLink) inputLink.value = link;
  }
});

const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
[...dropdownElementList].map(dropdownToggleEl => new Dropdown(dropdownToggleEl));

const mobileSearch = document.getElementById('mobileSearch');
if (mobileSearch) {
  mobileSearch.addEventListener('shown.bs.collapse', () => {
    const searchInput = mobileSearch.querySelector<HTMLInputElement>(
      '#is-search-input-150, .is-search-input[type="search"], input[type="search"]'
    );

    searchInput?.focus();
  });
}

document.addEventListener('DOMContentLoaded', () => {
  if (!window.matchMedia('(min-width: 992px)').matches) {
    return;
  }

  const submenuDropdowns = document.querySelectorAll(
    '.megamenu__list > .megamenu__item.dropend'
  );

  submenuDropdowns.forEach((el) => {
    const toggle = el.querySelector('[data-bs-toggle="dropdown"]');
    const menu = el.querySelector('.dropdown-menu');

    if (!toggle || !menu) return;

    const bsDropdown = Dropdown.getOrCreateInstance(toggle, {
      autoClose: false,
      offset: "0",
    });

    el.addEventListener('mouseenter', () => {
      bsDropdown.show();
    });

    el.addEventListener('mouseleave', () => {
      bsDropdown.hide();
    });
  });
});
