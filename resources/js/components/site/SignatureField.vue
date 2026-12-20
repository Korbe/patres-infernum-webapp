<script setup lang="ts">
import SignaturePad from 'signature_pad';
import { onBeforeUnmount, onMounted, useTemplateRef } from 'vue';

const model = defineModel<string>({ required: true });
defineProps<{ invalid?: boolean; describedby?: string }>();

const canvas = useTemplateRef<HTMLCanvasElement>('canvas');
let pad: SignaturePad | undefined;
let observer: ResizeObserver | undefined;
let lastWidth = 0;

function commit() {
    model.value = pad && !pad.isEmpty() ? pad.toDataURL('image/png') : '';
}

function fit() {
    const el = canvas.value;

    // Mobile Browser lösen beim Scrollen Resizes aus, nur echte Breitenänderungen zählen.
    if (!el || !pad || el.offsetWidth === lastWidth) {
        return;
    }

    const strokes = pad.toData();
    const factor = lastWidth ? el.offsetWidth / lastWidth : 1;
    lastWidth = el.offsetWidth;

    const ratio = Math.min(Math.max(window.devicePixelRatio || 1, 1), 2);
    el.width = el.offsetWidth * ratio;
    el.height = el.offsetHeight * ratio;
    el.getContext('2d')?.scale(ratio, ratio);

    pad.clear();

    if (strokes.length) {
        pad.fromData(
            strokes.map((stroke) => ({
                ...stroke,
                points: stroke.points.map((p) => ({ ...p, x: p.x * factor })),
            })),
        );
        commit();
    }
}

function clear() {
    pad?.clear();
    commit();
}

onMounted(() => {
    if (!canvas.value) {
        return;
    }

    pad = new SignaturePad(canvas.value, {
        backgroundColor: 'rgb(240, 230, 204)',
        penColor: 'rgb(20, 14, 10)',
        minWidth: 0.8,
        maxWidth: 2.8,
    });
    pad.addEventListener('endStroke', commit);
    observer = new ResizeObserver(fit);
    observer.observe(canvas.value);
    fit();
});

onBeforeUnmount(() => {
    observer?.disconnect();
    pad?.off();
});
</script>

<template>
    <div>
        <div
            class="relative border-2"
            :class="invalid ? 'border-blaze' : 'border-bone/40'"
        >
            <canvas
                ref="canvas"
                role="img"
                aria-label="Unterschriftenfeld, mit Finger, Stift oder Maus unterschreiben"
                :aria-describedby="describedby"
                class="block h-48 w-full cursor-crosshair touch-none bg-bone-light"
            />
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-6 bottom-10 border-b border-pit/40"
            />
            <p
                v-if="!model"
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-6 bottom-3 text-sm text-pit/70"
            >
                Hier mit Finger, Stift oder Maus unterschreiben
            </p>
        </div>
        <button
            type="button"
            class="site-link mt-2 cursor-pointer disabled:cursor-default disabled:opacity-50"
            :disabled="!model"
            @click="clear"
        >
            Unterschrift löschen
        </button>
    </div>
</template>
