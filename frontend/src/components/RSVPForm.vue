<script setup lang="ts">
import { ref } from 'vue';
import api from '../utils/axios';

const props = defineProps<{
  slug: string;
}>();

const emit = defineEmits(['submitted']);

const form = ref({
  name: '',
  guest_count: 1,
  message: '',
});

const isLoading = ref(false);
const isSuccess = ref(false);

const submitRSVP = async () => {
  isLoading.value = true;
  try {
    await api.post(`/invitations/public/${props.slug}/rsvp`, form.value);
    isSuccess.value = true;
    emit('submitted');
  } catch (err) {
    alert('Gagal mengirim konfirmasi');
  } finally {
    isLoading.value = false;
  }
};
</script>

<template>
  <div class="rounded-xl bg-white p-6 shadow-lg dark:bg-gray-800">
    <div v-if="isSuccess" class="text-center py-8">
      <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600">
        ✓
      </div>
      <h3 class="mt-4 text-lg font-bold">Terima Kasih!</h3>
      <p class="text-gray-500">Konfirmasi kehadiran Anda telah tersimpan.</p>
    </div>

    <form v-else @submit.prevent="submitRSVP" class="space-y-4">
      <h3 class="text-xl font-bold dark:text-white">Konfirmasi Kehadiran</h3>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
        <input
          v-model="form.name"
          type="text"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
          placeholder="Nama Anda"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah Tamu</label>
        <input
          v-model="form.guest_count"
          type="number"
          min="1"
          required
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pesan / Doa</label>
        <textarea
          v-model="form.message"
          rows="3"
          class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white"
          placeholder="Tulis ucapan..."
        ></textarea>
      </div>

      <button
        type="submit"
        :disabled="isLoading"
        class="w-full rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 disabled:opacity-50"
      >
        {{ isLoading ? 'Mengirim...' : 'Kirim Konfirmasi' }}
      </button>
    </form>
  </div>
</template>
