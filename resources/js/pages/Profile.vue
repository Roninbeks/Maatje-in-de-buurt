<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue'
import { usePage, useForm } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'

import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Label } from '@/components/ui/label'
import { Input } from '@/components/ui/input'

defineOptions({
    layout: DashboardLayout,
})

const page = usePage()
const user = page.props.auth.user

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const updatePassword = () => {
    passwordForm.put('/user/password', {
        preserveScroll: true,

        onSuccess: () => {
            passwordForm.reset()

            toast.success('Wachtwoord succesvol gewijzigd!', {
                description: 'Je nieuwe wachtwoord is opgeslagen.',
            })
        },

        onError: (errors) => {
            Object.values(errors).forEach((message) => {
                toast.error('Er is iets misgegaan!', {
                    description: message,
                })
            })
        },
    })
}
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-2 text-center">
            <h2 class="text-2xl font-bold">Je profiel</h2>
            <p class="text-muted-foreground">
                Zie hieronder je profielgegevens. Je kunt deze gegevens wijzigen via deze pagina.
            </p>
        </div>
        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <div class="flex items-center gap-4">
                    <Avatar class="h-14 w-14">
                        <AvatarFallback class="text-lg font-semibold">
                            {{
                                user.name
                                    .split(' ')
                                    .map((name) => name[0])
                                    .join('')
                            }}
                        </AvatarFallback>
                    </Avatar>

                    <div class="space-y-1">
                        <CardTitle>{{ user.name }}</CardTitle>
                        <p class="text-sm text-muted-foreground">
                            {{ user.email }}
                        </p>
                    </div>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <div class="space-y-2">
                    <Label for="name">Naam</Label>
                    <Input id="name" :model-value="user.name" readonly />
                </div>

                <div class="space-y-2">
                    <Label for="email">E-mailadres</Label>
                    <Input id="email" :model-value="user.email" readonly />
                </div>
            </CardContent>
        </Card>
        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <CardTitle>Wachtwoord wijzigen</CardTitle>
                <p class="text-sm text-muted-foreground">Wijzig hieronder je huidige wachtwoord.</p>
            </CardHeader>

            <CardContent>
                <form @submit.prevent="updatePassword" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="current_password"> Huidig wachtwoord </Label>
                        <Input
                            id="current_password"
                            type="password"
                            v-model="passwordForm.current_password"
                            required
                            autocomplete="current-password"
                        />
                        <p
                            v-if="passwordForm.errors.current_password"
                            class="text-sm text-destructive"
                        >
                            {{ passwordForm.errors.current_password }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label for="password"> Nieuw wachtwoord </Label>
                        <Input
                            id="password"
                            type="password"
                            v-model="passwordForm.password"
                            required
                            autocomplete="new-password"
                        />
                        <p v-if="passwordForm.errors.password" class="text-sm text-destructive">
                            {{ passwordForm.errors.password }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label for="password_confirmation"> Bevestig nieuw wachtwoord </Label>
                        <Input
                            id="password_confirmation"
                            type="password"
                            v-model="passwordForm.password_confirmation"
                            required
                            autocomplete="new-password"
                        />
                        <p
                            v-if="passwordForm.errors.password_confirmation"
                            class="text-sm text-destructive"
                        >
                            {{ passwordForm.errors.password_confirmation }}
                        </p>
                    </div>

                    <Button type="submit" :disabled="passwordForm.processing" class="w-full">
                        {{ passwordForm.processing ? 'Opslaan...' : 'Wachtwoord wijzigen' }}
                    </Button>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
