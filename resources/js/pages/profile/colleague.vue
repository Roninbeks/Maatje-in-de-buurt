<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue'
import { router, usePage, useForm } from '@inertiajs/vue3'
import { computed, reactive, ref, watch } from 'vue'
import { Pencil, Trash2 } from 'lucide-vue-next'

import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'

import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'

import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog'

import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

defineOptions({
    layout: DashboardLayout,
})

const page = usePage()
const users = computed(() => page.props.users)
const roles = page.props.roles
const currentUserId = page.props.auth.user.id

const isTeamleader = computed(() => page.props.auth.user.roles?.includes('teamleader'))

const showCreateModal = ref(false)
const temporaryPassword = ref(null)
const saving = ref(false)

const roleIds = reactive({})
watch(
    users,
    (currentUsers) => {
        currentUsers.forEach((user) => {
            if (!(user.id in roleIds)) {
                roleIds[user.id] = Number(user.roles?.[0]?.id ?? 0)
            }
        })
    },
    { immediate: true },
)
const colleagueForm = useForm({
    name: '',
    email: '',
})

const showEditModal = ref(false)
const editingUser = ref(null)

const showDeleteDialog = ref(false)
const deletingUser = ref(null)

const editForm = useForm({
    name: '',
    email: '',
})

function roleLabel(roleName) {
    const labels = {
        teamleader: 'Teamleider',
        colleague: 'Collega',
    }

    return labels[roleName] ?? roleName
}

function createColleague() {
    colleagueForm.post('/colleagues/create', {
        preserveScroll: true,
        onSuccess: (page) => {
            temporaryPassword.value = page.props.flash?.temporaryPassword ?? null

            colleagueForm.reset()
        },
    })
}

function copyPassword() {
    navigator.clipboard.writeText(temporaryPassword.value)
}

function closeCreateModal() {
    showCreateModal.value = false
    temporaryPassword.value = null
    colleagueForm.reset()
    colleagueForm.clearErrors()
}

function canManageUser(user) {
    return (
        isTeamleader.value &&
        Number(user.id) !== Number(currentUserId) &&
        ['teamleader', 'colleague'].includes(user.roles?.[0]?.name)
    )
}

function openEditModal(user) {
    editingUser.value = user

    editForm.name = user.name
    editForm.email = user.email

    showEditModal.value = true
}

function updateColleague() {
    editForm.put(`/colleagues/${editingUser.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false
            editingUser.value = null
            editForm.reset()
        },
    })
}

function confirmDelete(user) {
    deletingUser.value = user
    showDeleteDialog.value = true
}

function deleteColleague() {
    router.delete(`/colleagues/${deletingUser.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteDialog.value = false
            deletingUser.value = null
        },
    })
}

function saveRoles() {
    saving.value = true

    router.post(
        '/colleagues/roles',
        {
            role_ids: { ...roleIds },
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                saving.value = false
            },
            onError: (errors) => {
                console.error(errors)
                saving.value = false
            },
            onFinish: () => {
                saving.value = false
            },
        },
    )
}
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <h2 class="text-2xl font-bold tracking-tight">Collega's</h2>

                <p class="text-sm text-muted-foreground">
                    Overzicht van alle teamleaders en collega's.
                </p>
            </div>

            <Button v-if="isTeamleader" @click="showCreateModal = true">
                <span class="mr-2">+</span>
                Collega toevoegen
            </Button>
        </div>

        <Card class="hidden md:block">
            <CardHeader>
                <CardTitle>Teamoverzicht</CardTitle>
                <CardDescription> Beheer de collega's en hun rollen. </CardDescription>
            </CardHeader>

            <CardContent>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Naam</TableHead>
                            <TableHead>E-mail</TableHead>
                            <TableHead>Rol</TableHead>
                            <TableHead
                                v-if="isTeamleader"
                                class="w-[1%] whitespace-nowrap text-right"
                                >Acties</TableHead
                            >
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow v-for="user in users" :key="user.id">
                            <TableCell class="font-medium">
                                {{ user.name }}
                            </TableCell>

                            <TableCell class="text-muted-foreground">
                                {{ user.email }}
                            </TableCell>

                            <TableCell>
                                <Select
                                    v-if="isTeamleader && Number(user.id) !== Number(currentUserId)"
                                    :model-value="String(roleIds[user.id])"
                                    @update:model-value="
                                        (value) => (roleIds[user.id] = Number(value))
                                    "
                                >
                                    <SelectTrigger class="w-full max-w-44">
                                        <SelectValue placeholder="Selecteer rol" />
                                    </SelectTrigger>

                                    <SelectContent position="popper" class="z-100">
                                        <SelectItem
                                            v-for="role in roles"
                                            :key="role.id"
                                            :value="String(role.id)"
                                        >
                                            {{ roleLabel(role.name) }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>

                                <span v-else class="block py-2 text-sm text-muted-foreground">
                                    {{ roleLabel(user.roles?.[0]?.name) }}
                                </span>
                            </TableCell>
                            <TableCell v-if="isTeamleader" class="w-[1%] whitespace-nowrap">
                                <div
                                    v-if="canManageUser(user)"
                                    class="flex items-center justify-end gap-2"
                                >
                                    <Button
                                        variant="outline"
                                        size="icon"
                                        title="Bewerken"
                                        aria-label="Bewerken"
                                        @click="openEditModal(user)"
                                    >
                                        <Pencil class="h-4 w-4" />
                                    </Button>

                                    <Button
                                        variant="destructive"
                                        size="icon"
                                        title="Verwijderen"
                                        aria-label="Verwijderen"
                                        @click="confirmDelete(user)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>

                                <span v-else-if="canManageUser(user)" class="text-muted-foreground"
                                    >—</span
                                >
                            </TableCell>
                        </TableRow>

                        <TableRow v-if="!users.length">
                            <TableCell
                                :colspan="isTeamleader ? 4 : 3"
                                class="h-24 text-center text-muted-foreground"
                            >
                                Geen gebruikers gevonden.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <div class="space-y-3 md:hidden">
            <Card v-for="user in users" :key="user.id">
                <CardContent class="space-y-4 p-4">
                    <div class="space-y-1">
                        <p class="font-semibold">
                            {{ user.name }}
                        </p>

                        <p class="break-all text-sm text-muted-foreground">
                            {{ user.email }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label>Rol</Label>

                        <Select
                            v-if="isTeamleader && Number(user.id) !== Number(currentUserId)"
                            :model-value="String(roleIds[user.id])"
                            @update:model-value="(value) => (roleIds[user.id] = Number(value))"
                        >
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Selecteer rol" />
                            </SelectTrigger>

                            <SelectContent position="popper">
                                <SelectItem
                                    v-for="role in roles"
                                    :key="role.id"
                                    :value="String(role.id)"
                                >
                                    {{ roleLabel(role.name) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <p v-else class="text-sm text-muted-foreground">
                            {{ roleLabel(user.role?.name) }}
                        </p>
                    </div>
                    <div v-if="canManageUser(user)" class="flex gap-2 border-t pt-3">
                        <Button variant="outline" class="flex-1" @click="openEditModal(user)">
                            Bewerken
                        </Button>

                        <Button variant="destructive" class="flex-1" @click="confirmDelete(user)">
                            Verwijderen
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <Card v-if="!users.length">
                <CardContent class="p-8 text-center text-sm text-muted-foreground">
                    Geen gebruikers gevonden.
                </CardContent>
            </Card>
        </div>

        <div v-if="isTeamleader" class="flex justify-end">
            <Button :disabled="saving" @click="saveRoles">
                {{ saving ? 'Opslaan...' : 'Wijzigingen opslaan' }}
            </Button>
        </div>

        <Dialog v-model:open="showCreateModal">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>
                        {{ temporaryPassword ? 'Account aangemaakt!' : 'Account aanmaken' }}
                    </DialogTitle>

                    <DialogDescription>
                        {{
                            temporaryPassword
                                ? 'Deel het tijdelijke wachtwoord met de nieuwe collega.'
                                : 'Maak een nieuw account aan voor een collega.'
                        }}
                    </DialogDescription>
                </DialogHeader>

                <form v-if="!temporaryPassword" @submit.prevent="createColleague" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="name">Naam</Label>

                        <Input
                            id="name"
                            v-model="colleagueForm.name"
                            placeholder="Naam van de collega"
                            required
                        />

                        <p v-if="colleagueForm.errors.name" class="text-sm text-destructive">
                            {{ colleagueForm.errors.name }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label for="email">E-mailadres</Label>

                        <Input
                            id="email"
                            v-model="colleagueForm.email"
                            type="email"
                            placeholder="naam@example.nl"
                            required
                        />

                        <p v-if="colleagueForm.errors.email" class="text-sm text-destructive">
                            {{ colleagueForm.errors.email }}
                        </p>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="closeCreateModal">
                            Annuleren
                        </Button>

                        <Button type="submit" :disabled="colleagueForm.processing">
                            {{ colleagueForm.processing ? 'Aanmaken...' : 'Account aanmaken' }}
                        </Button>
                    </DialogFooter>
                </form>

                <div v-else class="space-y-4">
                    <div class="space-y-2">
                        <Label for="temporaryPassword"> Tijdelijk wachtwoord </Label>

                        <div class="flex gap-2">
                            <Input
                                id="temporaryPassword"
                                :model-value="temporaryPassword"
                                readonly
                                class="font-mono"
                            />

                            <Button type="button" variant="outline" @click="copyPassword">
                                Kopiëren
                            </Button>
                        </div>
                    </div>

                    <DialogFooter>
                        <Button @click="closeCreateModal"> Sluiten </Button>
                    </DialogFooter>
                </div>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="showEditModal">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Collega bewerken</DialogTitle>
                    <DialogDescription>
                        Pas de naam en het e-mailadres van deze collega aan.
                    </DialogDescription>
                </DialogHeader>

                <form @submit.prevent="updateColleague" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="edit-name">Naam</Label>
                        <Input
                            id="edit-name"
                            v-model="editForm.name"
                            placeholder="Naam van de collega"
                            required
                        />
                        <p v-if="editForm.errors.name" class="text-sm text-destructive">
                            {{ editForm.errors.name }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <Label for="edit-email">E-mailadres</Label>
                        <Input
                            id="edit-email"
                            v-model="editForm.email"
                            type="email"
                            placeholder="naam@example.nl"
                            required
                        />
                        <p v-if="editForm.errors.email" class="text-sm text-destructive">
                            {{ editForm.errors.email }}
                        </p>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="showEditModal = false">
                            Annuleren
                        </Button>

                        <Button type="submit" :disabled="editForm.processing">
                            {{ editForm.processing ? 'Opslaan...' : 'Wijzigingen opslaan' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <AlertDialog v-model:open="showDeleteDialog">
            <AlertDialogContent>
                <AlertDialogHeader>
                    <AlertDialogTitle>Collega verwijderen?</AlertDialogTitle>
                    <AlertDialogDescription>
                        Weet je zeker dat je
                        <strong>{{ deletingUser?.name }}</strong>
                        wilt verwijderen? Dit kan niet ongedaan worden gemaakt.
                    </AlertDialogDescription>
                </AlertDialogHeader>

                <AlertDialogFooter>
                    <AlertDialogCancel>Annuleren</AlertDialogCancel>
                    <AlertDialogAction
                        class="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        @click="deleteColleague"
                    >
                        Verwijderen
                    </AlertDialogAction>
                </AlertDialogFooter>
            </AlertDialogContent>
        </AlertDialog>
    </div>
</template>
