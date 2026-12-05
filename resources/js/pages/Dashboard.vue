<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, Link as InertiaLink, router } from '@inertiajs/vue3';
import type { Link as LinkType } from '@/types/link';

const props = defineProps<{ 
    links: LinkType[], 
    username: string | null 
}>();

const linkForm = useForm({ 
    title: '', 
    url: '', 
    username: props.username || '' 
});

const submit = () => {
    linkForm.post('/links', { 
        onSuccess: () => linkForm.reset('title', 'url') 
    });
};

const editingId = ref<number | null>(null);
const editForm = useForm({ title: '', url: '' });

const startEdit = (link: LinkType) => {
    editingId.value = link.id;
    editForm.title = link.title;
    editForm.url = link.url;
};

const cancelEdit = () => {
    editingId.value = null;
    editForm.reset();
};

const submitEdit = (id: number) => {
    editForm.put(`/links/${id}`, {
        onSuccess: () => cancelEdit()
    });
};

const deleteLink = (id: number) => {
    if (confirm('Are you sure you want to delete this link?')) {
        router.delete(`/links/${id}`);
    }
};
</script>

<template>
    <Head title="Dashboard - LinkSpace" />
    
    <div class="p-8 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-2">My LinkSpace</h1>
        <p class="text-gray-500 mb-6">Manage your links and public profile.</p>

        <div v-if="username" class="mb-8 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center justify-between">
            <span class="text-green-800 font-medium">Your public page is live!</span>
            <InertiaLink :href="`/u/${username}`" target="_blank" class="text-green-700 font-bold underline flex items-center gap-1">
                /u/{{ username }}
            </InertiaLink>
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-4 bg-white p-6 rounded-xl shadow-sm border mb-8">
            <h2 class="text-xl font-bold">Add New Link</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-1">Username</label>
                    <input v-model="linkForm.username" type="text" class="border p-2 w-full rounded" placeholder="e.g. rushikesh" />
                    <p v-if="linkForm.errors.username" class="text-red-500 text-xs mt-1">{{ linkForm.errors.username }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-bold mb-1">Title</label>
                    <input v-model="linkForm.title" type="text" class="border p-2 w-full rounded" placeholder="e.g. My GitHub" />
                    <p v-if="linkForm.errors.title" class="text-red-500 text-xs mt-1">{{ linkForm.errors.title }}</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">URL</label>
                <input v-model="linkForm.url" type="url" class="border p-2 w-full rounded" placeholder="https://..." />
                <p v-if="linkForm.errors.url" class="text-red-500 text-xs mt-1">{{ linkForm.errors.url }}</p>
            </div>

            <button type="submit" :disabled="linkForm.processing" class="bg-blue-600 text-white p-2 rounded font-bold mt-2 hover:bg-blue-700 disabled:opacity-50">
                Add Link
            </button>
        </form>

        <div class="flex flex-col gap-4">
            <h2 class="text-xl font-bold">Your Links</h2>
            
            <div v-if="links.length === 0" class="text-gray-500 italic p-4 text-center border rounded-lg bg-gray-50">
                No links added yet. Add your first link above!
            </div>

            <div v-for="link in links" :key="link.id" class="bg-white p-4 rounded-xl shadow-sm border">
                
                <div v-if="editingId !== link.id" class="flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-lg">{{ link.title }}</h3>
                        <a :href="link.url" target="_blank" class="text-sm text-blue-500 hover:underline">{{ link.url }}</a>
                    </div>
                    <div class="flex gap-3">
                        <button @click="startEdit(link)" class="text-blue-500 hover:text-blue-700 font-semibold text-sm">Edit</button>
                        <button @click="deleteLink(link.id)" class="text-red-500 hover:text-red-700 font-semibold text-sm">Delete</button>
                    </div>
                </div>

                <div v-else class="flex flex-col gap-3">
                    <input v-model="editForm.title" type="text" class="border p-2 rounded" placeholder="Title" />
                    <p v-if="editForm.errors.title" class="text-red-500 text-xs">{{ editForm.errors.title }}</p>

                    <input v-model="editForm.url" type="url" class="border p-2 rounded" placeholder="URL" />
                    <p v-if="editForm.errors.url" class="text-red-500 text-xs">{{ editForm.errors.url }}</p>

                    <div class="flex gap-2">
                        <button @click="submitEdit(link.id)" :disabled="editForm.processing" class="bg-green-600 text-white px-4 py-1 rounded text-sm font-bold hover:bg-green-700">Save</button>
                        <button @click="cancelEdit" class="bg-gray-200 text-gray-800 px-4 py-1 rounded text-sm font-bold hover:bg-gray-300">Cancel</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>