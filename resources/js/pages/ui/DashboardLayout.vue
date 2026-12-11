<script setup>
import { SidebarProvider, SidebarTrigger } from '@/components/ui/sidebar'
import { Toaster } from '@/components/ui/sonner'
import AppSidebar from '@/pages/ui/Sidebar.vue'

defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
})
</script>

<template>
    <SidebarProvider>
        <AppSidebar />

        <main class="min-h-screen min-w-0 flex-1">
            <header class="flex h-14 items-center gap-4 border-b px-6">
                <SidebarTrigger />
                <h1 class="font-semibold">{{ title }}</h1>
            </header>

            <div class="p-6">
                <slot />
            </div>
        </main>

        <!-- Keep toaster outside the sidebar layout -->
        <Toaster position="top-right" />
    </SidebarProvider>
</template>
