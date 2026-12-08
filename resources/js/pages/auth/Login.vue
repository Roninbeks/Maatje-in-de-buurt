<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <Head title="Inloggen" />
    <div class="flex min-h-screen items-center justify-center bg-muted/40 px-4">
        <div
            class="w-full max-w-md space-y-6 rounded-xl border bg-background p-8 shadow-sm"
        >
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-bold tracking-tight">Welkom terug</h1>

                <p class="text-sm text-muted-foreground">
                    Log in op je account.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="space-y-2">
                    <Label for="email">E-mailadres</Label>

                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="naam@example.com"
                        autocomplete="email"
                        required
                        autofocus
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
                    <div class="flex items-center justify-between">
                        <Label for="password">Wachtwoord</Label>

                        <Link
                            href="/forgot-password"
                            class="text-sm text-muted-foreground underline-offset-4 hover:underline"
                        >
                            Wachtwoord vergeten?
                        </Link>
                    </div>

                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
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

                <div class="flex items-center space-x-2">
                    <input
                        id="remember"
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-input"
                    />

                    <Label for="remember" class="text-sm font-normal">
                        Onthoud mij
                    </Label>
                </div>

                <Button
                    type="submit"
                    class="w-full"
                    :disabled="form.processing"
                >
                    {{ form.processing ? 'Bezig met inloggen...' : 'Inloggen' }}
                </Button>
            </form>

            <div class="text-center text-sm text-muted-foreground">
                Nog geen account?

                <Link
                    href="/register"
                    class="font-medium text-primary underline-offset-4 hover:underline"
                >
                    Registreren
                </Link>
            </div>
        </div>
    </div>
</template>
