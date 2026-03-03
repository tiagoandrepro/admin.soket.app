<script setup lang="ts">
import type { SidebarProps } from '@/components/ui/sidebar'

import {
  LayoutDashboard,
  Server,
  Network,
  ShieldCheck,
  Key,
  GalleryVerticalEnd,
} from "lucide-vue-next"
import NavMain from '@/components/NavMain.vue'
import NavUser from '@/components/NavUser.vue'
import TeamSwitcher from '@/components/TeamSwitcher.vue'

import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarHeader,
  SidebarRail,
} from '@/components/ui/sidebar'
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const props = withDefaults(defineProps<SidebarProps>(), {
  collapsible: "icon",
})

const page = usePage()
const user = computed(() => page.props.auth.user)

const data = {
  teams: [
    {
      name: "Soketi Admin",
      logo: GalleryVerticalEnd,
      plan: "Control Plane",
    }
  ],
  navMain: [
    {
      title: 'Dashboard',
      url: route('dashboard'),
      icon: LayoutDashboard,
      isActive: route().current('dashboard'),
    },
    {
      title: 'Applications',
      url: route('apps.index'),
      icon: Key,
      isActive: route().current('apps.*'),
    },
    {
      title: 'Clusters',
      url: route('clusters.index'),
      icon: Network,
      isActive: route().current('clusters.*'),
    },
    {
      title: 'Nodes',
      url: route('nodes.index'),
      icon: Server,
      isActive: route().current('nodes.*'),
    },
    {
      title: 'Audit Logs',
      url: route('audit.index'),
      icon: ShieldCheck,
      isActive: route().current('audit.*'),
    },
  ],
}

const userData = computed(() => ({
    name: user.value.name,
    email: user.value.email,
    avatar: "", // Add avatar logic if needed
}))
</script>

<template>
  <Sidebar v-bind="props">
    <SidebarHeader>
      <TeamSwitcher :teams="data.teams" />
    </SidebarHeader>
    <SidebarContent>
      <NavMain :items="data.navMain" />
    </SidebarContent>
    <SidebarFooter>
      <NavUser :user="userData" />
    </SidebarFooter>
    <SidebarRail />
  </Sidebar>
</template>
