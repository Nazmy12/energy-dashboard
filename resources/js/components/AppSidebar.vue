<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, AppWindow, Folder, FileChartPie,Gamepad2, PackageSearch, LayoutGrid } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import { computed } from 'vue';  

// Define the shape of the auth user object
interface AuthUser {
  id: number
  name: string
  email: string
  role: string // 👈 Add the role property
}   

const page = usePage()
const user = page.props.auth?.user as { role?: string } | null

const isAdmin = computed(() => user?.role === 'admin')

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    /*{
        title: 'Products',
        href: '/products',
        icon: PackageSearch,
    },*/
    {
        title: 'Report',
        href: isAdmin.value ? 'admin/reports' : '/report',
        icon: FileChartPie,
    },

    
]);

const footerNavItems: NavItem[] = [
    {
        title: 'Tailwindcss',
        href: 'https://tailwindcss.com/docs/margin',
        icon: AppWindow,
    },
    {
        title: 'Icon Master',
        href: 'https://lucide.dev/icons/',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>
<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
