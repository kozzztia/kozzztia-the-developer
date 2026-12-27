import { Application, Assets, Container, Graphics, Sprite, Texture } from 'pixi.js';

const HEIGHT = 420;
const IDLE_SCALE = 1.5;
const FLY_SCALE = 2;
const MAX_SPIN = 0.3;
const SPEED = 2;

/** Клік по полю: зліт → розворот → політ → посадка. */
export async function initHelicopter(field) {
    const app = new Application({ resizeTo: field, height: HEIGHT, backgroundAlpha: 0, antialias: false });
    field.append(app.view);
    await Assets.load(field.dataset.helicopter);

    const body = new Sprite(Texture.from('body.png'));
    body.anchor.set(0.5);
    const props = new Sprite(Texture.from('props.png'));
    props.anchor.set(0.5);
    props.x = -15;

    const marker = new Graphics().beginFill(0x1eebcd).drawCircle(0, 0, 6).endFill();
    marker.visible = false;

    const helicopter = new Container();
    helicopter.addChild(body, props);
    helicopter.scale.set(IDLE_SCALE);
    helicopter.position.set(app.screen.width / 2, app.screen.height / 2);
    app.stage.addChild(marker, helicopter);

    let state = 'idle';
    let spin = 0;
    let targetX = helicopter.x;

    const grow = (step) => {
        helicopter.scale.set(Math.min(FLY_SCALE, Math.max(IDLE_SCALE, helicopter.scale.x + step)));
    };

    field.addEventListener('pointerdown', (event) => {
        if (state !== 'idle') return;

        const margin = 93;
        const x = event.clientX - field.getBoundingClientRect().left;
        targetX = Math.max(margin, Math.min(app.screen.width - margin, x));
        marker.position.set(targetX, helicopter.y);
        marker.alpha = 1;
        marker.visible = true;
        state = 'takeoff';
    });

    const steps = {
        idle() {},
        takeoff(delta) {
            spin = Math.min(MAX_SPIN, spin + 0.008 * delta);
            grow(0.014 * delta);
            if (spin === MAX_SPIN) state = 'turn';
        },
        turn(delta) {
            // Ніс спрайта дивиться ліворуч.
            const angle = targetX < helicopter.x ? 0 : Math.PI;
            const rest = angle - helicopter.rotation;
            helicopter.rotation += rest * 0.06 * delta;
            if (Math.abs(rest) < 0.03) {
                helicopter.rotation = angle;
                state = 'fly';
            }
        },
        fly(delta) {
            const rest = targetX - helicopter.x;
            marker.alpha = Math.max(0, marker.alpha - 0.01 * delta);
            if (Math.abs(rest) <= SPEED * delta) {
                helicopter.x = targetX;
                state = 'land';
                return;
            }
            helicopter.x += Math.sign(rest) * SPEED * delta;
        },
        land(delta) {
            spin = Math.max(0, spin - 0.004 * delta);
            grow(-0.008 * delta);
            if (spin === 0) {
                marker.visible = false;
                state = 'idle';
            }
        },
    };

    app.ticker.add((delta) => {
        props.rotation += spin * delta;
        steps[state](delta);
    });
}
