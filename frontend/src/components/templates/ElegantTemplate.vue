<script setup lang="ts">
import RSVPForm from '../RSVPForm.vue';

defineProps<{
  invitationData: any;
}>();

const getImageUrl = (path: string) => {
  if (!path) return 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200q=80';
  return `http://localhost:8000/storage/${path}`;
};
</script>

<template>
  <div class="min-h-screen bg-[#fdfaf5] text-gray-900 font-serif">
    <!-- Hero Section -->
    <section class="relative h-[80vh] w-full overflow-hidden">
      <img
        :src="getImageUrl(invitationData.cover_image)"
        class="h-full w-full object-cover"
        alt="Wedding Cover"
      />
      <div class="absolute inset-0 bg-black/30 flex items-center justify-center text-center px-4">
        <div class="max-w-4xl animate-fade-in text-white">
          <p class="text-xl uppercase tracking-[0.3em] mb-4">You are invited to the wedding of</p>
          <h1 class="text-6xl md:text-8xl font-thin italic mb-6">{{ invitationData.title }}</h1>
          <p class="text-2xl">{{ new Date(invitationData.event_date).toLocaleDateString(undefined, { dateStyle: 'full' }) }}</p>
        </div>
      </div>
    </section>

    <!-- Details -->
    <section class="py-24 px-4 max-w-4xl mx-auto text-center space-y-16">
      <div class="animate-on-scroll">
        <h2 class="text-4xl mb-8 border-b border-gray-200 pb-8">Acara & Lokasi</h2>
        <p class="text-xl leading-relaxed mb-8">
          {{ invitationData.description || 'Kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam momen spesial kami.' }}
        </p>
        <div class="inline-block p-8 border-2 border-amber-200 rounded-full">
          <p class="text-2xl font-bold mb-2">Pukul {{ new Date(invitationData.event_date).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</p>
          <a :href="invitationData.location_url" target="_blank" class="text-amber-600 hover:text-amber-700 underline">
            Lihat di Google Maps
          </a>
        </div>
      </div>

      <!-- RSVP -->
      <div class="max-w-md mx-auto">
        <RSVPForm :slug="invitationData.slug" />
      </div>

      <!-- Guest Book / RSVPs list if you want, but issue said dashboard -->
      <div v-if="invitationData.rsvps?.length > 0" class="pt-24">
         <h2 class="text-3xl mb-12">Ucapan & Harapan</h2>
         <div class="space-y-6">
            <div v-for="rsvp in invitationData.rsvps" :key="rsvp.id" class="p-6 bg-white rounded-lg shadow-sm">
                <p class="font-bold text-amber-800">{{ rsvp.name }}</p>
                <p class="mt-2 italic">"{{ rsvp.message }}"</p>
            </div>
         </div>
      </div>
    </section>

    <footer class="py-12 bg-white text-center text-gray-400 text-sm">
      Built with MariHadir
    </footer>
  </div>
</template>

<style scoped>
.animate-fade-in {
  animation: fadeIn 2s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
