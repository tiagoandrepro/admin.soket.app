<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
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
  clusters: {
    data: Array<{
      id: number
      name: string
      environment: string
      nodes_count: number
    }>
  }
}>()
</script>

<template>
  <Head title="Clusters" />

  <AuthenticatedLayout title="Clusters">
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-tight">Clusters</h1>
        <Link :href="route('clusters.create')">
          <Button>Create Cluster</Button>
        </Link>
      </div>

      <div class="border rounded-md">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>Environment</TableHead>
              <TableHead>Nodes</TableHead>
              <TableHead class="text-right">Actions</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow v-for="cluster in clusters.data" :key="cluster.id">
              <TableCell class="font-medium">{{ cluster.name }}</TableCell>
              <TableCell>
                <Badge variant="outline" class="capitalize">
                  {{ cluster.environment }}
                </Badge>
              </TableCell>
              <TableCell>{{ cluster.nodes_count }}</TableCell>
              <TableCell class="text-right">
                <div class="flex justify-end gap-2">
                  <Link :href="route('clusters.show', cluster.id)">
                    <Button variant="ghost" size="sm">View</Button>
                  </Link>
                  <Link :href="route('clusters.edit', cluster.id)">
                    <Button variant="ghost" size="sm">Edit</Button>
                  </Link>
                </div>
              </TableCell>
            </TableRow>
            <TableRow v-if="clusters.data.length === 0">
              <TableCell colspan="4" class="h-24 text-center text-muted-foreground">
                No clusters found.
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
