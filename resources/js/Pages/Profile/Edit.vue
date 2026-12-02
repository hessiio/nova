<script setup lang="ts">
import DeleteUserForm from "./Partials/DeleteUserForm.vue";
import UpdatePasswordForm from "./Partials/UpdatePasswordForm.vue";
import UpdateProfileInformationForm from "./Partials/UpdateProfileInformationForm.vue";
import { Head } from "@inertiajs/vue3";

defineProps<{
  mustVerifyEmail?: boolean;
  status?: string;
}>();
</script>

<template>
  <Head title="Profile" />

  <div class="wrap py-12">
    <h1 class="mb-6 text-2xl">Profile</h1>

    <div class="mx-auto max-w-3xl space-y-6">
      <div class="bg-surface p-4 border border-line sm:rounded-nova sm:p-8">
        <UpdateProfileInformationForm
          :must-verify-email="mustVerifyEmail"
          :status="status"
          class="max-w-xl"
        />
      </div>

      <div class="bg-surface p-4 border border-line sm:rounded-nova sm:p-8">
        <UpdatePasswordForm class="max-w-xl" />
      </div>

      <div class="bg-surface p-4 border border-line sm:rounded-nova sm:p-8">
        <DeleteUserForm class="max-w-xl" />
      </div>
    </div>
  </div>
</template>
