<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { Profile } from '@/types/link'; 

const props = defineProps<{
    profile: Profile; 
}>();
</script>

<template>
    <Head :title="`${profile.name}'s Links`" />
    
    <div class="min-h-screen bg-gray-50 flex flex-col items-center pt-24 p-4">
        
        <div class="w-full max-w-md flex flex-col items-center">
            
            <div class="w-24 h-24 bg-blue-600 text-white rounded-full flex items-center justify-center text-4xl font-bold mb-4 shadow-lg">
                {{ profile.name.charAt(0).toUpperCase() }}
            </div>

            <h1 class="text-3xl font-extrabold text-gray-800 mb-8">{{ profile.name }}</h1>

            <div class="w-full flex flex-col gap-4">
                <a v-for="link in profile.links" :key="link.id" :href="link.url" target="_blank" 
                   class="bg-white w-full p-4 rounded-xl shadow-sm border border-gray-200 text-center font-bold text-gray-700 hover:shadow-md hover:border-blue-300 transition-all duration-200">
                    {{ link.title }}
                </a>
            </div>
            
            <p v-if="profile.links.length === 0" class="text-gray-500 mt-8 italic">
                No links added yet.
            </p>

            <p class="mt-16 text-sm text-gray-400 font-medium">Powered by LinkSpace</p>
        </div>
    </div>
</template>