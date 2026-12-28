<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { FormKit, FormKitProvider, defaultConfig } from '@formkit/vue';
import { ref } from 'vue';

defineProps<{ projects: any[] }>();

const config = defaultConfig();
const data = ref<any>({});
const errors = ref<Record<string, string>>({});
const editingId = ref<number | null>(null);
const formKey = ref(0);

function reset() {
    data.value = {};
    errors.value = {};
    editingId.value = null;
    formKey.value++;
}

function edit(p: any) {
    reset();
    editingId.value = p.id;
    data.value = {
        title: p.title,
        description: p.description,
        category: p.category,
        project_url: p.project_url,
    };
}

function save(values: any) {
    const options = {
        onSuccess: reset,
        onError: (e: any) => (errors.value = e),
    };

    if (editingId.value) {
        router.put(`/projects/${editingId.value}`, values, options);
    } else {
        router.post('/projects', values, options);
    }
}

function destroy(id: number) {
    if (confirm('Delete this project?')) {
        router.delete(`/projects/${id}`, { onSuccess: reset });
    }
}
</script>

<template>
    <div class="max-w-2xl space-y-6 p-4">
        <h1 class="text-2xl font-bold">Manage Projects</h1>

        <FormKitProvider :config="config">
            <FormKit
                :key="formKey"
                v-model="data"
                type="form"
                :submit-label="editingId ? 'Update Project' : 'Add Project'"
                @submit="save"
            >
                <FormKit type="text" name="title" label="Title" />
                <FormKit type="textarea" name="description" label="Description" />
                <FormKit type="text" name="category" label="Category" />
                <FormKit type="text" name="project_url" label="Project URL" />
            </FormKit>
        </FormKitProvider>

        <button v-if="editingId" class="underline" @click="reset">Cancel</button>

        <p v-for="message in errors" :key="message" class="text-red-600">
            {{ message }}
        </p>

        <div v-for="p in projects" :key="p.id" class="rounded border p-3">
            <h2 class="font-semibold">{{ p.title }}</h2>
            <p>{{ p.description }}</p>
            <button class="mr-4 underline" @click="edit(p)">Edit</button>
            <button class="text-red-600 underline" @click="destroy(p.id)">Delete</button>
        </div>
    </div>
</template>

<style scoped>
:deep(label) { display: block; margin-top: 0.75rem; }
:deep(input), :deep(textarea) {
    width: 100%; border: 1px solid #888; border-radius: 6px; padding: 0.5rem;
}
:deep(button[type='submit']) {
    margin-top: 0.75rem; border: 1px solid #888; border-radius: 6px; padding: 0.5rem 1rem;
}
</style>