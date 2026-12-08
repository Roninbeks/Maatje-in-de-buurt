<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

import { Button } from '@/components/ui/button';

const props = defineProps({
    name: String,
    email: String,
});

const form = useForm({});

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
                    Voeg hier later aanvullende gegevens aan je account toe.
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
                <Button
                    type="submit"
                    class="w-full"
                    :disabled="form.processing"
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

