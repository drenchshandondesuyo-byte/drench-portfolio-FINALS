<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string | null;
    project_url: string | null;
    created_at: string;
}

interface ProjectForm {
    title: string;
    description: string;
    category: string;
    project_url: string;
}

const page = usePage();

const serverErrors = computed(() => page.props.errors ?? {});

const props = defineProps<{
    projects: Project[];
}>();

const editing = ref(false);
const editingId = ref<number | null>(null);
const formKey = ref(0);

const emptyForm = (): ProjectForm => ({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

const formValues = ref<ProjectForm>(emptyForm());

function submitProject(data: ProjectForm) {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            cancelEdit();
        },
    };

    if (editing.value && editingId.value !== null) {
        router.put(`/projects/${editingId.value}`, { ...data }, options);
    } else {
        router.post('/projects', { ...data }, options);
    } 
}

function editProject(project: Project) {
    editing.value = true;
    editingId.value = project.id;

    formValues.value = {
        title: project.title,
        description: project.description,
        category: project.category ?? '',
        project_url: project.project_url ?? '',
    };

    formKey.value++;
}

function cancelEdit() {
    editing.value = false;
    editingId.value = null;
    formValues.value = emptyForm();
    formKey.value++;
}

function deleteProject(id: number) {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`, {
            preserveScroll: true,
        });
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manage Projects',
                href: '/projects',
            },
        ],
    },
});
</script>

<template>
    <Head title="Manage Projects" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <header>
            <h1 class="text-2xl font-semibold tracking-tight">
                Manage Projects
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Add, edit, and organize the projects displayed on your portfolio.
            </p>
        </header>

        <section class="rounded-xl border bg-card p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold">
                {{ editing ? 'Edit Project' : 'Add New Project' }}
            </h2>

            <FormKit
                type="form"
                :key="formKey"
                :value="formValues"
                :submit-label="editing ? 'Save Changes' : 'Add Project'"
                :classes="{
                    form: 'flex flex-col gap-4',
                    actions: 'mt-2',
                    submit: 'rounded-lg bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground hover:opacity-90',
                }"
                @submit="submitProject"
            >
                <FormKit
                    type="text"
                    name="title"
                    label="Project Title"
                    placeholder="Enter project title"
                    validation="required|length:1,255"
                    :classes="{
                        outer: 'flex flex-col gap-1',
                        label: 'text-sm font-medium',
                        input: 'w-full rounded-lg border bg-background px-3 py-2 text-sm',
                        message: 'text-sm text-destructive',
                    }"
                />

                <p
                    v-if="serverErrors.title"
                    class="text-sm text-destructive"
                >
                    {{ serverErrors.title }}
                </p>

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    placeholder="Describe your project..."
                    validation="required"
                    :classes="{
                        outer: 'flex flex-col gap-1',
                        label: 'text-sm font-medium',
                        input: 'min-h-28 w-full rounded-lg border bg-background px-3 py-2 text-sm',
                        message: 'text-sm text-destructive',
                    }"
                />

                <p v-if="serverErrors.description" class="text-sm text-destructive">
                    {{ serverErrors.description }}
                </p>

                <FormKit
                    type="text"
                    name="category"
                    label="Category"
                    placeholder="e.g. Web Development, Database"
                    :classes="{
                        outer: 'flex flex-col gap-1',
                        label: 'text-sm font-medium',
                        input: 'w-full rounded-lg border bg-background px-3 py-2 text-sm',
                    }"
                />

                <p v-if="serverErrors.category" class="text-sm text-destructive">
                    {{ serverErrors.category }}
                </p>

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL"
                    placeholder="https://example.com"
                    :classes="{
                        outer: 'flex flex-col gap-1',
                        label: 'text-sm font-medium',
                        input: 'w-full rounded-lg border bg-background px-3 py-2 text-sm',
                        message: 'text-sm text-destructive',
                    }"
                />

                <p v-if="serverErrors.project_url" class="text-sm text-destructive">
                    {{ serverErrors.project_url }}
                </p>

                <div v-if="editing" class="flex gap-3">
                    <button
                        type="button"
                        class="rounded-lg border px-5 py-2.5 text-sm"
                        @click="cancelEdit"
                    >
                        Cancel
                    </button>
                </div>
            </FormKit>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Saved Projects</h2>
                <span class="text-sm text-muted-foreground">
                    {{ props.projects.length }} project(s)
                </span>
            </div>

            <div
                v-if="props.projects.length === 0"
                class="rounded-xl border border-dashed p-10 text-center"
            >
                <h3 class="font-medium">No projects yet</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add your first project using the form above.
                </p>
            </div>

            <div v-else class="grid gap-4 md:grid-cols-2">
                <article
                    v-for="project in props.projects"
                    :key="project.id"
                    class="rounded-xl border bg-card p-5 shadow-sm"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span
                                v-if="project.category"
                                class="text-xs font-medium text-muted-foreground"
                            >
                                {{ project.category }}
                            </span>

                            <h3 class="mt-1 font-semibold">
                                {{ project.title }}
                            </h3>
                        </div>

                        <span class="text-xs text-muted-foreground">
                            #{{ project.id }}
                        </span>
                    </div>

                    <p class="mt-3 whitespace-pre-line text-sm text-muted-foreground">
                        {{ project.description }}
                    </p>

                    <a
                        v-if="project.project_url"
                        :href="project.project_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-3 inline-block text-sm text-primary underline"
                    >
                        View Project
                    </a>

                    <div class="mt-5 flex gap-2 border-t pt-4">
                        <button
                            type="button"
                            class="rounded-lg border px-4 py-2 text-sm hover:bg-muted"
                            @click="editProject(project)"
                        >
                            Edit
                        </button>

                        <button
                            type="button"
                            class="rounded-lg border border-destructive/30 px-4 py-2 text-sm text-destructive hover:bg-destructive/10"
                            @click="deleteProject(project.id)"
                        >
                            Delete
                        </button>
                    </div>
                </article>
            </div>
        </section>
    </div>
</template>
