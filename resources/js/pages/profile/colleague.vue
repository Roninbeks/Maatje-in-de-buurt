<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue';
import { router, usePage, useForm } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';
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
const currentUserId = page.props.auth.user.id;
const roles = page.props.roles;

const isTeamleader = computed(() =>
    page.props.auth.user.role?.name === 'teamleader'
);
const showCreateModal = ref(false);
const temporaryPassword = ref(null);

const roleIds = reactive(
    Object.fromEntries(
        users.map(user => [user.id, Number(user.role_id)])
    )
);

const saving = ref(false);

const colleagueForm = useForm({
  name: '',
  email: '',
});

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
function saveRoles() {
  saving.value = true;

  router.post('/colleagues/roles', {
    role_ids: { ...roleIds },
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
  <div class="space-y-5">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold">Collega's</h2>
        <p class="text-sm text-muted-foreground">
          Overzicht van alle teamleaders en collega's.
        </p>
      </div>

      <button
          v-if="isTeamleader"
          type="button"
          @click="showCreateModal = true"
          class="cursor-pointer rounded-md bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90"
      >
        Collega toevoegen
      </button>
    </div>


    <div class="overflow-x-auto rounded-lg border bg-background">
      <table class="w-full min-w-[700px] table-fixed text-left">
        <colgroup>
          <col class="w-[24%]" />
          <col class="w-[60%]" />
          <col class="w-[16%]" />
        </colgroup>

        <thead>
        <tr class="border-b bg-muted/50">
          <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
            Naam
          </th>
          <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
            E-mail
          </th>
          <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
            Rol
          </th>
        </tr>
        </thead>

        <tbody>
        <tr
            v-for="user in users"
            :key="user.id"
            class="border-b transition-colors last:border-0 hover:bg-muted/30"
        >
          <td class="px-5 py-5 font-medium">
            {{ user.name }}
          </td>

          <td class="px-5 py-5 text-sm text-muted-foreground">
            {{ user.email }}
          </td>

          <td class="px-5 py-5">
            <Select
                v-if="isTeamleader && user.id !== currentUserId"
                :model-value="String(roleIds[user.id])"
                @update:model-value="value => roleIds[user.id] = Number(value)"
            >
              <SelectTrigger class="w-full max-w-44">
                <SelectValue placeholder="Selecteer rol" />
              </SelectTrigger>

              <SelectContent
                  position="popper"
                  :side-offset="4"
                  class="z-[100] min-w-[180px]"
              >
                <SelectItem
                    v-for="role in roles"
                    :key="role.id"
                    :value="String(role.id)"
                >
                  {{ role.name === 'teamleader' ? 'Teamleider' : 'Collega' }}
                </SelectItem>
              </SelectContent>
            </Select>

            <span v-else class="text-sm text-muted-foreground">
                {{ user.role?.name === 'teamleader' ? 'Teamleider' : 'Collega' }}
            </span>
          </td>
        </tr>

        <tr v-if="!users.length">
          <td
              colspan="3"
              class="p-8 text-center text-sm text-muted-foreground"
          >
            Geen gebruikers gevonden.
          </td>
        </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isTeamleader" class="flex justify-end">
      <button
          type="button"
          @click="saveRoles"
          :disabled="saving"
          class="cursor-pointer rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
      >
        {{ saving ? 'Opslaan...' : 'Wijzigingen opslaan' }}
      </button>
    </div>
    <div
        v-if="showCreateModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @click.self="showCreateModal = false"
    >
      <div class="w-full max-w-md rounded-lg border bg-background p-6 shadow-lg">
        <div class="mb-6">
          <h3 class="text-xl font-semibold">
            {{ temporaryPassword ? 'Account aangemaakt!' : 'Account aanmaken' }}
          </h3>

          <p class="mt-1 text-sm text-muted-foreground">
            {{ temporaryPassword
              ? 'Deel het tijdelijke wachtwoord met de nieuwe collega.'
              : 'Maak een nieuw account aan voor een collega.'
            }}
          </p>
        </div>

        <template v-if="!temporaryPassword">
          <form @submit.prevent="createColleague" class="space-y-4">
            <div class="space-y-2">
              <label for="name" class="text-sm font-medium">Naam</label>
              <input
                  id="name"
                  v-model="colleagueForm.name"
                  type="text"
                  required
                  placeholder="Naam van de collega"
                  class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:border-primary"
              />
              <p v-if="colleagueForm.errors.name" class="text-sm text-destructive">
                {{ colleagueForm.errors.name }}
              </p>
            </div>

            <div class="space-y-2">
              <label for="email" class="text-sm font-medium">E-mailadres</label>
              <input
                  id="email"
                  v-model="colleagueForm.email"
                  type="email"
                  required
                  placeholder="naam@example.nl"
                  class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:border-primary"
              />
              <p v-if="colleagueForm.errors.email" class="text-sm text-destructive">
                {{ colleagueForm.errors.email }}
              </p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
              <button
                  type="button"
                  @click="showCreateModal = false"
                  class="rounded-md border px-4 py-2 text-sm font-medium hover:bg-muted"
              >
                Annuleren
              </button>

              <button
                  type="submit"
                  :disabled="colleagueForm.processing"
                  class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
              >
                {{ colleagueForm.processing ? 'Aanmaken...' : 'Account aanmaken' }}
              </button>
            </div>
          </form>
        </template>

        <div v-else class="space-y-4">

          <div class="space-y-2">
            <label class="text-sm font-medium">Tijdelijk wachtwoord</label>

            <div class="flex gap-2">
              <input
                  :value="temporaryPassword"
                  readonly
                  class="min-w-0 flex-1 rounded-md border border-input bg-muted px-3 py-2 text-sm font-mono"
              />

              <button
                  type="button"
                  @click="copyPassword"
                  class="rounded-md border px-3 py-2 text-sm hover:bg-muted"
              >
                Kopiëren
              </button>
            </div>
          </div>

          <div class="flex justify-end">
            <button
                type="button"
                @click="showCreateModal = false; temporaryPassword = null"
                class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
            >
              Sluiten
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

