<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{ projects: any[] }>();

const name = 'Bert Denzel G. Elegino';
const profile = 'IT student at Caraga State University. I build web applications.';
const skills = ['HTML', 'CSS', 'JavaScript', 'Vue', 'Laravel'];
</script>

<template>
    <Head title="Portfolio" />

    <main class="mx-auto max-w-4xl space-y-10 p-6">
        <nav class="text-right">
            <Link href="/dashboard" class="underline">Owner Sign In</Link>
        </nav>

        <header>
            <h1 class="text-3xl font-bold">{{ name }}</h1>
            <p class="mt-2">{{ profile }}</p>
        </header>

        <section>
            <h2 class="mb-3 text-xl font-semibold">Skills</h2>
            <ul class="flex flex-wrap gap-2">
                <li v-for="skill in skills" :key="skill" class="rounded-full border px-3 py-1">
                    {{ skill }}
                </li>
            </ul>
        </section>

        <section>
            <h2 class="mb-3 text-xl font-semibold">Projects</h2>
            <p v-if="!projects.length">No projects yet.</p>

            <div class="grid gap-4 sm:grid-cols-2">
                <article v-for="p in projects" :key="p.id" class="rounded-lg border p-4">
                    <h3 class="font-semibold">{{ p.title }}</h3>
                    <p class="text-sm opacity-70">{{ p.category }}</p>
                    <p class="mt-2">{{ p.description }}</p>
                    <a v-if="p.project_url" :href="p.project_url" target="_blank" rel="noopener" class="mt-2 inline-block underline">
                        View project
                    </a>
                </article>
            </div>
        </section>
    </main>
</template>