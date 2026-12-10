<script setup>
import { computed, ref } from 'vue'
import DashboardLayout from '@/pages/ui/DashboardLayout.vue'
import { usePage, useForm } from '@inertiajs/vue3'
import { toast } from 'vue-sonner'
import { ChevronsUpDown } from 'lucide-vue-next'

import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Label } from '@/components/ui/label'
import { Input } from '@/components/ui/input'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'

defineOptions({
    layout: DashboardLayout,
})

const page = usePage()

const user = computed(() => page.props.auth.user)
const hobbies = computed(() => page.props.hobbies ?? [])
const regions = computed(() => page.props.regions ?? [])
const roleLabel = computed(() => {
    const labels = {
        buddy: 'Buddy',
        requester: 'Hulpvrager',
        teamleader: 'Teamleider',
        colleague: 'Collega',
    }

    const role = user.value?.roles?.[0]

    return labels[role] ?? role ?? null
})

const hobbiesOpen = ref(false)

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
})

const hobbiesForm = useForm({
    hobbies: [...(page.props.selectedHobbyIds ?? [])],
})

const regionForm = useForm({
    region_id: page.props.selectedRegionId ?? '',
})

const initials = computed(() =>
    user.value.name
        .split(' ')
        .map((name) => name[0])
        .join('')
        .toUpperCase(),
)

const selectedHobbies = computed(() => {
    const selected = hobbies.value
        .filter((hobby) => hobbiesForm.hobbies.includes(hobby.id))
        .map((hobby) => hobby.name)

    return selected.length ? selected.join(', ') : "Selecteer hobby's"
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

const updateHobbies = () => {
    hobbiesForm.post('/profile/hobbies', {
        preserveScroll: true,

        onSuccess: () => {
            toast.success("Hobby's succesvol bijgewerkt!", {
                description: 'Je profiel is bijgewerkt.',
            })

            hobbiesOpen.value = false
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

const updateRegion = () => {
    regionForm.post('/profile/regions', {
        preserveScroll: true,

        onSuccess: () => {
            toast.success('Regio succesvol bijgewerkt!', {
                description: 'Je profiel is bijgewerkt.',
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
                            {{ initials }}
                        </AvatarFallback>
                    </Avatar>

                    <div class="space-y-1">
                        <CardTitle>
                            {{ user.name }}
                        </CardTitle>

                        <p class="text-sm text-muted-foreground">
                            {{ user.email }}
                        </p>
                    </div>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <div class="space-y-2">
                    <Label for="name"> Naam </Label>

                    <Input id="name" :model-value="user.name" readonly />
                </div>

                <div class="space-y-2">
                    <Label for="email"> E-mailadres </Label>

                    <Input id="email" :model-value="user.email" readonly />
                </div>

                <div v-if="roleLabel" class="space-y-2">
                    <Label for="role">Rol</Label>

                    <Input id="role" :model-value="roleLabel" disabled />
                </div>
            </CardContent>
        </Card>

        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <CardTitle> Mijn hobby's</CardTitle>

                <p class="text-sm text-muted-foreground">Selecteer een of meer hobby's.</p>
            </CardHeader>

            <CardContent>
                <div v-if="!page.props.hasParticipant" class="text-sm text-destructive">
                    Er is geen deelnemersprofiel gekoppeld aan je account.
                </div>

                <form v-else @submit.prevent="updateHobbies" class="space-y-4">
                    <Popover v-model:open="hobbiesOpen">
                        <PopoverTrigger as-child>
                            <Button
                                type="button"
                                variant="outline"
                                class="w-full justify-between font-normal"
                            >
                                <span class="truncate">
                                    {{ selectedHobbies }}
                                </span>

                                <ChevronsUpDown class="ml-2 h-4 w-4 shrink-0 opacity-50" />
                            </Button>
                        </PopoverTrigger>

                        <PopoverContent class="w-[--radix-popover-trigger-width] p-2" align="start">
                            <div class="max-h-60 space-y-1 overflow-y-auto">
                                <label
                                    v-for="hobby in hobbies"
                                    :key="hobby.id"
                                    class="flex cursor-pointer items-center gap-2 rounded-md p-2 text-sm hover:bg-accent"
                                >
                                    <input
                                        v-model="hobbiesForm.hobbies"
                                        type="checkbox"
                                        :value="hobby.id"
                                        class="size-4 accent-primary"
                                    />

                                    {{ hobby.name }}
                                </label>

                                <p v-if="!hobbies.length" class="p-2 text-sm text-muted-foreground">
                                    Geen hobby's gevonden.
                                </p>
                            </div>
                        </PopoverContent>
                    </Popover>

                    <p
                        v-if="hobbiesForm.errors.hobbies || hobbiesForm.errors['hobbies.0']"
                        class="text-sm text-destructive"
                    >
                        {{ hobbiesForm.errors.hobbies || hobbiesForm.errors['hobbies.0'] }}
                    </p>

                    <Button
                        type="submit"
                        class="w-full"
                        :disabled="hobbiesForm.processing || !hobbies.length"
                    >
                        {{ hobbiesForm.processing ? 'Opslaan...' : "Hobby's opslaan" }}
                    </Button>
                </form>
            </CardContent>
        </Card>

        <!-- Mijn regio -->
        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <CardTitle>Mijn regio</CardTitle>

                <p class="text-sm text-muted-foreground">
                    Selecteer de regio waarin je actief bent.
                </p>
            </CardHeader>

            <CardContent>
                <div v-if="!page.props.hasParticipant" class="text-sm text-destructive">
                    Er is geen deelnemersprofiel gekoppeld aan je account.
                </div>

                <form v-else @submit.prevent="updateRegion" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="region">Regio</Label>

                        <select
                            id="region"
                            v-model="regionForm.region_id"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                        >
                            <option value="" disabled>Selecteer een regio</option>

                            <option v-for="region in regions" :key="region.id" :value="region.id">
                                {{ region.name }}
                            </option>
                        </select>

                        <p v-if="regionForm.errors.region_id" class="text-sm text-destructive">
                            {{ regionForm.errors.region_id }}
                        </p>
                    </div>

                    <Button
                        type="submit"
                        class="w-full"
                        :disabled="regionForm.processing || !regions.length"
                    >
                        {{ regionForm.processing ? 'Opslaan...' : 'Regio opslaan' }}
                    </Button>
                </form>
            </CardContent>
        </Card>

        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <CardTitle> Wachtwoord wijzigen</CardTitle>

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
