<script setup>
import { computed, ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'
import { ChevronsUpDown } from '@lucide/vue'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select/index.ts'

const props = defineProps({
    name: String,
    email: String,
    hobbies: {
        type: Array,
        default: () => [],
    },
    regions: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    phone_number: '',
    birth_date: '',
    address: '',
    description: '',
    hobbies: [],
    region_id: '',
})

const today = new Date()
today.setMinutes(today.getMinutes() - today.getTimezoneOffset())
const maxBirthDate = today.toISOString().slice(0, 10)

const hobbiesOpen = ref(false)

const selectedHobbies = computed(() =>
    props.hobbies
        .filter((hobby) => form.hobbies.includes(hobby.id))
        .map((hobby) => hobby.name)
        .join(', '),
)

const submit = () => {
    form.post('/register/details')
}
</script>

<template>
    <Head title="Aanvullende gegevens" />

    <div
        class="flex min-h-dvh items-start justify-center bg-muted/40 px-4 py-6 sm:items-center sm:py-10"
    >
        <div
            class="w-full max-w-md space-y-5 rounded-xl border bg-background p-5 shadow-sm sm:space-y-6 sm:p-8"
        >
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-bold tracking-tight">Aanvullende informatie</h1>
                <p class="text-sm text-muted-foreground">
                    Kies een of meer hobby's om je profiel aan te vullen.
                </p>
            </div>

            <div class="rounded-lg bg-muted/50 p-4 text-sm">
                <p><span class="font-medium">Naam:</span> {{ props.name }}</p>
                <p class="mt-1">
                    <span class="font-medium">E-mailadres:</span>
                    {{ props.email }}
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="space-y-2">
                    <Label for="phone_number">Telefoonnummer</Label>
                    <Input
                        id="phone_number"
                        v-model="form.phone_number"
                        type="tel"
                        placeholder="Bijvoorbeeld 06 12345678"
                        autocomplete="tel"
                        required
                        maxlength="25"
                        pattern="(?:0[1-9]|(?:\+31|0031)[ .()-]?[1-9])(?:[ .()-]?[0-9]){8}"
                        title="Vul een Nederlands telefoonnummer in, bijvoorbeeld 06 12345678 of +31 6 12345678."
                        :aria-invalid="!!form.errors.phone_number"
                    />
                    <p class="text-sm text-muted-foreground">
                        Gebruik een Nederlands nummer, bijvoorbeeld 06 12345678 of +31 6 12345678.
                    </p>
                    <p v-if="form.errors.phone_number" class="text-sm text-destructive">
                        {{ form.errors.phone_number }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="birth_date">Geboortedatum</Label>
                    <Input
                        id="birth_date"
                        v-model="form.birth_date"
                        type="date"
                        :max="maxBirthDate"
                        required
                        :aria-invalid="!!form.errors.birth_date"
                    />
                    <p v-if="form.errors.birth_date" class="text-sm text-destructive">
                        {{ form.errors.birth_date }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="address">Adres</Label>
                    <Input
                        id="address"
                        v-model="form.address"
                        type="text"
                        placeholder="Straat, huisnummer, postcode en plaats"
                        autocomplete="street-address"
                        required
                        :aria-invalid="!!form.errors.address"
                    />
                    <p v-if="form.errors.address" class="text-sm text-destructive">
                        {{ form.errors.address }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="description">Beschrijving</Label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        placeholder="Vertel iets over jezelf"
                        class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        :aria-invalid="!!form.errors.description"
                    ></textarea>
                    <p v-if="form.errors.description" class="text-sm text-destructive">
                        {{ form.errors.description }}
                    </p>
                </div>

                <fieldset class="space-y-2">
                    <legend class="text-sm font-medium">Hobby's</legend>
                    <Popover v-model:open="hobbiesOpen">
                        <PopoverTrigger as-child>
                            <Button
                                type="button"
                                variant="outline"
                                role="combobox"
                                :aria-expanded="hobbiesOpen"
                                class="h-auto min-h-9 w-full justify-between gap-2 px-3 py-2 text-left font-normal"
                            >
                                <span
                                    class="line-clamp-2 min-w-0 flex-1 whitespace-normal"
                                    :class="{
                                        'text-muted-foreground': !selectedHobbies,
                                    }"
                                >
                                    {{ selectedHobbies || "Kies hobby's" }}
                                </span>
                                <ChevronsUpDown class="size-4 shrink-0 opacity-50" />
                            </Button>
                        </PopoverTrigger>
                        <PopoverContent
                            align="start"
                            class="max-h-[min(20rem,calc(100dvh-2rem))] w-(--reka-popover-trigger-width) max-w-[calc(100vw-2rem)] overflow-y-auto p-1"
                        >
                            <div
                                v-if="props.hobbies.length"
                                class="max-h-48 space-y-0.5 overflow-y-auto"
                            >
                                <label
                                    v-for="hobby in props.hobbies"
                                    :key="hobby.id"
                                    class="flex cursor-pointer items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent"
                                >
                                    <input
                                        v-model="form.hobbies"
                                        type="checkbox"
                                        :value="hobby.id"
                                        class="size-4 rounded border-input accent-primary"
                                    />
                                    <span>{{ hobby.name }}</span>
                                </label>
                            </div>
                            <p
                                v-if="!props.hobbies.length"
                                class="py-2 text-center text-sm text-muted-foreground"
                            >
                                Geen hobby's beschikbaar
                            </p>
                        </PopoverContent>
                    </Popover>
                    <p
                        v-if="form.errors.hobbies || form.errors['hobbies.0']"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.hobbies || form.errors['hobbies.0'] }}
                    </p>
                </fieldset>

                <fieldset class="space-y-2">
                    <legend class="text-sm font-medium">Regio</legend>
                    <Select v-model="form.region_id">
                        <SelectTrigger
                            class="w-full"
                            :aria-invalid="Boolean(form.errors.region_id)"
                        >
                            <SelectValue placeholder="Selecteer regio" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="region in props.regions"
                                :key="region.id"
                                :value="String(region.id)"
                            >
                                {{ region.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <p v-if="form.errors.region_id" class="text-sm text-destructive">
                        {{ form.errors.region_id }}
                    </p>
                </fieldset>

                <Button
                    type="submit"
                    class="w-full"
                    :disabled="
                        form.processing ||
                        !form.phone_number ||
                        !form.birth_date ||
                        !form.address ||
                        !form.region_id ||
                        !form.hobbies.length
                    "
                >
                    {{ form.processing ? 'Bezig...' : 'Profiel afronden' }}
                </Button>
            </form>
        </div>
    </div>
</template>
