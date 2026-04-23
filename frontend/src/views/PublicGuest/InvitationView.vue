<script setup lang="ts">
import { ref, onMounted, defineAsyncComponent } from 'vue';
import { useRoute } from 'vue-router';
import api from '../../utils/axios';

const ElegantTemplate = defineAsyncComponent(() => import('../../components/templates/ElegantTemplate.vue'));
const MinimalistTemplate = defineAsyncComponent(() => import('../../components/templates/MinimalistTemplate.vue'));

const route = useRoute();
const invitation = ref<any>(null);
const isLoading = ref(true);

onMounted(async () => {
  try {
    const { data } = await api.get(`/invitations/public/${route.params.slug}`);
    invitation.value = data.data;
    document.title = `Undangan: ${invitation.value.title}`;
  } catch (err) {
    console.error(err);
  } finally {
    isLoading.value = false;
  }
});
</script>

<template>
  <div v-if="isLoading" class="flex min-h-screen items-center justify-center bg-white dark:bg-gray-900">
    <div class="text-center">
      <div class="h-12 w-12 animate-spin rounded-full border-4 border-indigo-600 border-t-transparent mx-auto"></div>
      <p class="mt-4 text-gray-500">Menyiapkan undangan...</p>
    </div>
  </div>

  <div v-else-if="invitation">
    <component
      :is="invitation.template_id === 1 ? ElegantTemplate : MinimalistTemplate"
      :invitationData="invitation"
    />
  </div>

  <div v-else class="flex min-h-screen items-center justify-center bg-gray-50 dark:bg-gray-900">
    <div class="text-center">
      <h1 class="text-6xl font-black text-gray-200 dark:text-gray-800">404</h1>
      <p class="mt-4 text-xl text-gray-600 dark:text-gray-400">Undangan tidak ditemukan</p>
      <router-link to="/" class="mt-6 inline-block text-indigo-600">Ke Beranda</router-link>
    </div>
  </div>
</template>
