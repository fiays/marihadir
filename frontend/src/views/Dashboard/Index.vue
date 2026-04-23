<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { useRouter } from 'vue-router';
import api from '../../utils/axios';

const auth = useAuthStore();
const router = useRouter();
const invitations = ref<any[]>([]);
const isLoading = ref(true);

const fetchInvitations = async () => {
  try {
    const { data } = await api.get('/invitations');
    invitations.value = data.data;
  } catch (err) {
    console.error(err);
  } finally {
    isLoading.value = false;
  }
};

const handleLogout = async () => {
  await auth.logout();
  router.push('/login');
};

const deleteInvitation = async (id: number) => {
  if (!confirm('Apakah Anda yakin ingin menghapus undangan ini?')) return;
  try {
    await api.delete(`/invitations/${id}`);
    fetchInvitations();
  } catch (err) {
    alert('Gagal menghapus undangan');
  }
};

onMounted(fetchInvitations);
</script>

<template>
  <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
    <nav class="bg-white shadow dark:bg-gray-800">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
          <div class="flex items-center">
            <h1 class="text-xl font-bold text-indigo-600 dark:text-indigo-400">MariHadir Dashboard</h1>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700 dark:text-gray-300">Halo, {{ auth.user?.name }}</span>
            <button @click="handleLogout" class="rounded px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
              Keluar
            </button>
          </div>
        </div>
      </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
      <div class="mb-8 flex items-center justify-between">
        <h2 class="text-2xl font-bold dark:text-white">Daftar Undangan</h2>
        <router-link
          to="/dashboard/create"
          class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
        >
          Buat Undangan Baru
        </router-link>
      </div>

      <div v-if="isLoading" class="flex justify-center p-12">
        <p class="animate-pulse text-gray-500">Memuat data...</p>
      </div>

      <div v-else-if="invitations.length === 0" class="rounded-lg bg-white p-12 text-center dark:bg-gray-800">
        <p class="text-gray-500 dark:text-gray-400">Belum ada undangan yang dibuat.</p>
        <router-link to="/dashboard/create" class="mt-4 inline-block text-indigo-600 hover:underline">Mulai buat sekarang</router-link>
      </div>

      <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div v-for="inv in invitations" :key="inv.id" class="rounded-xl bg-white p-6 shadow-sm dark:bg-gray-800">
          <h3 class="text-lg font-bold dark:text-white">{{ inv.title }}</h3>
          <p class="mt-2 text-sm text-gray-500">{{ new Date(inv.event_date).toLocaleDateString() }}</p>
          <div class="mt-4 flex items-center space-x-2">
            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
              {{ inv.template?.name || 'Template' }}
            </span>
          </div>
          <div class="mt-6 flex justify-between border-t pt-4 dark:border-gray-700">
            <router-link :to="`/invitation/${inv.slug}`" target="_blank" class="text-xs text-gray-500 hover:text-indigo-600">
              Lihat Preview
            </router-link>
            <div class="flex space-x-2">
              <router-link :to="`/dashboard/edit/${inv.slug}`" class="text-xs text-blue-600 hover:underline">Edit</router-link>
              <button @click="deleteInvitation(inv.id)" class="text-xs text-red-600 hover:underline">Hapus</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>
