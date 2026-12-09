<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue';
import { router, usePage } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

defineOptions({
  layout: DashboardLayout,
});

const page = usePage();
const users = page.props.users;

const isTeamleader = Number(page.props.auth.user.role_id) === 1;

const roleIds = reactive(
    Object.fromEntries(
        users.map(user => [user.id, Number(user.role_id)])
    )
);

const saving = ref(false);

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
    <div>
      <h2 class="text-2xl font-bold">Collega's</h2>
      <p class="text-sm text-muted-foreground">
        Overzicht van alle teamleaders en collega's.
      </p>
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
            <select
                v-if="isTeamleader"
                v-model="roleIds[user.id]"
                class="w-full max-w-44 cursor-pointer border-0 border-b border-input bg-transparent px-0 py-2 text-sm text-foreground outline-none focus:border-primary"
            >
              <option :value="1">Teamleader</option>
              <option :value="2">Colleague</option>
            </select>

            <span v-else class="text-sm text-muted-foreground">
        {{ user.role?.name }}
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
  </div>
</template>

