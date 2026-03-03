<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { Separator } from '@/components/ui/separator'
import { ChevronLeft, Edit, Plus, Server } from 'lucide-vue-next'

const props = defineProps<{
  cluster: {
    id: number
    name: string
    environment: string
    description: string | null
    created_at: string
    nodes: Array<{
      id: number
      base_url: string
      tags: string | null
      status: string
    }>
  }
}>()
</script>

<template>
  <Head :title="`Cluster: ${cluster.name}`" />

  <AuthenticatedLayout :title="`Cluster: ${cluster.name}`">
    <div class="space-y-6">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <h1 class="text-3xl font-bold tracking-tight">{{ cluster.name }}</h1>
            <Badge variant="outline" class="capitalize">
              {{ cluster.environment }}
            </Badge>
          </div>
          <p class="text-sm text-muted-foreground">Cluster ID: {{ cluster.id }}</p>
        </div>
        <div class="flex items-center gap-2">
          <Link href="/clusters">
            <Button variant="outline" size="sm">
              <ChevronLeft class="size-4 mr-2" />
              Back
            </Button>
          </Link>
          <Link :href="route('clusters.edit', cluster.id)">
            <Button size="sm">
              <Edit class="size-4 mr-2" />
              Edit Cluster
            </Button>
          </Link>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <Card class="md:col-span-2">
          <CardHeader class="flex flex-row items-center justify-between space-y-0">
            <div>
              <CardTitle>Nodes</CardTitle>
              <CardDescription>Servers attached to this cluster.</CardDescription>
            </div>
            <Link :href="route('nodes.create', { cluster_id: cluster.id })">
              <Button size="sm" variant="outline">
                <Plus class="size-4 mr-2" />
                Add Node
              </Button>
            </Link>
          </CardHeader>
          <CardContent>
            <div class="space-y-4">
              <div v-for="node in cluster.nodes" :key="node.id" class="flex justify-between items-center p-4 bg-muted/50 rounded-lg border">
                <div class="flex items-center gap-3">
                  <div class="p-2 bg-background rounded-md border text-muted-foreground">
                    <Server class="size-4" />
                  </div>
                  <div>
                    <div class="font-mono text-sm font-semibold">{{ node.base_url }}</div>
                    <div class="text-xs text-muted-foreground">{{ node.tags || 'No tags' }}</div>
                  </div>
                </div>
                <div class="flex items-center gap-4">
                  <Badge 
                    :variant="node.status === 'online' ? 'default' : 'destructive'"
                    class="text-[10px] h-5"
                  >
                    {{ node.status.toUpperCase() }}
                  </Badge>
                  <Link :href="route('nodes.edit', node.id)">
                    <Button size="sm" variant="ghost">Edit</Button>
                  </Link>
                </div>
              </div>
              
              <div v-if="cluster.nodes.length === 0" class="flex flex-col items-center justify-center py-12 text-center border-2 border-dashed rounded-lg bg-muted/20">
                <Server class="size-8 text-muted-foreground/50 mb-3" />
                <p class="text-sm text-muted-foreground mb-4">No nodes attached to this cluster.</p>
                <Link :href="route('nodes.create', { cluster_id: cluster.id })">
                  <Button size="sm">Add First Node</Button>
                </Link>
              </div>
            </div>
          </CardContent>
        </Card>

        <div class="space-y-6">
          <Card>
            <CardHeader>
              <CardTitle>Cluster Info</CardTitle>
            </CardHeader>
            <CardContent class="space-y-4">
              <div class="grid gap-1">
                <span class="text-[10px] font-bold uppercase text-muted-foreground">Description</span>
                <p class="text-sm">{{ cluster.description || 'No description provided.' }}</p>
              </div>
              <Separator />
              <div class="grid gap-1">
                <span class="text-[10px] font-bold uppercase text-muted-foreground">Created At</span>
                <p class="text-sm font-medium">{{ new Date(cluster.created_at).toLocaleString() }}</p>
              </div>
            </CardContent>
          </Card>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
