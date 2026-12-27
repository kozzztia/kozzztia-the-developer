import { initNav } from './blocks/nav';
import { initAccordion } from './blocks/accordion';
import { initReveal } from './blocks/reveal';
import { initProjectFilter } from './blocks/project-filter';
import { initContact } from './blocks/contact';
import { initSoonCats } from './blocks/soon-cat';

initNav();
initReveal();
initAccordion();
initProjectFilter();
initContact();
initSoonCats();

// GSAP вантажиться окремо, щоб не затримувати сторінку.
import('./blocks/triangles').then(({ initTriangles }) => initTriangles(document.querySelector('[data-triangles]')));

const slider = document.querySelector('[data-project-slider]');
if (slider) {
    import('./blocks/project-slider').then(({ initProjectSlider }) => initProjectSlider(slider));
}

// Pixi важить багато, тому вантажиться лише там, де є вертоліт.
const field = document.querySelector('[data-helicopter]');
if (field) {
    import('./blocks/helicopter').then(({ initHelicopter }) => initHelicopter(field));
}
