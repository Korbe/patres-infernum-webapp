<script setup lang="ts">
import { onBeforeUnmount, onMounted, useTemplateRef } from 'vue';

type Ember = {
    x: number;
    y: number;
    size: number;
    speed: number;
    drift: number;
    phase: number;
    life: number;
};

const canvas = useTemplateRef<HTMLCanvasElement>('canvas');
let frame = 0;
let observer: IntersectionObserver | undefined;
let resize: ResizeObserver | undefined;

onMounted(() => {
    const el = canvas.value;
    const ctx = el?.getContext('2d');

    if (
        !el ||
        !ctx ||
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }

    let width = 0;
    let height = 0;
    let embers: Ember[] = [];

    const spawn = (anywhere = false): Ember => ({
        x: Math.random() * width,
        y: anywhere ? Math.random() * height : height + 8,
        size: 0.6 + Math.random() ** 3 * 2.6,
        speed: 0.35 + Math.random() * 1.1,
        drift: 0.2 + Math.random() * 0.7,
        phase: Math.random() * Math.PI * 2,
        life: 0.45 + Math.random() * 0.55,
    });

    const fit = () => {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = el.clientWidth;
        height = el.clientHeight;
        el.width = width * ratio;
        el.height = height * ratio;
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        embers = Array.from(
            { length: Math.min(90, Math.round(width / 14)) },
            () => spawn(true),
        );
    };

    const draw = (time: number) => {
        ctx.clearRect(0, 0, width, height);
        ctx.globalCompositeOperation = 'lighter';

        embers.forEach((e, i) => {
            e.y -= e.speed;
            e.x += Math.sin(time / 900 + e.phase) * e.drift;
            const rise = 1 - e.y / height;

            if (e.y < -8 || rise > e.life) {
                embers[i] = spawn();

                return;
            }

            const flicker = 0.65 + Math.sin(time / 90 + e.phase * 7) * 0.35;
            ctx.globalAlpha = Math.max(0, (1 - rise / e.life) * flicker);
            ctx.fillStyle = e.size > 1.8 ? '#ffb35c' : '#f0561d';
            ctx.beginPath();
            ctx.arc(e.x, e.y, e.size, 0, Math.PI * 2);
            ctx.fill();
        });

        frame = requestAnimationFrame(draw);
    };

    resize = new ResizeObserver(fit);
    resize.observe(el);
    fit();

    // Nur animieren, solange der Bereich sichtbar ist.
    observer = new IntersectionObserver(([entry]) => {
        cancelAnimationFrame(frame);

        if (entry.isIntersecting) {
            frame = requestAnimationFrame(draw);
        }
    });
    observer.observe(el);
});

onBeforeUnmount(() => {
    cancelAnimationFrame(frame);
    observer?.disconnect();
    resize?.disconnect();
});
</script>

<template>
    <canvas
        ref="canvas"
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 size-full"
    />
</template>
