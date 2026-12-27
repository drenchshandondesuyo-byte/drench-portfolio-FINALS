
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string | null;
    project_url: string | null;
    created_at: string;
}

defineProps<{
    projectCount: number;
    latestProjects: Project[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">

        <!-- Welcome -->
        <div>
            <p class="text-sm font-medium text-cyan-500">ADMINISTRATION</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight">
                Welcome back, Drench!
            </h1>
            <p class="mt-2 text-sm text-muted-foreground">
                Here's an overview of your portfolio.
            </p>
        </div>

        <!-- Statistics -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl border border-sidebar-border p-5">
                <p class="text-sm text-muted-foreground">Total Projects</p>
                <p class="mt-3 text-3xl font-bold">{{ projectCount }}</p>
                <p class="mt-2 text-xs text-muted-foreground">
                    Projects saved in your portfolio
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border p-5">
                <p class="text-sm text-muted-foreground">Portfolio Status</p>
                <p class="mt-3 text-2xl font-bold text-green-500">Active</p>
                <p class="mt-2 text-xs text-muted-foreground">
                    Your public portfolio is available
                </p>
            </div>

            <div class="rounded-xl border border-sidebar-border p-5">
                <p class="text-sm text-muted-foreground">Latest Activity</p>
                <p class="mt-3 text-2xl font-bold">
                    {{ latestProjects.length ? 'Updated' : 'No activity' }}
                </p>
                <p class="mt-2 text-xs text-muted-foreground">
                    Based on your saved projects
                </p>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="rounded-xl border border-sidebar-border p-5">
            <h2 class="font-semibold">Quick Actions</h2>
            <p class="mt-1 text-sm text-muted-foreground">
                Manage your portfolio easily.
            </p>

            <div class="mt-4 flex flex-wrap gap-3">
                <Link
                    href="/projects"
                    class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-500"
                >
                    Manage Projects
                </Link>

                <Link
                    href="/"
                    class="rounded-lg border border-sidebar-border px-4 py-2 text-sm font-semibold transition hover:bg-accent"
                >
                    View Public Portfolio
                </Link>
            </div>
        </div>

        <!-- Recent Projects -->
        <div class="rounded-xl border border-sidebar-border p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold">Recent Projects</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Your five most recently saved projects.
                    </p>
                </div>

                <Link
                    href="/projects"
                    class="text-sm font-medium text-cyan-500 hover:underline"
                >
                    View all
                </Link>
            </div>

            <div v-if="latestProjects.length" class="mt-5 divide-y divide-sidebar-border">
                <div
                    v-for="project in latestProjects"
                    :key="project.id"
                    class="py-4 first:pt-0 last:pb-0"
                >
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 class="font-medium">{{ project.title }}</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {{ project.category || 'Uncategorized' }}
                            </p>
                        </div>

                        <span class="text-xs text-muted-foreground">
                            {{ new Date(project.created_at).toLocaleDateString() }}
                        </span>
                    </div>

                    <p class="mt-2 line-clamp-2 text-sm text-muted-foreground">
                        {{ project.description }}
                    </p>
                </div>
            </div>

            <div v-else class="py-10 text-center">
                <p class="font-medium">No projects yet</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add your first project to get started.
                </p>
                <Link
                    href="/projects"
                    class="mt-4 inline-block text-sm font-medium text-cyan-500 hover:underline"
                >
                    Add your first project
                </Link>
            </div>
        </div>

    </div>
</template>
