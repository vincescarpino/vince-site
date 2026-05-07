<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

const tools = [
    {
        name: 'File Converter',
        description: 'Convert between images, documents, audio, video and data formats.',
        icon: '⇄',
        href: '/tools/converter',
        badge: 'Ready',
    },
    {
        name: 'Image Resizer',
        description: 'Resize and compress images in bulk.',
        icon: '⊡',
        href: '/tools/image-resizer',
        badge: 'Soon',
    },
    {
        name: 'PDF Tools',
        description: 'Merge, split, and convert PDF files.',
        icon: '⎘',
        href: '/tools/pdf',
        badge: 'Soon',
    },
    {
        name: 'Text Utilities',
        description: 'Format, transform and analyze text.',
        icon: '❡',
        href: '/tools/text',
        badge: 'Soon',
    },
]
</script>

<template>
    <div class="min-h-screen bg-background text-foreground">

        <!-- Hero -->
        <main class="max-w-3xl mx-auto px-4 py-16">
            <div class="mb-12 text-center">
                <h1 class="text-3xl font-semibold tracking-tight mb-3">
                    Simple tools, no ads
                </h1>
                <p class="text-muted-foreground text-sm max-w-md mx-auto">
                    A growing collection of file, text and media utilities.
                    Pick a tool and get to work.
                </p>
            </div>

            <!-- Tool Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <Link
                    v-for="tool in tools"
                    :key="tool.name"
                    :href="tool.href"
                    class="group flex items-start gap-4 rounded-xl border border-border bg-card p-5 hover:border-primary/50 hover:bg-accent/40 transition-all"
                >
                    <div class="text-2xl mt-0.5 select-none">{{ tool.icon }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm font-medium">{{ tool.name }}</span>
                            <span
                                class="text-xs px-2 py-0.5 rounded-full font-medium"
                                :class="tool.badge === 'Ready'
                                    ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                    : 'bg-muted text-muted-foreground'"
                            >
                                {{ tool.badge }}
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground leading-relaxed">
                            {{ tool.description }}
                        </p>
                    </div>
                </Link>
            </div>
        </main>

    </div>
</template>