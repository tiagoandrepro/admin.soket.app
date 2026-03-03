<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Activity, Users, Zap, Network } from 'lucide-vue-next'

defineProps<{
  stats: {
    total_apps: number
    enabled_apps: number
    total_clusters: number
    total_nodes: number
    online_nodes: number
    accepting_traffic_nodes: number
    total_connections: number
    total_messages: number
  }
  recent_clusters: Array<{
    id: number
    name: string
    environment: string
    nodes_count: number
  }>
}>()
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout title="Dashboard">
    <div class="space-y-8">
      <div class="flex justify-between items-end">
        <div>
          <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
          <p class="text-muted-foreground">Real-time overview of your Soketi infrastructure.</p>
        </div>
        <div class="flex gap-2">
          <Link :href="route('apps.create')">
            <Button size="sm">New App</Button>
          </Link>
          <Link :href="route('clusters.index')">
            <Button variant="outline" size="sm">View Clusters</Button>
          </Link>
        </div>
      </div>

      <!-- Real-time Metrics Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Active Connections</CardTitle>
            <Users class="size-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.total_connections.toLocaleString() }}</div>
            <p class="text-xs text-muted-foreground">Across all online nodes</p>
          </CardContent>
        </Card>
        
        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Messages Published</CardTitle>
            <Zap class="size-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.total_messages.toLocaleString() }}</div>
            <p class="text-xs text-muted-foreground">Total throughput</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Nodes Online</CardTitle>
            <Activity class="size-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.online_nodes }} / {{ stats.total_nodes }}</div>
            <p class="text-xs text-muted-foreground">{{ stats.accepting_traffic_nodes }} accepting traffic</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Active Apps</CardTitle>
            <Network class="size-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div class="text-2xl font-bold">{{ stats.enabled_apps }}</div>
            <p class="text-xs text-muted-foreground">Out of {{ stats.total_apps }} registered</p>
          </CardContent>
        </Card>
      </div>

      <!-- Main Content -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Clusters -->
        <Card class="lg:col-span-2">
          <CardHeader>
            <CardTitle>Recent Clusters</CardTitle>
          </CardHeader>
          <CardContent>
            <div class="space-y-4">
              <div v-for="cluster in recent_clusters" :key="cluster.id" class="flex justify-between items-center p-4 bg-muted/50 rounded-lg border">
                <div>
                  <div class="font-semibold">{{ cluster.name }}</div>
                  <div class="text-xs text-muted-foreground uppercase">{{ cluster.environment }}</div>
                </div>
                <div class="text-right">
                  <div class="text-sm font-medium">{{ cluster.nodes_count }} Nodes</div>
                  <Link :href="route('clusters.show', cluster.id)">
                    <Button variant="link" size="sm" class="h-auto p-0">View Details</Button>
                  </Link>
                </div>
              </div>
              <div v-if="recent_clusters.length === 0" class="flex flex-col items-center justify-center py-8 text-center text-muted-foreground">
                <p>No clusters configured yet.</p>
                <Link :href="route('clusters.create')" class="mt-2">
                    <Button variant="outline" size="sm">Create First Cluster</Button>
                </Link>
              </div>
            </div>
          </CardContent>
        </Card>

        <!-- System Status Sidebar -->
        <div class="space-y-6">
          <Card>
            <CardHeader>
              <CardTitle>System Health</CardTitle>
            </CardHeader>
            <CardContent class="space-y-4">
              <div class="flex items-center gap-3">
                <div class="w-2.5 h-3 rounded-full bg-green-500 animate-pulse"></div>
                <div class="flex-1">
                    <div class="text-sm font-medium">Control Plane</div>
                    <div class="text-xs text-muted-foreground">Operational</div>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <div :class="stats.online_nodes === stats.total_nodes && stats.total_nodes > 0 ? 'bg-green-500' : (stats.total_nodes > 0 ? 'bg-yellow-500' : 'bg-gray-300')" class="w-2.5 h-3 rounded-full"></div>
                <div class="flex-1">
                    <div class="text-sm font-medium">Cluster Nodes</div>
                    <div class="text-xs text-muted-foreground">{{ stats.online_nodes }}/{{ stats.total_nodes }} Healthy</div>
                </div>
              </div>
            </CardContent>
          </Card>

          <Card>
            <CardHeader>
              <CardTitle>Quick Links</CardTitle>
            </CardHeader>
            <CardContent class="grid gap-2">
              <Link :href="route('audit.index')">
                <Button variant="outline" class="w-full justify-start" size="sm">
                    <Activity class="size-4 mr-2" />
                    Audit Logs
                </Button>
              </Link>
              <Link :href="route('nodes.index')">
                <Button variant="outline" class="w-full justify-start" size="sm">
                    <Server class="size-4 mr-2" />
                    Node Management
                </Button>
              </Link>
            </CardContent>
          </Card>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
