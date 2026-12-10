<script setup>
import {computed} from 'vue'
import {Link, usePage, router} from '@inertiajs/vue3'

import {
    Home,
    User,
    Settings,
    LogOut,
    Users,
    Heart,
} from 'lucide-vue-next'

import {
    Sidebar,
    SidebarContent,
    SidebarHeader,
    SidebarFooter,
    SidebarGroup,
    SidebarMenu,
    SidebarMenuItem,
    SidebarMenuButton,
    SidebarSeparator,
} from '@/components/ui/sidebar'

const page = usePage()

const user = computed(() => page.props.auth?.user)

const navigationItems = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: Home,
        roles: ['teamleader', 'colleague', 'buddy', 'requester'],
    },
    {
        title: 'Mijn profiel',
        href: '/profile',
        icon: User,
        roles: ['teamleader', 'colleague', 'buddy', 'requester'],
    },
    {
        title: 'Collega\'s',
        href: '/colleagues',
        icon: Users,
        roles: ['teamleader', 'colleague'],
    },
    {
        title: 'Instellingen',
        href: '/settings',
        icon: Settings,
        roles: ['teamleader'],
    },
]

const filteredNavigationItems = computed(() => {
    const roles = user.value?.roles ?? []

    return navigationItems.filter(item =>
        item.roles.some(role => roles.includes(role))
    )
})

const isActive = (href) => {
    return page.url === href || page.url.startsWith(href + '/')
}

const logout = () => {
    router.post('/logout')
}
</script>


<template>
    <Sidebar collapsible="icon">
        <SidebarHeader>
            <div class="flex items-center gap-2 px-2 py-2">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-primary-foreground"
                >
                    <Heart class="h-5 w-5"/>
                </div>

                <div class="flex flex-col group-data-[collapsible=icon]:hidden">
                    <span class="font-semibold"> Maatje in de Buurt </span>
                </div>
            </div>
        </SidebarHeader>

        <SidebarSeparator/>

        <SidebarContent>
            <SidebarGroup>
                <SidebarMenu>
                    <SidebarMenuItem v-for="item in filteredNavigationItems" :key="item.href">
                        <SidebarMenuButton
                            as-child
                            :is-active="isActive(item.href)"
                            :tooltip="item.title"
                        >
                            <Link :href="item.href">
                                <component :is="item.icon" class="w-6 h-6"/>
                                <span class="text-lg font-medium">{{ item.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter>
            <SidebarSeparator/>

            <div
                v-if="user"
                class="flex items-center gap-2 px-2 py-2 group-data-[collapsible=icon]:justify-center"
            >
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-muted font-semibold"
                >
                    {{ user.name?.charAt(0).toUpperCase() }}
                </div>

                <div class="flex min-w-0 flex-col group-data-[collapsible=icon]:hidden">
                    <span class="truncate text-sm font-medium">
                        {{ user.name }}
                    </span>

                    <span class="truncate text-xs text-muted-foreground">
                        {{ user.email }}
                    </span>
                </div>
            </div>

            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        @click="logout"
                        tooltip="Uitloggen"
                        class="text-destructive hover:text-destructive"
                    >
                        <LogOut/>
                        <span>Uitloggen</span>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarFooter>
    </Sidebar>
</template>
