<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    CalendarDays,
    ChartColumn,
    ClipboardList,
    Flame,
    Globe,
    Images,
    LayoutGrid,
    Newspaper,
    Users,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard, home } from '@/routes';
import { statistics } from '@/routes/admin';
import { index as events } from '@/routes/admin/events';
import { index as gallery } from '@/routes/admin/gallery';
import { index as members } from '@/routes/admin/members';
import { index as posts } from '@/routes/admin/posts';
import { index as registrations } from '@/routes/admin/registrations';
import { index as runs } from '@/routes/admin/runs';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    { title: 'Übersicht', href: dashboard(), icon: LayoutGrid },
    { title: 'Statistik', href: statistics(), icon: ChartColumn },
    { title: 'Termine', href: events(), icon: CalendarDays },
    { title: 'News', href: posts(), icon: Newspaper },
    { title: 'Mitglieder', href: members(), icon: Users },
    { title: 'Gallerie', href: gallery(), icon: Images },
    { title: 'Eigene Läufe', href: runs(), icon: Flame },
    { title: 'Laufanmeldungen', href: registrations(), icon: ClipboardList },
];

const footerNavItems: NavItem[] = [
    { title: 'Webseite öffnen', href: home(), icon: Globe },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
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
