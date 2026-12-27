
<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { dashboard, login } from '@/routes';

const mobileMenuOpen = ref(false);

interface Project {
    id: number;
    title: string;
    description: string;
    category: string | null;
    project_url: string | null;
    created_at: string;
}

defineProps<{
    projects: Project[];
}>();
</script>

<template>
    <Head title="Drench Desuyo | Portfolio">
        <meta
            name="description"
            content="The personal portfolio of Drench Shandon U. Desuyo, an Information Systems student and aspiring web developer."
        />
    </Head>

    <div class="min-h-screen bg-[#09090b] text-white selection:bg-cyan-400 selection:text-black">

        
        <!-- Navigation -->
        <header class="sticky top-0 z-50 border-b border-white/10 bg-[#09090b]/90 backdrop-blur-xl">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                <!-- Logo -->
                <a href="#home" class="text-xl font-bold tracking-tight">
                    DRENCH<span class="text-cyan-400">.</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden items-center gap-8 text-sm text-gray-400 md:flex">
                    <a href="#home" class="hover:text-cyan-400">Home</a>
                    <a href="#about" class="hover:text-cyan-400">About</a>
                    <a href="#skills" class="hover:text-cyan-400">Skills</a>
                    <a href="#projects" class="hover:text-cyan-400">Projects</a>
                    <a href="#contact" class="hover:text-cyan-400">Contact</a>
                </div>

                <!-- Mobile Menu Button -->
                <button
                    type="button"
                    class="rounded-lg border border-white/20 px-3 py-2 text-sm text-cyan-300 md:hidden"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Toggle navigation menu"
                >
                    {{ mobileMenuOpen ? '✕ Close' : '☰ Menu' }}
                </button>

                <!-- Desktop Admin Link -->
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="hidden rounded-full border border-cyan-400/50 px-5 py-2 text-sm text-cyan-300 hover:bg-cyan-400 hover:text-black md:inline-flex"
                >
                    Admin Dashboard
                </Link>

                <Link
                    v-else
                    :href="login()"
                    class="hidden rounded-full border border-white/20 px-5 py-2 text-sm hover:border-cyan-400 hover:text-cyan-300 md:inline-flex"
                >
                    Admin Login
                </Link>
            </nav>

            <!-- Mobile Dropdown Menu -->
            <div
                v-if="mobileMenuOpen"
                class="w-full border-b border-white/10 bg-[#09090b] px-6 py-5 md:hidden"
            >
                <div class="flex flex-col gap-5 text-sm text-gray-300">
                    <a href="#home" @click="mobileMenuOpen = false" class="hover:text-cyan-400">Home</a>
                    <a href="#about" @click="mobileMenuOpen = false" class="hover:text-cyan-400">About</a>
                    <a href="#skills" @click="mobileMenuOpen = false" class="hover:text-cyan-400">Skills</a>
                    <a href="#projects" @click="mobileMenuOpen = false" class="hover:text-cyan-400">Projects</a>
                    <a href="#contact" @click="mobileMenuOpen = false" class="hover:text-cyan-400">Contact</a>
                </div>

                <div class="mt-5 border-t border-white/10 pt-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        @click="mobileMenuOpen = false"
                        class="font-medium text-cyan-300"
                    >
                        Admin Dashboard →
                    </Link>

                    <Link
                        v-else
                        :href="login()"
                        @click="mobileMenuOpen = false"
                        class="font-medium text-cyan-300"
                    >
                        Admin Login →
                    </Link>
                </div>
            </div>
        </header>


        <main>
            <!-- Hero -->
            <section id="home" class="mx-auto flex min-h-[85vh] max-w-7xl flex-col justify-center px-6 py-24">
                <div class="max-w-4xl">
                    <p class="mb-6 flex items-center gap-3 text-sm font-medium uppercase tracking-[0.3em] text-cyan-400">
                        <span class="h-px w-10 bg-cyan-400"></span>
                        Information Systems Student
                    </p>

                    <h1 class="text-5xl font-bold leading-tight tracking-tight sm:text-7xl lg:text-8xl">
                        Hi, I'm
                        <span class="block text-cyan-400">Drench Desuyo.</span>
                    </h1>

                    <p class="mt-8 max-w-2xl text-lg leading-relaxed text-gray-400 sm:text-xl">
                        An aspiring web developer passionate about building
                        useful, creative, and user-friendly digital experiences.
                        I enjoy learning new technologies and turning ideas into reality.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <a
                            href="#projects"
                            class="rounded-full bg-cyan-400 px-7 py-3 font-semibold text-black transition hover:bg-cyan-300"
                        >
                            Explore My Work
                        </a>
                        <a
                            href="#contact"
                            class="rounded-full border border-white/20 px-7 py-3 font-semibold transition hover:border-cyan-400 hover:text-cyan-300"
                        >
                            Get in Touch
                        </a>
                    </div>
                </div>

                <div class="mt-20 flex flex-wrap gap-10 border-t border-white/10 pt-8 text-sm text-gray-500">
                    <div>
                        <p class="text-2xl font-bold text-white">01</p>
                        <p>Curiosity</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">02</p>
                        <p>Creativity</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">03</p>
                        <p>Continuous Learning</p>
                    </div>
                </div>
            </section>

            <!-- About -->
            <section id="about" class="border-t border-white/10 bg-[#101014]">
                <div class="mx-auto grid max-w-7xl gap-12 px-6 py-24 md:grid-cols-2 md:items-center">
                    <div>
                        <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">
                            Get to know me
                        </p>
                        <h2 class="text-4xl font-bold sm:text-5xl">
                            About <span class="text-cyan-400">Me.</span>
                        </h2>
                    </div>

                    <div class="space-y-5 text-lg leading-relaxed text-gray-400">
                        <p>
                            I'm Drench Shandon U. Desuyo, an Information Systems
                            student at Caraga State University.
                        </p>
                        <p>
                            I'm interested in web development, database
                            management, and technology. I enjoy exploring how
                            digital solutions can make everyday tasks easier
                            and more efficient.
                        </p>
                        <p>
                            As I continue my journey in technology, I'm focused
                            on improving my skills, gaining practical experience,
                            and creating projects that reflect what I learn.
                        </p>
                        <p class="text-white">
                            My goal is to grow into a capable developer who
                            creates meaningful digital experiences.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Skills -->
            <section id="skills" class="mx-auto max-w-7xl px-6 py-24">
                <div class="mb-12">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">
                        What I work with
                    </p>
                    <h2 class="text-4xl font-bold sm:text-5xl">
                        My <span class="text-cyan-400">Skills.</span>
                    </h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="skill in [
                            'HTML',
                            'CSS',
                            'JavaScript',
                            'C Programming',
                            'Git & GitHub',
                            'Database Management'
                        ]"
                        :key="skill"
                        class="rounded-2xl border border-white/10 bg-[#101014] p-7 transition hover:-translate-y-1 hover:border-cyan-400/60"
                    >
                        <div class="mb-5 h-2 w-10 rounded-full bg-cyan-400"></div>
                        <h3 class="text-xl font-semibold">{{ skill }}</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Learning, practicing, and improving.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="border-y border-white/10 bg-[#101014]">
                <div class="mx-auto max-w-7xl px-6 py-24">
                    <div class="mb-12 flex flex-wrap items-end justify-between gap-5">
                        <div>
                            <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">
                                Selected work
                            </p>
                            <h2 class="text-4xl font-bold sm:text-5xl">
                                My <span class="text-cyan-400">Projects.</span>
                            </h2>
                            <p class="mt-4 text-gray-400">
                                A collection of projects I've worked on and developed.
                            </p>
                        </div>

                        <span class="rounded-full border border-white/10 px-4 py-2 text-sm text-gray-400">
                            {{ projects.length }} project(s)
                        </span>
                    </div>

                    <div
                        v-if="projects.length === 0"
                        class="rounded-2xl border border-dashed border-white/20 p-12 text-center"
                    >
                        <h3 class="text-xl font-semibold">Projects coming soon.</h3>
                        <p class="mt-3 text-gray-500">
                            Check back later to see what I'm working on.
                        </p>
                    </div>

                    <div v-else class="grid gap-6 md:grid-cols-2">
                        <article
                            v-for="project in projects"
                            :key="project.id"
                            class="group rounded-2xl border border-white/10 bg-[#09090b] p-8 transition hover:-translate-y-1 hover:border-cyan-400/50"
                        >
                            <div class="mb-6 flex items-center justify-between">
                                <span class="text-sm font-medium text-cyan-400">
                                    {{ project.category || 'Personal Project' }}
                                </span>
                                <span class="text-sm text-gray-600">
                                    #{{ project.id }}
                                </span>
                            </div>

                            <h3 class="text-2xl font-bold transition group-hover:text-cyan-300">
                                {{ project.title }}
                            </h3>

                            <p class="mt-4 leading-relaxed text-gray-400">
                                {{ project.description }}
                            </p>

                            <a
                                v-if="project.project_url"
                                :href="project.project_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-cyan-400 hover:text-cyan-300"
                            >
                                View Project <span aria-hidden="true">↗</span>
                            </a>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section id="contact" class="mx-auto max-w-7xl px-6 py-24">
                <div class="max-w-3xl">
                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-cyan-400">
                        Let's connect
                    </p>

                    <h2 class="text-4xl font-bold leading-tight sm:text-6xl">
                        Have an idea?
                        <span class="block text-cyan-400">Let's talk.</span>
                    </h2>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-400">
                        I'm always open to learning opportunities, collaborations,
                        and conversations about technology and development.
                    </p>

                    <div class="mt-10 space-y-3 text-gray-400">
                        <p>
                            <span class="font-semibold text-white">Location:</span>
                            Butuan City, Philippines
                        </p>
                        <p>
                            <span class="font-semibold text-white">University:</span>
                            Caraga State University
                        </p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-6 py-8 text-sm text-gray-500 sm:flex-row">
                <p>© {{ new Date().getFullYear() }} Drench Desuyo. All rights reserved.</p>
                <a href="#home" class="hover:text-cyan-400">Back to top ↑</a>
            </div>
        </footer>
    </div>
</template>
