<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/components/ui/button'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Badge } from '@/components/ui/badge'

defineProps<{
  nodes: {
    data: Array<{
      id: number
      cluster: { name: string }
      base_url: string
      status: string
      accepting_traffic: boolean
    }>
  }
}>()

const toggleTraffic = (node: any) => {
  router.post(route('nodes.toggle-traffic', node.id))
}
</script>

<template>
  <Head title="Nodes" />

  <AuthenticatedLayout title="Nodes">
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-tight">Nodes</h1>
        <Link :href="route('nodes.create')">
          <Button>Create Node</Button>
        </Link>
      </div>

      <div class="border rounded-md">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Cluster</TableHead>
              <TableHead>Base URL</TableHead>
              <TableHead>Status</TableHead>
              <TableHead>Traffic</TableHead>
              <TableHead class="text-right">Actions</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow v-for="node in nodes.data" :key="node.id">
              <TableCell class="font-medium">{{ node.cluster.name }}</TableCell>
              <TableCell class="font-mono text-xs">{{ node.base_url }}</TableCell>
              <TableCell>
                <Badge 
                  :variant="node.status === 'online' ? 'default' : 'destructive'"
                  class="text-[10px] h-5"
                >
                  {{ node.status.toUpperCase() }}
                </Badge>
              </TableCell>
              <TableCell>
                <Badge 
                  :variant="node.accepting_traffic ? 'outline' : 'secondary'"
                  class="cursor-pointer h-5 text-[10px]"
                  @click="toggleTraffic(node)"
                >
                  {{ node.accepting_traffic ? 'ACCEPTING' : 'DRAINING' }}
                </Badge>
              </TableCell>
              <TableCell class="text-right">
                <Link :href="route('nodes.edit', node.id)">
                  <Button variant="ghost" size="sm">Edit</Button>
                </Link>
              </TableCell>
            </TableRow>
            <TableRow v-if="nodes.data.length === 0">
              <TableCell colspan="5" class="h-24 text-center text-muted-foreground">
                No nodes found.
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
