<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import axios from 'axios'

const props = defineProps<{
    supportedFormats: Record<string, string[]>
}>()

// ── State ──────────────────────────────────────────────────────────
const file              = ref<File | null>(null)
const detectedFormat    = ref<string | null>(null)
const selectedFormat    = ref<string | null>(null)
const conversionId      = ref<number | null>(null)
const completedFormat   = ref<string | null>(null)
const status            = ref<'idle' | 'uploading' | 'processing' | 'done' | 'failed'>('idle')
const errorMessage      = ref<string | null>(null)
const isDragging        = ref(false)
const fileInputKey      = ref(0)
const conversionCache   = ref<Record<string, number>>({})
let   pollInterval: ReturnType<typeof setInterval> | null = null

// ── Computed ───────────────────────────────────────────────────────
const availableFormats = computed(() => {
    if (!detectedFormat.value) return []
    return props.supportedFormats[detectedFormat.value] ?? []
})

const canConvert = computed(() =>
    file.value &&
    detectedFormat.value &&
    selectedFormat.value &&
    status.value === 'idle'
)

// ── File handling ──────────────────────────────────────────────────
function getExtension(filename: string): string {
    return filename.split('.').pop()?.toLowerCase() ?? ''
}

function formatBytes(bytes: number): string {
    if (bytes < 1024) return bytes + ' B'
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB'
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB'
}

function handleFile(incoming: File) {
    reset()
    file.value           = incoming
    detectedFormat.value = getExtension(incoming.name)
}

function onFileInput(e: Event) {
    if (status.value !== 'idle') return 
    const input = e.target as HTMLInputElement
    if (input.files?.[0]) handleFile(input.files[0])
}

function onDrop(e: DragEvent) {
    isDragging.value = false
    const dropped = e.dataTransfer?.files?.[0]
    if (dropped) handleFile(dropped)
}

function reset() {
    console.log('reset called, status was:', status.value)
    stopPolling()
    file.value            = null
    detectedFormat.value  = null
    selectedFormat.value  = null
    conversionId.value    = null
    completedFormat.value = null
    status.value          = 'idle'
    errorMessage.value    = null
    conversionCache.value = {}
    fileInputKey.value++
    console.log('reset done, fileInputKey is now:', fileInputKey.value)
}

// ── Format selection ───────────────────────────────────────────────
function selectFormat(fmt: string) {
    selectedFormat.value = fmt
    stopPolling()

    if (conversionCache.value[fmt]) {
        conversionId.value    = conversionCache.value[fmt]
        completedFormat.value = fmt
        status.value          = 'done'
        errorMessage.value    = null
        return
    }

    conversionId.value    = null
    completedFormat.value = null
    status.value          = 'idle'
    errorMessage.value    = null
}

// ── Conversion ─────────────────────────────────────────────────────
async function submit() {
    if (!canConvert.value || !file.value || !detectedFormat.value || !selectedFormat.value) return

    status.value       = 'uploading'
    errorMessage.value = null

    const form = new FormData()
    form.append('file', file.value)
    form.append('from_format', detectedFormat.value)
    form.append('to_format', selectedFormat.value)

    try {
        const { data } = await axios.post('/tools/converter', form, {
            headers: { 'Content-Type': 'multipart/form-data' },
        })
        conversionId.value = data.id
        status.value       = 'processing'
        startPolling()
    } catch (e: any) {
        status.value       = 'failed'
        errorMessage.value = e.response?.data?.message ?? 'Upload failed.'
    }
}

// ── Polling ────────────────────────────────────────────────────────
function startPolling() {
    pollInterval = setInterval(async () => {
        if (!conversionId.value) return
        try {
            const { data } = await axios.get(`/tools/converter/${conversionId.value}/status`)
            if (data.status === 'done') {
                status.value          = 'done'
                completedFormat.value = selectedFormat.value
                if (selectedFormat.value) {
                    conversionCache.value[selectedFormat.value] = conversionId.value!
                }
                stopPolling()
            } else if (data.status === 'failed') {
                status.value       = 'failed'
                errorMessage.value = data.error_message ?? 'Conversion failed.'
                stopPolling()
            }
        } catch {
            status.value = 'failed'
            stopPolling()
        }
    }, 2000)
}

function stopPolling() {
    if (pollInterval) { clearInterval(pollInterval); pollInterval = null }
}

function downloadFile() {
    window.location.href = `/tools/converter/${conversionId.value}/download`
}
</script>

<template>
    <Head title="File Converter" />
    <AppLayout>
        <div class="max-w-2xl mx-auto px-4 py-12">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-xl font-semibold tracking-tight mb-1">File Converter</h1>
                <p class="text-sm text-muted-foreground">
                    Upload a file, pick an output format, and download the result.
                </p>
            </div>

            <div class="rounded-2xl border border-border bg-card overflow-hidden shadow-sm">

                <!-- ── Drop Zone ───────────────────────────────────── -->
                <div
                class="relative p-5 border-b border-border transition-colors"
                :class="isDragging ? 'bg-primary/5' : 'bg-card'"
                @dragover.prevent="isDragging = true"
                @dragleave="isDragging = false"
                @drop.prevent="onDrop"
            >
                    <!-- Input always on top, never disabled -->
                    <input
                        :key="fileInputKey"
                        type="file"
                        id="file-input"
                        class="absolute inset-0 w-full h-full opacity-0 z-10"
                        :class="status === 'idle' ? 'cursor-pointer' : 'cursor-default pointer-events-none'"
                        @change="onFileInput"
                    />

                    <!-- No file -->
                    <div v-if="!file" class="flex flex-col items-center justify-center py-8 text-center">
                        <svg class="w-10 h-10 text-muted-foreground/40 mb-3" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M20 26V14M14 20l6-6 6 6"/>
                            <path d="M8 28v3a2 2 0 0 0 2 2h20a2 2 0 0 0 2-2v-3"/>
                        </svg>
                        <p class="text-sm font-medium text-foreground mb-1">
                            Drop your file here, or <span class="text-primary">browse</span>
                        </p>
                        <p class="text-xs text-muted-foreground">CSV, JSON, XML, YAML and more</p>
                    </div>

                    <!-- File selected -->
                      <div v-else class="flex items-center gap-3">
                        <span class="font-mono text-xs font-semibold px-2 py-1 rounded-md bg-primary/10 text-primary uppercase tracking-wider">
                            {{ detectedFormat }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ file.name }}</p>
                            <p class="text-xs text-muted-foreground">{{ formatBytes(file.size) }}</p>
                        </div>
                         <button
                            class="p-1.5 rounded-md text-muted-foreground hover:text-destructive hover:bg-destructive/10 transition-colors relative z-20"
                            @click.stop="reset"
                            aria-label="Remove file"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- ── Output Format ───────────────────────────────── -->
                <div class="p-5 border-b border-border bg-background">
                    <p class="text-xs font-semibold uppercase tracking-widest text-muted-foreground mb-3">
                        Output Format
                    </p>

                    <p v-if="!detectedFormat" class="text-xs text-muted-foreground italic">
                        Detect a file above to see available conversions
                    </p>

                    <p v-else-if="availableFormats.length === 0" class="text-xs text-muted-foreground italic">
                        No supported conversions for <span class="font-mono">.{{ detectedFormat }}</span> yet
                    </p>

                    <div v-else class="flex flex-wrap gap-2">
                        <button
                            v-for="fmt in availableFormats"
                            :key="fmt"
                            class="font-mono text-xs font-medium px-3 py-1 rounded-full border transition-all"
                            :class="selectedFormat === fmt
                                ? 'border-primary bg-primary/10 text-primary'
                                : 'border-border text-muted-foreground hover:border-primary/50 hover:text-primary'"
                            @click="selectFormat(fmt)"
                        >
                            {{ fmt.toUpperCase() }}
                        </button>
                    </div>
                </div>

                <!-- ── Actions ─────────────────────────────────────── -->
                <div class="p-5 bg-card">

                    <div v-if="status === 'uploading'" class="flex items-center gap-2 mb-4 text-xs text-muted-foreground">
                        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"/>
                        Uploading…
                    </div>
                    <div v-else-if="status === 'processing'" class="flex items-center gap-2 mb-4 text-xs text-muted-foreground">
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"/>
                        Converting… this may take a moment
                    </div>
                    <div v-else-if="status === 'failed'" class="flex items-center gap-2 mb-4 text-xs text-red-500">
                        <span class="w-2 h-2 rounded-full bg-red-500"/>
                        {{ errorMessage ?? 'Something went wrong.' }}
                    </div>
                    <div v-else-if="status === 'done' && completedFormat === selectedFormat" class="flex items-center gap-2 mb-4 text-xs text-green-600 dark:text-green-400">
                        <span class="w-2 h-2 rounded-full bg-green-500"/>
                        Conversion complete!
                    </div>

                    <div class="flex gap-3">
                        <!-- Convert -->
                        <button
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-medium bg-primary text-primary-foreground transition-opacity disabled:opacity-40"
                            :disabled="!canConvert"
                            @click="submit"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 2v6h-6M3 12a9 9 0 0 1 15-6.7L21 8M3 22v-6h6M21 12a9 9 0 0 1-15 6.7L3 16"/>
                            </svg>
                            Convert
                        </button>

                        <!-- Download -->
                        <button
                            v-if="status === 'done' && completedFormat === selectedFormat"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg text-sm font-medium border border-primary text-primary hover:bg-primary/10 transition-colors"
                            @click="downloadFile"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Download .{{ selectedFormat }}
                        </button>

                        <!-- Reset -->
                        <button
                            v-if="status === 'done' || status === 'failed'"
                            class="py-2.5 px-4 rounded-lg text-sm font-medium border border-border text-muted-foreground hover:bg-muted transition-colors"
                            @click="reset"
                        >
                            Reset
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>