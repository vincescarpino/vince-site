<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <div class="min-h-screen bg-background text-foreground">

        <header class="border-b border-border px-6 py-4 flex items-center justify-between">
            <Link href="/" class="font-semibold tracking-tight text-sm hover:opacity-70 transition-opacity">
                vince-code
            </Link>
            <span class="text-xs text-muted-foreground">tools for everyone</span>
        </header>

        <main>
            <slot />
        </main>

    </div>
</template>