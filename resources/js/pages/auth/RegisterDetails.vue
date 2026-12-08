<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const props = defineProps({
    name: String,
    email: String,
});

const hobbies = ['Voetbal', 'Tennis', 'Golf', 'Wandelen', 'Lezen'];

const form = useForm({
    hobby: '',
});

const submit = () => {
    form.post('/register/complete');
};
</script>

<template>
    <Head title="Aanvullende gegevens" />

    <div class="flex min-h-screen items-center justify-center bg-muted/40 px-4">
        <div
            class="w-full max-w-md space-y-6 rounded-xl border bg-background p-8 shadow-sm"
        >
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-bold tracking-tight">
                    Aanvullende informatie
                </h1>

                <p class="text-sm text-muted-foreground">
                    Kies een hobby om je profiel aan te vullen.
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
                    <Label for="hobby">Hobby</Label>

                    <Select v-model="form.hobby">
                        <SelectTrigger id="hobby" class="w-full">
                            <SelectValue placeholder="Kies een hobby" />
                        </SelectTrigger>

                        <SelectContent>
                            <SelectItem
                                v-for="hobby in hobbies"
                                :key="hobby"
                                :value="hobby"
                            >
                                {{ hobby }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <p v-if="form.hobby" class="text-sm text-muted-foreground">
                    Gekozen hobby: <span class="font-medium">{{ form.hobby }}</span>
                </p>

                <Button
                    type="submit"
                    class="w-full"
                    :disabled="form.processing || !form.hobby"
                >
                    {{ form.processing ? 'Account aanmaken...' : 'Registreren' }}
                </Button>

                <Link
                    href="/register"
                    class="flex h-9 w-full items-center justify-center rounded-md border border-input bg-background text-sm font-medium hover:bg-accent hover:text-accent-foreground"
                >
                    Vorige stap
                </Link>
            </form>
        </div>
    </div>
</template>
