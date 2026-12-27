import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/** Один трикутник із decor-triangles.svg, центр у нулі. */
const SHAPE = new Path2D('M-40.5 -38.0C-40.9 -39.5 -39.5 -40.9 -38.0 -40.5L38.9 -19.9C40.4 -19.5 40.9 -17.6 39.8 -16.5L-16.5 39.8C-17.6 40.9 -19.5 40.4 -19.9 38.9L-40.5 -38.0Z');
const SCALE = 0.62;
/** Кроки сітки, за якою трикутники стоять в оригінальному малюнку. */
const STEP_A = [70.5 * SCALE, 70.5 * SCALE];
const STEP_B = [93.6 * SCALE, -93.6 * SCALE];
/** Яка частина прокрутки йде на політ одного трикутника. */
const FLIGHT = 0.22;
/** Відступ від шапки та від країв екрана, у пікселях. */
const GAP_TOP = 32;
const GAP_SIDE = 24;
/** Половина трикутника: відступ рахується від його краю, а не від центру. */
const HALF = 41 * SCALE;

const BRIGHT = [153, 255, 240];
const MIDDLE = [34, 128, 114];
const DIM = [8, 38, 33];

const mix = (a, b, t) => a.map((value, i) => value + (b[i] - value) * t);
const clamp = gsap.utils.clamp(0, 1);
const land = gsap.parseEase('power3.out');

/** Трикутники закріплені на екрані: що нижче сторінка, то більше їх злітається з усіх боків. */
export function initTriangles(canvas) {
    const context = canvas.getContext('2d');
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const state = { intro: calm ? 1 : 0, scroll: 0 };
    let triangles = [];
    let width = 0;
    let height = 0;

    const build = () => {
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        const ratio = Math.min(devicePixelRatio, 2);
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);

        const random = seeded(7);
        const corner = gsap.utils.clamp(210, 470, width * 0.34);
        const content = document.querySelector('main');
        const padding = parseFloat(getComputedStyle(content).paddingLeft);
        const left = content.offsetLeft + padding;
        const right = left + content.clientWidth - padding * 2;
        const isUnderHeading = headingArea(canvas);
        triangles = [];

        // Полотно займає весь екран, щоб трикутники могли прилітати згори, але сідають вони нижче шапки.
        const minX = Math.min(GAP_SIDE, padding / 2) + HALF;
        const minY = document.querySelector('.site-header').offsetHeight + GAP_TOP + HALF;

        const reach = Math.ceil((width + height) / 60);
        for (let a = -reach; a <= reach; a++) {
            for (let b = -reach; b <= reach; b++) {
                const x = minX + a * STEP_A[0] + b * STEP_B[0];
                const y = minY + a * STEP_A[1] + b * STEP_B[1];
                if (x < minX - 1 || y < minY - 1 || x > width - minX || y > height - minX) continue;

                const distance = x - minX + (y - minY) * 0.85;
                const first = distance < corner;
                const angle = random() * Math.PI * 2;
                // Під текстом трикутники темні, щоб він читався; по краях екрана яскравіші.
                const underText = x > left - 24 && x < right + 24;
                const fade = clamp(distance / corner);
                const bright = mix(BRIGHT, MIDDLE, Math.min(1, fade * 1.7));

                triangles.push({
                    x,
                    y,
                    first,
                    start: first
                        ? random() * 0.5
                        : (0.8 * (distance / (width + height * 0.85)) + 0.2 * random()) * (1 - FLIGHT),
                    fromX: Math.cos(angle) * (260 + random() * 340),
                    fromY: Math.sin(angle) * (260 + random() * 340),
                    spin: (random() - 0.5) * Math.PI * 3,
                    sway: (random() - 0.5) * 1.6,
                    color: first ? (isUnderHeading(x, y) ? mix(bright, DIM, 0.8) : bright) : underText ? DIM : mix(MIDDLE, DIM, random() * 0.7),
                    rest: underText ? DIM : MIDDLE,
                });
            }
        }
        draw();
    };

    const draw = () => {
        context.clearRect(0, 0, width, height);
        const leaving = clamp(state.scroll * 7);

        for (const item of triangles) {
            const progress = item.first
                ? clamp((state.intro - item.start) / 0.5)
                : clamp((state.scroll - item.start) / FLIGHT);
            if (progress === 0) continue;

            const eased = land(progress);
            const away = 1 - eased;
            const size = SCALE * (0.3 + 0.7 * eased);
            const color = item.first ? mix(item.color, item.rest, leaving) : item.color;

            context.save();
            context.translate(item.x + item.fromX * away, item.y + item.fromY * away);
            context.rotate(item.spin * away + (calm ? 0 : item.sway * state.scroll));
            context.scale(size, size);
            context.globalAlpha = Math.min(1, progress * 2);
            context.fillStyle = `rgb(${color.map(Math.round).join(' ')})`;
            context.fill(SHAPE);
            context.restore();
        }
    };

    build();
    new ResizeObserver(() => {
        if (canvas.clientWidth !== width || canvas.clientHeight !== height) build();
    }).observe(canvas);

    if (calm) return;

    gsap.to(state, { intro: 1, duration: 1.4, ease: 'none', onUpdate: draw });
    gsap.to(state, {
        scroll: 1,
        ease: 'none',
        onUpdate: draw,
        scrollTrigger: { start: 0, end: 'max', scrub: 0.8, invalidateOnRefresh: true },
    });

    // Акордеони й фільтр змінюють висоту сторінки.
    let timer;
    new ResizeObserver(() => {
        clearTimeout(timer);
        timer = setTimeout(() => ScrollTrigger.refresh(), 200);
    }).observe(document.body);
}

/** Чи потрапляє точка під заголовок сторінки, коли її ще не прокрутили. */
function headingArea(canvas) {
    const element = document.querySelector('.hero__text, main h1');
    if (!element) return () => false;

    const box = element.getBoundingClientRect();
    const shift = scrollY - canvas.getBoundingClientRect().top;
    return (x, y) => x > box.left - 24 && x < box.right + 24 && y > box.top + shift - 24 && y < box.bottom + shift + 24;
}

/** Однакова «випадковість» на кожній сторінці, щоб малюнок не стрибав при переході. */
function seeded(seed) {
    return () => {
        seed = (seed * 16807) % 2147483647;
        return seed / 2147483647;
    };
}
