<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { Profile } from '@/types/link';

const props = defineProps<{
    profile: Profile;
}>();
</script>

<template>
    <Head :title="`${profile.name}'s Links`" />

    <div class="flex min-h-screen flex-col items-center bg-gray-50 p-4 pt-24">
        <div class="flex w-full max-w-md flex-col items-center">
            <div
                class="mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-blue-600 text-4xl font-bold text-white shadow-lg"
            >
                {{ profile.name.charAt(0).toUpperCase() }}
            </div>

            <h1 class="mb-8 text-3xl font-extrabold text-gray-800">
                {{ profile.name }}
            </h1>

            <div class="flex w-full flex-col gap-4">
                <a
                    v-for="link in profile.links"
                    :key="link.id"
                    :href="link.url"
                    target="_blank"
                    class="w-full rounded-xl border border-gray-200 bg-white p-4 text-center font-bold text-gray-700 shadow-sm transition-all duration-200 hover:border-blue-300 hover:shadow-md"
                >
                    {{ link.title }}
                </a>
            </div>

            <p
                v-if="profile.links.length === 0"
                class="mt-8 text-gray-500 italic"
            >
                No links added yet.
            </p>

            <p class="mt-16 text-sm font-medium text-gray-400">
                Powered by LinkSpace
            </p>
        </div>
    </div>
</template>
