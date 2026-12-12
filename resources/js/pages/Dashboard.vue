<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, Link as InertiaLink, router } from '@inertiajs/vue3';
import type { Link as LinkType } from '@/types/link';

const props = defineProps<{
    links: LinkType[];
    username: string | null;
}>();

const linkForm = useForm({
    title: '',
    url: '',
    username: props.username || '',
});

const submit = () => {
    linkForm.post('/links', {
        onSuccess: () => linkForm.reset('title', 'url'),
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
        onSuccess: () => cancelEdit(),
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

    <div class="mx-auto max-w-2xl p-8">
        <h1 class="mb-2 text-3xl font-bold">My LinkSpace</h1>
        <p class="mb-6 text-gray-500">Manage your links and public profile.</p>

        <div
            v-if="username"
            class="mb-8 flex items-center justify-between rounded-lg border border-green-200 bg-green-50 p-4"
        >
            <span class="font-medium text-green-800"
                >Your public page is live!</span
            >
            <InertiaLink
                :href="`/u/${username}`"
                target="_blank"
                class="flex items-center gap-1 font-bold text-green-700 underline"
            >
                /u/{{ username }}
            </InertiaLink>
        </div>

        <form
            @submit.prevent="submit"
            class="mb-8 flex flex-col gap-4 rounded-xl border bg-white p-6 shadow-sm"
        >
            <h2 class="text-xl font-bold">Add New Link</h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-bold">Username</label>
                    <input
                        v-model="linkForm.username"
                        type="text"
                        class="w-full rounded border p-2"
                        placeholder="e.g. rushikesh"
                    />
                    <p
                        v-if="linkForm.errors.username"
                        class="mt-1 text-xs text-red-500"
                    >
                        {{ linkForm.errors.username }}
                    </p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-bold">Title</label>
                    <input
                        v-model="linkForm.title"
                        type="text"
                        class="w-full rounded border p-2"
                        placeholder="e.g. My GitHub"
                    />
                    <p
                        v-if="linkForm.errors.title"
                        class="mt-1 text-xs text-red-500"
                    >
                        {{ linkForm.errors.title }}
                    </p>
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-bold">URL</label>
                <input
                    v-model="linkForm.url"
                    type="url"
                    class="w-full rounded border p-2"
                    placeholder="https://..."
                />
                <p v-if="linkForm.errors.url" class="mt-1 text-xs text-red-500">
                    {{ linkForm.errors.url }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="linkForm.processing"
                class="mt-2 rounded bg-blue-600 p-2 font-bold text-white hover:bg-blue-700 disabled:opacity-50"
            >
                Add Link
            </button>
        </form>

        <div class="flex flex-col gap-4">
            <h2 class="text-xl font-bold">Your Links</h2>

            <div
                v-if="links.length === 0"
                class="rounded-lg border bg-gray-50 p-4 text-center text-gray-500 italic"
            >
                No links added yet. Add your first link above!
            </div>

            <div
                v-for="link in links"
                :key="link.id"
                class="rounded-xl border bg-white p-4 shadow-sm"
            >
                <div
                    v-if="editingId !== link.id"
                    class="flex items-center justify-between"
                >
                    <div>
                        <h3 class="text-lg font-bold">{{ link.title }}</h3>
                        <a
                            :href="link.url"
                            target="_blank"
                            class="text-sm text-blue-500 hover:underline"
                            >{{ link.url }}</a
                        >
                    </div>
                    <div class="flex gap-3">
                        <button
                            @click="startEdit(link)"
                            class="text-sm font-semibold text-blue-500 hover:text-blue-700"
                        >
                            Edit
                        </button>
                        <button
                            @click="deleteLink(link.id)"
                            class="text-sm font-semibold text-red-500 hover:text-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>

                <div v-else class="flex flex-col gap-3">
                    <input
                        v-model="editForm.title"
                        type="text"
                        class="rounded border p-2"
                        placeholder="Title"
                    />
                    <p
                        v-if="editForm.errors.title"
                        class="text-xs text-red-500"
                    >
                        {{ editForm.errors.title }}
                    </p>

                    <input
                        v-model="editForm.url"
                        type="url"
                        class="rounded border p-2"
                        placeholder="URL"
                    />
                    <p v-if="editForm.errors.url" class="text-xs text-red-500">
                        {{ editForm.errors.url }}
                    </p>

                    <div class="flex gap-2">
                        <button
                            @click="submitEdit(link.id)"
                            :disabled="editForm.processing"
                            class="rounded bg-green-600 px-4 py-1 text-sm font-bold text-white hover:bg-green-700"
                        >
                            Save
                        </button>
                        <button
                            @click="cancelEdit"
                            class="rounded bg-gray-200 px-4 py-1 text-sm font-bold text-gray-800 hover:bg-gray-300"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
