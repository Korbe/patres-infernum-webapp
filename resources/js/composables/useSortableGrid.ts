import { router } from '@inertiajs/vue3';
import Sortable from 'sortablejs';
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import type { Ref } from 'vue';

type Options<T> = {
    items: () => T[];
    label: (item: T) => string;
    url: string;
    disabled?: () => boolean;
};

/**
 * Kacheln per Maus, Touch oder Pfeiltasten verschieben und die Reihenfolge sofort speichern.
 * Bereiche mit data-no-drag starten kein Ziehen.
 */
export function useSortableGrid<T extends { id: number }>(
    grid: Readonly<Ref<HTMLElement | null>>,
    { items, label, url, disabled = () => false }: Options<T>,
) {
    const order = ref([...items()]) as Ref<T[]>;
    const announcement = ref('');
    let sortable: Sortable | undefined;

    function reset() {
        order.value = [...items()];
    }

    function move(from: number, to: number) {
        if (disabled() || from === to || to < 0 || to >= order.value.length) {
            return;
        }

        const [item] = order.value.splice(from, 1);
        order.value.splice(to, 0, item);
        announcement.value = `${label(item)} ist jetzt an Stelle ${to + 1} von ${order.value.length}.`;

        router.put(
            url,
            { ids: order.value.map(({ id }) => id) },
            {
                preserveScroll: true,
                preserveState: true,
                onError: reset,
                onHttpException: reset,
                onNetworkError: reset,
            },
        );
    }

    async function moveByKey(event: KeyboardEvent, from: number) {
        const step = {
            ArrowLeft: -1,
            ArrowUp: -1,
            ArrowRight: 1,
            ArrowDown: 1,
        }[event.key];

        if (!step) {
            return;
        }

        event.preventDefault();
        const handle = event.currentTarget as HTMLElement;
        move(from, from + step);
        await nextTick();
        handle.focus();
    }

    watch(items, reset);
    watch(disabled, (value) => sortable?.option('disabled', value));

    onMounted(() => {
        if (!grid.value) {
            return;
        }

        sortable = Sortable.create(grid.value, {
            animation: 150,
            draggable: 'li',
            filter: '[data-no-drag]',
            preventOnFilter: false,
            // Am Handy erst nach kurzem Halten ziehen, damit Scrollen weiter geht.
            delay: 200,
            delayOnTouchOnly: true,
            forceFallback: true,
            fallbackTolerance: 4,
            ghostClass: 'opacity-30',
            onEnd({ item, from, oldDraggableIndex, newDraggableIndex }) {
                if (
                    oldDraggableIndex === undefined ||
                    newDraggableIndex === undefined ||
                    oldDraggableIndex === newDraggableIndex
                ) {
                    return;
                }

                // Sortable hat das Element schon verschoben. Zurücksetzen, damit Vue die Liste selbst umbaut.
                item.remove();
                from.insertBefore(
                    item,
                    from.children[oldDraggableIndex] ?? null,
                );
                move(oldDraggableIndex, newDraggableIndex);
            },
        });
    });

    onBeforeUnmount(() => sortable?.destroy());

    return { order, announcement, moveByKey };
}
