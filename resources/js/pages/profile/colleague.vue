<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue';
import {router, usePage, useForm} from '@inertiajs/vue3';
import {computed, reactive, ref} from 'vue';

import {Button} from '@/components/ui/button';
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from '@/components/ui/card';

import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table';

import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog';

import {Input} from '@/components/ui/input';
import {Label} from '@/components/ui/label';

import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select';

defineOptions({
  layout: DashboardLayout,
});

const page = usePage();
const users = page.props.users;
const roles = page.props.roles;
const currentUserId = page.props.auth.user.id;

const teamleaderRole = roles.find(role => role.name === 'teamleader');

const isTeamleader = computed(() =>
    teamleaderRole &&
    Number(page.props.auth.user.role_id) === Number(teamleaderRole.id)
);
const showCreateModal = ref(false);
const temporaryPassword = ref(null);
const saving = ref(false);

const roleIds = reactive(
    Object.fromEntries(
        users.map(user => [user.id, Number(user.role_id)])
    )
);

const colleagueForm = useForm({
  name: '',
  email: '',
});

function roleLabel(roleName) {
  const labels = {
    teamleader: 'Teamleider',
    colleague: 'Collega',
  };

  return labels[roleName] ?? roleName;
}

function createColleague() {
  colleagueForm.post('/colleagues/create', {
    preserveScroll: true,
    onSuccess: (page) => {
      temporaryPassword.value =
          page.props.flash?.temporaryPassword ?? null;

      colleagueForm.reset();
    },
  });
}

function copyPassword() {
  navigator.clipboard.writeText(temporaryPassword.value);
}

function closeCreateModal() {
  showCreateModal.value = false;
  temporaryPassword.value = null;
  colleagueForm.reset();
  colleagueForm.clearErrors();
}

function saveRoles() {
  saving.value = true;

  router.post('/colleagues/roles', {
    role_ids: {...roleIds},
  }, {
    preserveScroll: true,
    onSuccess: () => {
      saving.value = false;
    },
    onError: (errors) => {
      console.error(errors);
      saving.value = false;
    },
    onFinish: () => {
      saving.value = false;
    },
  });
}
</script>

<template>
  <div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="space-y-1">
        <h2 class="text-2xl font-bold tracking-tight">
          Collega's
        </h2>

        <p class="text-sm text-muted-foreground">
          Overzicht van alle teamleaders en collega's.
        </p>
      </div>

      <Button
          v-if="isTeamleader"
          @click="showCreateModal = true"
      >
        <span class="mr-2">+</span>
        Collega toevoegen
      </Button>
    </div>

    <Card class="hidden md:block">
      <CardHeader>
        <CardTitle>Teamoverzicht</CardTitle>
        <CardDescription>
          Beheer de collega's en hun rollen.
        </CardDescription>
      </CardHeader>

      <CardContent>
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Naam</TableHead>
              <TableHead>E-mail</TableHead>
              <TableHead>Rol</TableHead>
            </TableRow>
          </TableHeader>

          <TableBody>
            <TableRow
                v-for="user in users"
                :key="user.id"
            >
              <TableCell class="font-medium">
                {{ user.name }}
              </TableCell>

              <TableCell class="text-muted-foreground">
                {{ user.email }}
              </TableCell>

              <TableCell>
                <Select
                    v-if="isTeamleader && user.id !== currentUserId"
                    :model-value="String(roleIds[user.id])"
                    @update:model-value="value => roleIds[user.id] = Number(value)"
                >
                  <SelectTrigger class="w-full max-w-44">
                    <SelectValue placeholder="Selecteer rol"/>
                  </SelectTrigger>

                  <SelectContent
                      position="popper"
                      class="z-[100]"
                  >
                    <SelectItem
                        v-for="role in roles"
                        :key="role.id"
                        :value="String(role.id)"
                    >
                      {{ roleLabel(role.name) }}
                    </SelectItem>
                  </SelectContent>
                </Select>

                <span
                    v-else
                    class="block py-2 text-sm text-muted-foreground"
                >
                    {{ roleLabel(user.role?.name) }}
                </span>
              </TableCell>
            </TableRow>

            <TableRow v-if="!users.length">
              <TableCell
                  colspan="3"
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
      <Card
          v-for="user in users"
          :key="user.id"
      >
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
                v-if="isTeamleader && user.id !== currentUserId"
                :model-value="String(roleIds[user.id])"
                @update:model-value="value => roleIds[user.id] = Number(value)"
            >
              <SelectTrigger class="w-full">
                <SelectValue placeholder="Selecteer rol"/>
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

            <p
                v-else
                class="text-sm text-muted-foreground"
            >
              {{ roleLabel(user.role?.name) }}
            </p>
          </div>
        </CardContent>
      </Card>

      <Card v-if="!users.length">
        <CardContent class="p-8 text-center text-sm text-muted-foreground">
          Geen gebruikers gevonden.
        </CardContent>
      </Card>
    </div>

    <div
        v-if="isTeamleader"
        class="flex justify-end"
    >
      <Button
          :disabled="saving"
          @click="saveRoles"
      >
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

        <form
            v-if="!temporaryPassword"
            @submit.prevent="createColleague"
            class="space-y-4"
        >
          <div class="space-y-2">
            <Label for="name">Naam</Label>

            <Input
                id="name"
                v-model="colleagueForm.name"
                placeholder="Naam van de collega"
                required
            />

            <p
                v-if="colleagueForm.errors.name"
                class="text-sm text-destructive"
            >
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

            <p
                v-if="colleagueForm.errors.email"
                class="text-sm text-destructive"
            >
              {{ colleagueForm.errors.email }}
            </p>
          </div>

          <DialogFooter>
            <Button
                type="button"
                variant="outline"
                @click="closeCreateModal"
            >
              Annuleren
            </Button>

            <Button
                type="submit"
                :disabled="colleagueForm.processing"
            >
              {{
                colleagueForm.processing
                    ? 'Aanmaken...'
                    : 'Account aanmaken'
              }}
            </Button>
          </DialogFooter>
        </form>

        <div
            v-else
            class="space-y-4"
        >
          <div class="space-y-2">
            <Label for="temporaryPassword">
              Tijdelijk wachtwoord
            </Label>

            <div class="flex gap-2">
              <Input
                  id="temporaryPassword"
                  :model-value="temporaryPassword"
                  readonly
                  class="font-mono"
              />

              <Button
                  type="button"
                  variant="outline"
                  @click="copyPassword"
              >
                Kopiëren
              </Button>
            </div>
          </div>

          <DialogFooter>
            <Button @click="closeCreateModal">
              Sluiten
            </Button>
          </DialogFooter>
        </div>
      </DialogContent>
    </Dialog>

  </div>
</template>
