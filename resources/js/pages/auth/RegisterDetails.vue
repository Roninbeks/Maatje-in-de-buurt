<script setup>
import { computed, ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'
import { ChevronsUpDown } from '@lucide/vue'

import { Button } from '@/components/ui/button'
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
    hobbies: [],
    region_id: '',
})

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
                    :disabled="form.processing || !form.region_id || !form.hobbies.length"
                >
                    {{ form.processing ? 'Bezig...' : 'Profiel afronden' }}
                </Button>
            </form>
        </div>
    </div>
</template>
