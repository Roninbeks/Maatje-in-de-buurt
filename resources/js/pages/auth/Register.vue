<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const props = defineProps({
    name: String,
    email: String,
});

const form = useForm({
    name: props.name || '',
    email: props.email || '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register/next', {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <Head title="Registreren" />

    <div class="flex min-h-screen items-center justify-center bg-muted/40 px-4">
        <div
            class="w-full max-w-md space-y-6 rounded-xl border bg-background p-8 shadow-sm"
        >
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-bold tracking-tight">
                    Account aanmaken
                </h1>

                <p class="text-sm text-muted-foreground">
                    Vul je gegevens in om te registreren.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="space-y-2">
                    <Label for="name">Naam</Label>

                    <Input
                        id="name"
                        v-model="form.name"
                        type="text"
                        placeholder="Jouw naam"
                        autocomplete="name"
                        required
                        autofocus
                        :aria-invalid="!!form.errors.name"
                    />

                    <p v-if="form.errors.name" class="text-sm text-destructive">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="email">E-mailadres</Label>

                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="naam@example.com"
                        required
                        :aria-invalid="!!form.errors.email"
                    />

                    <p
                        v-if="form.errors.email"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="password">Wachtwoord</Label>

                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        :aria-invalid="!!form.errors.password"
                    />

                    <p
                        v-if="form.errors.password"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="password_confirmation">
                        Bevestig wachtwoord
                    </Label>

                    <Input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                    />
                </div>

                <Button
                    type="submit"
                    class="w-full"
                    :disabled="form.processing"
                >
                    {{
                        form.processing ? 'Bezig...' : 'Volgende'
                    }}
                </Button>
            </form>

            <div class="text-center text-sm text-muted-foreground">
                Heb je al een account?

                <Link
                    href="/login"
                    class="font-medium text-primary underline-offset-4 hover:underline"
                >
                    Inloggen
                </Link>
            </div>
        </div>
    </div>
</template>
