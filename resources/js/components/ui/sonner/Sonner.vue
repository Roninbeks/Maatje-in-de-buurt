<script lang="ts" setup>
import type { ToasterProps } from 'vue-sonner'
import {
    CircleCheckIcon,
    InfoIcon,
    Loader2Icon,
    OctagonXIcon,
    TriangleAlertIcon,
    XIcon,
} from '@lucide/vue'
import { cn } from '@/lib/utils'
import { Toaster as Sonner } from 'vue-sonner'

const props = defineProps<ToasterProps>()
</script>

<template>
    <Sonner
        v-bind="props"
        :class="cn('toaster group', props.class)"
        :style="{
            '--normal-bg': 'var(--popover)',
            '--normal-text': 'var(--popover-foreground)',
            '--normal-border': 'var(--border)',
            '--border-radius': 'var(--radius)',
        }"
        :toast-options="{
            unstyled: true,
            classes: {
                toast: 'flex items-start gap-3 rounded-xl border border-border bg-popover text-popover-foreground p-4 shadow-xl mb-3',
                title: 'text-sm font-semibold',
                description: 'text-sm text-muted-foreground mt-1',
                actionButton: 'rounded-md bg-primary px-3 py-1.5 text-primary-foreground',
                cancelButton: 'rounded-md bg-muted px-3 py-1.5',
            },
        }"
    >
        <template #success-icon>
            <CircleCheckIcon class="size-5 text-green-500" />
        </template>

        <template #info-icon>
            <InfoIcon class="size-5 text-blue-500" />
        </template>

        <template #warning-icon>
            <TriangleAlertIcon class="size-5 text-yellow-500" />
        </template>

        <template #error-icon>
            <OctagonXIcon class="size-5 text-red-500" />
        </template>

        <template #loading-icon>
            <Loader2Icon class="size-5 animate-spin" />
        </template>

        <template #close-icon>
            <XIcon class="size-4" />
        </template>
    </Sonner>
</template>
