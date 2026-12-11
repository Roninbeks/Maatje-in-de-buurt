<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'

import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card } from '@/components/ui/card'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: '',
})

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head title="Registreren" />

    <div
        class="flex min-h-dvh items-start justify-center bg-muted/40 px-4 py-6 sm:items-center sm:py-10"
    >
        <div
            class="w-full max-w-md space-y-5 rounded-xl border bg-background p-5 shadow-sm sm:space-y-6 sm:p-8"
        >
            <div class="space-y-2 text-center">
                <h1 class="text-2xl font-bold tracking-tight">Account aanmaken</h1>

                <p class="text-sm text-muted-foreground">Vul je gegevens in om te registreren.</p>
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

                    <p v-if="form.errors.email" class="text-sm text-destructive">
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="password">Wachtwoord</Label>

                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="new-password"
                        required
                        :aria-invalid="!!form.errors.password"
                    />

                    <p v-if="form.errors.password" class="text-sm text-destructive">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label for="password_confirmation">Bevestig wachtwoord</Label>

                    <Input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                    />
                </div>
                <div class="space-y-2">
                    <fieldset>
                        <legend class="mb-2 text-sm font-medium">Ik wil me aanmelden als</legend>
                        <Card class="flex-row gap-2 p-2">
                            <label class="flex-1">
                                <input
                                    v-model="form.role"
                                    class="peer sr-only"
                                    type="radio"
                                    name="role"
                                    value="buddy"
                                    required
                                />
                                <span
                                    class="flex h-10 cursor-pointer items-center justify-center rounded-md border border-input bg-background px-4 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:outline-none peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2"
                                >
                                    Buddy
                                </span>
                            </label>
                            <label class="flex-1">
                                <input
                                    v-model="form.role"
                                    class="peer sr-only"
                                    type="radio"
                                    name="role"
                                    value="requester"
                                    required
                                />
                                <span
                                    class="flex h-10 cursor-pointer items-center justify-center rounded-md border border-input bg-background px-4 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:outline-none peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2"
                                >
                                    Hulpvrager
                                </span>
                            </label>
                        </Card>
                    </fieldset>
                    <p v-if="form.errors.role" class="text-sm text-destructive">
                        {{ form.errors.role }}
                    </p>
                </div>

                <Button type="submit" class="w-full" :disabled="form.processing">
                    {{ form.processing ? 'Bezig...' : 'Volgende' }}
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
