<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { nextTick, useTemplateRef, watch } from 'vue';
import FormField from '@/components/site/FormField.vue';
import SignatureField from '@/components/site/SignatureField.vue';
import { lines } from '@/lib/format';
import { privacy } from '@/routes';
import { store } from '@/routes/registration';
import type { HostedRun, Option } from '@/types';

const props = defineProps<{
    run: HostedRun;
    arrivals: Option[];
    counterInvitations: Option[];
}>();

const root = useTemplateRef<HTMLFormElement>('root');
const MAX_FILE_SIZE = 10 * 1024 * 1024;

const form = useForm({
    club_name: '',
    chair_name: '',
    address: '',
    phone: '',
    email: '',
    zvr: '',
    participants_count: '' as number | '',
    runners_count: '' as number | '',
    arrival: '',
    founded_year: '' as number | '',
    mask_carver: '',
    fur_supplier: '',
    members_count: '' as number | '',
    history: '',
    counter_invitation: '',
    participant_list: null as File | null,
    signature_name: '',
    signature: '',
    terms_accepted: false,
    website: '',
});

// Sobald ein Feld geändert wird, verschwindet seine Fehlermeldung.
watch(
    () => ({ ...form.data() }),
    (now, before) => {
        for (const key of Object.keys(now) as (keyof typeof now)[]) {
            if (now[key] !== before[key]) {
                form.clearErrors(key);
            }
        }
    },
    { flush: 'sync' },
);

// "run" ist kein Formularfeld, der Server meldet darüber eine geschlossene Anmeldung.
const runError = () => (form.errors as Record<string, string>).run;

function pickFile(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    form.participant_list = file;

    if (file && file.size > MAX_FILE_SIZE) {
        form.setError(
            'participant_list',
            'Die Datei darf höchstens 10 MB groß sein.',
        );
    }
}

function submit() {
    if (form.participant_list && form.participant_list.size > MAX_FILE_SIZE) {
        root.value?.querySelector<HTMLElement>('#participant_list')?.focus();

        return;
    }

    form.post(store(props.run.slug).url, {
        forceFormData: true,
        preserveScroll: 'errors',
        onError: async () => {
            await nextTick();
            const error = root.value?.querySelector('.site-error');
            error?.scrollIntoView({ block: 'center', behavior: 'smooth' });
        },
    });
}
</script>

<template>
    <form ref="root" novalidate class="space-y-16" @submit.prevent="submit">
        <p
            v-if="form.hasErrors"
            role="alert"
            class="border-l-4 border-blaze bg-ash p-4 text-bone-light"
        >
            <span v-if="runError()" class="site-error">{{ runError() }}</span>
            <template v-else
                >Es fehlt noch etwas. Die betroffenen Felder sind
                markiert.</template
            >
        </p>

        <fieldset class="grid min-w-0 gap-6 sm:grid-cols-2">
            <legend class="section-title mb-6 max-w-full">Euer Verein</legend>
            <FormField
                id="club_name"
                v-slot="slot"
                class="sm:col-span-2"
                label="Vereinsname"
                :error="form.errors.club_name"
            >
                <input
                    id="club_name"
                    v-model="form.club_name"
                    class="site-input"
                    autocomplete="organization"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="chair_name"
                v-slot="slot"
                label="Name der Obfrau / des Obmanns"
                :error="form.errors.chair_name"
            >
                <input
                    id="chair_name"
                    v-model="form.chair_name"
                    class="site-input"
                    autocomplete="name"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="zvr"
                v-slot="slot"
                label="ZVR-Zahl"
                :error="form.errors.zvr"
            >
                <input
                    id="zvr"
                    v-model="form.zvr"
                    class="site-input"
                    inputmode="numeric"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="address"
                v-slot="slot"
                class="sm:col-span-2"
                label="Kontaktadresse"
                :error="form.errors.address"
            >
                <input
                    id="address"
                    v-model="form.address"
                    class="site-input"
                    autocomplete="street-address"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="phone"
                v-slot="slot"
                label="Telefonnummer"
                :error="form.errors.phone"
            >
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    class="site-input"
                    autocomplete="tel"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="email"
                v-slot="slot"
                label="E-Mail"
                :error="form.errors.email"
            >
                <input
                    id="email"
                    v-model="form.email"
                    type="email"
                    class="site-input"
                    autocomplete="email"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="founded_year"
                v-slot="slot"
                label="Gründungsjahr"
                :error="form.errors.founded_year"
            >
                <input
                    id="founded_year"
                    v-model="form.founded_year"
                    type="number"
                    min="1800"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="members_count"
                v-slot="slot"
                label="Wie viele Vereinsmitglieder habt ihr insgesamt?"
                :error="form.errors.members_count"
            >
                <input
                    id="members_count"
                    v-model="form.members_count"
                    type="number"
                    min="1"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="mask_carver"
                v-slot="slot"
                label="Wer ist euer Maskenschnitzer?"
                :error="form.errors.mask_carver"
            >
                <input
                    id="mask_carver"
                    v-model="form.mask_carver"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="fur_supplier"
                v-slot="slot"
                label="Wer ist euer Fellausstatter?"
                :error="form.errors.fur_supplier"
            >
                <input
                    id="fur_supplier"
                    v-model="form.fur_supplier"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="history"
                v-slot="slot"
                class="sm:col-span-2"
                label="Erzählt uns kurz eure Vereinsgeschichte"
                :error="form.errors.history"
            >
                <textarea
                    id="history"
                    v-model="form.history"
                    rows="5"
                    maxlength="5000"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
        </fieldset>

        <fieldset class="grid min-w-0 gap-6 sm:grid-cols-2">
            <legend class="section-title mb-6 max-w-full">
                Eure Teilnahme
            </legend>
            <FormField
                id="participants_count"
                v-slot="slot"
                label="Anzahl der Teilnehmer"
                hint="Alle, die mitkommen, auch Betreuer"
                :error="form.errors.participants_count"
            >
                <input
                    id="participants_count"
                    v-model="form.participants_count"
                    type="number"
                    min="1"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <FormField
                id="runners_count"
                v-slot="slot"
                label="Anzahl der Läufer"
                hint="Davon mit Maske und Fell"
                :error="form.errors.runners_count"
            >
                <input
                    id="runners_count"
                    v-model="form.runners_count"
                    type="number"
                    min="1"
                    class="site-input"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                />
            </FormField>
            <fieldset class="min-w-0 sm:col-span-2">
                <legend class="mb-2 font-medium text-bone-light">
                    Anreise
                </legend>
                <div class="grid gap-3 sm:grid-cols-3">
                    <label
                        v-for="option in arrivals"
                        :key="option.value"
                        class="site-choice"
                    >
                        <input
                            v-model="form.arrival"
                            type="radio"
                            name="arrival"
                            :value="option.value"
                        />
                        {{ option.label }}
                    </label>
                </div>
                <p v-if="form.errors.arrival" class="site-error mt-1.5">
                    {{ form.errors.arrival }}
                </p>
            </fieldset>
            <fieldset class="min-w-0 sm:col-span-2">
                <legend class="mb-2 font-medium text-bone-light">
                    Haben wir eine Gegeneinladung von euch zu eurem Lauf?
                </legend>
                <div class="grid gap-3 sm:grid-cols-3">
                    <label
                        v-for="option in counterInvitations"
                        :key="option.value"
                        class="site-choice"
                    >
                        <input
                            v-model="form.counter_invitation"
                            type="radio"
                            name="counter_invitation"
                            :value="option.value"
                        />
                        {{ option.label }}
                    </label>
                </div>
                <p
                    v-if="form.errors.counter_invitation"
                    class="site-error mt-1.5"
                >
                    {{ form.errors.counter_invitation }}
                </p>
            </fieldset>
            <FormField
                id="participant_list"
                v-slot="slot"
                class="sm:col-span-2"
                label="Teilnehmerliste hochladen"
                hint="Mit Vorname, Nachname und Geburtsdatum von jedem Mitglied. Word, Excel, PDF oder Foto, höchstens 10 MB."
                :error="form.errors.participant_list"
            >
                <input
                    id="participant_list"
                    type="file"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,.heic"
                    class="site-input file:mr-4 file:cursor-pointer file:border-0 file:bg-bone file:px-4 file:py-2 file:font-semibold file:text-pit"
                    :aria-invalid="slot.invalid"
                    :aria-describedby="slot.describedby"
                    @change="pickFile"
                />
            </FormField>
        </fieldset>

        <fieldset class="min-w-0">
            <legend class="section-title mb-6 max-w-full">
                Teilnahmebedingungen
            </legend>
            <ol
                class="max-h-96 list-decimal space-y-3 overflow-y-auto border border-bone/25 bg-ash py-6 pr-6 pl-12 leading-relaxed marker:text-smoke"
                tabindex="0"
                aria-label="Teilnahmebedingungen"
            >
                <li v-for="(term, index) in lines(run.terms)" :key="index">
                    {{ term }}
                </li>
            </ol>

            <label class="mt-6 flex items-start gap-3 text-bone-light">
                <input
                    v-model="form.terms_accepted"
                    type="checkbox"
                    class="mt-1 size-5 shrink-0 accent-ember"
                    :aria-invalid="Boolean(form.errors.terms_accepted)"
                />
                <span
                    >Ich als Obfrau/Obmann habe die oben angeführten
                    Teilnahmebedingungen gelesen und erkläre mich mit meiner
                    Unterschrift mit diesen einverstanden.</span
                >
            </label>
            <p v-if="form.errors.terms_accepted" class="site-error mt-1.5">
                {{ form.errors.terms_accepted }}
            </p>

            <div class="mt-8 grid gap-6">
                <FormField
                    id="signature_name"
                    v-slot="slot"
                    class="sm:max-w-md"
                    label="Name in Blockschrift"
                    :error="form.errors.signature_name"
                >
                    <input
                        id="signature_name"
                        v-model="form.signature_name"
                        class="site-input"
                        autocomplete="name"
                        :aria-invalid="slot.invalid"
                        :aria-describedby="slot.describedby"
                    />
                </FormField>
                <div>
                    <p class="mb-1.5 font-medium text-bone-light">
                        Unterschrift der Obfrau / des Obmanns
                    </p>
                    <SignatureField
                        v-model="form.signature"
                        :invalid="Boolean(form.errors.signature)"
                        :describedby="
                            form.errors.signature
                                ? 'signature-error'
                                : undefined
                        "
                    />
                    <p
                        v-if="form.errors.signature"
                        id="signature-error"
                        class="site-error mt-1.5"
                    >
                        {{ form.errors.signature }}
                    </p>
                </div>
            </div>
        </fieldset>

        <div class="absolute -left-[9999px]" aria-hidden="true">
            <label for="website">Dieses Feld bitte leer lassen</label>
            <input
                id="website"
                v-model="form.website"
                tabindex="-1"
                autocomplete="off"
            />
        </div>

        <div class="border-t border-bone/15 pt-8">
            <p class="max-w-2xl text-sm leading-relaxed text-smoke">
                Wir verwenden eure Angaben nur, um den Lauf zu organisieren. Die
                Teilnehmerliste sehen nur die Veranstalter. Mehr dazu in der
                <Link :href="privacy()" class="site-link"
                    >Datenschutzerklärung</Link
                >.
            </p>
            <button
                type="submit"
                class="btn-ember mt-6 w-full sm:w-auto"
                :disabled="form.processing"
            >
                {{
                    form.processing
                        ? form.progress
                            ? `Wird hochgeladen, ${form.progress.percentage} %`
                            : 'Wird gesendet'
                        : 'Anmeldung absenden'
                }}
            </button>
        </div>
    </form>
</template>
