<script setup lang="ts">
import RSVPForm from '../RSVPForm.vue';

defineProps<{
  invitationData: any;
}>();

const getImageUrl = (path: string) => {
  if (!path) return 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200q=80';
  return `http://localhost:8000/storage/${path}`;
};
</script>

<template>
  <div class="min-h-screen bg-white text-slate-800 font-sans">
    <div class="max-w-5xl mx-auto px-6 py-20 flex flex-col md:flex-row gap-12 items-center">
      <div class="md:w-1/2 space-y-6">
        <h1 class="text-5xl font-black uppercase leading-tight">{{ invitationData.title }}</h1>
        <p class="text-xl text-slate-500 uppercase tracking-widest border-l-4 border-indigo-600 pl-4">
          Save the Date: {{ new Date(invitationData.event_date).toLocaleDateString() }}
        </p>
        <p class="text-lg leading-relaxed">
          {{ invitationData.description || 'Simpan tanggalnya dan bergabunglah dengan kami merayakan hari bahagia ini.' }}
        </p>
        <div class="pt-6">
          <a :href="invitationData.location_url" target="_blank" class="px-8 py-3 bg-indigo-600 text-white rounded-full font-bold hover:bg-indigo-700 transition">
            LOKASI ACARA
          </a>
        </div>
      </div>
      <div class="md:w-1/2 rounded-2xl overflow-hidden shadow-2xl">
        <img :src="getImageUrl(invitationData.cover_image)" class="w-full h-[500px] object-cover" alt="Event" />
      </div>
    </div>

    <!-- RSVP Section -->
    <div class="bg-indigo-50 py-24">
      <div class="max-w-md mx-auto px-6">
        <RSVPForm :slug="invitationData.slug" />
      </div>
    </div>

     <!-- Guest Book -->
     <div v-if="invitationData.rsvps?.length > 0" class="py-24 max-w-3xl mx-auto px-6">
         <h2 class="text-3xl font-bold mb-12 text-center">Buku Tamu</h2>
         <div class="space-y-4">
            <div v-for="rsvp in invitationData.rsvps" :key="rsvp.id" class="p-6 border-b border-gray-100 flex gap-4">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center font-bold text-indigo-600 shrink-0">
                    {{ rsvp.name[0] }}
                </div>
                <div>
                     <p class="font-bold">{{ rsvp.name }}</p>
                     <p class="text-gray-600 mt-1 italic">"{{ rsvp.message }}"</p>
                </div>
            </div>
         </div>
      </div>

    <footer class="py-12 text-center text-slate-400">
      © 2026 MariHadir. All rights reserved.
    </footer>
  </div>
</template>
