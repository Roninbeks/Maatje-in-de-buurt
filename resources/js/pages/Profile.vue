<script setup>
import DashboardLayout from '@/pages/ui/DashboardLayout.vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

defineOptions({
    layout: DashboardLayout,
})

import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Avatar, AvatarFallback } from '@/components/ui/avatar'
import { Label } from '@/components/ui/label'
import { Input } from '@/components/ui/input'

const user = page.props.auth.user
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-2 text-center">
            <h2 class="text-2xl font-bold">Je profiel</h2>
            <p class="text-muted-foreground">
                Zie hieronder je profielgegevens. Je kunt deze gegevens wijzigen via deze pagina.
            </p>
        </div>

        <Card class="mx-auto w-full max-w-md">
            <CardHeader>
                <div class="flex items-center gap-4">
                    <Avatar class="h-14 w-14">
                        <AvatarFallback class="text-lg font-semibold">
                            {{
                                user.name
                                    .split(' ')
                                    .map((name) => name[0])
                                    .join('')
                            }}
                        </AvatarFallback>
                    </Avatar>

                    <div class="space-y-1">
                        <CardTitle>{{ user.name }}</CardTitle>
                        <p class="text-sm text-muted-foreground">
                            {{ user.email }}
                        </p>
                    </div>
                </div>
            </CardHeader>

            <CardContent class="space-y-4">
                <div class="space-y-2">
                    <Label for="name">Naam</Label>
                    <Input id="name" :model-value="user.name" readonly />
                </div>

                <div class="space-y-2">
                    <Label for="email">E-mailadres</Label>
                    <Input id="email" :model-value="user.email" readonly />
                </div>
            </CardContent>
        </Card>
    </div>
</template>
