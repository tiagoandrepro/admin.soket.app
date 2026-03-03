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
  apps: {
    data: Array<{
      id: string
      name: string
      enabled: boolean
      max_connections: number | null
    }>
  }
}>()

const toggleApp = (app: any) => {
  router.post(route('apps.toggle', app.id))
}
</script>

<template>
  <Head title="Applications" />

  <AuthenticatedLayout title="Applications">
    <div class="space-y-6">
      <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-tight">Applications</h1>
        <Link :href="route('apps.create')">
          <Button>Create App</Button>
        </Link>
      </div>

      <div class="border rounded-md">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Name</TableHead>
              <TableHead>ID</TableHead>
              <TableHead>Status</TableHead>
              <TableHead>Connections</TableHead>
              <TableHead class="text-right">Actions</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow v-for="app in apps.data" :key="app.id">
              <TableCell class="font-medium">{{ app.name }}</TableCell>
              <TableCell class="font-mono text-xs text-muted-foreground">{{ app.id }}</TableCell>
              <TableCell>
                <Badge 
                  :variant="app.enabled ? 'default' : 'destructive'" 
                  class="cursor-pointer"
                  @click="toggleApp(app)"
                >
                  {{ app.enabled ? 'Enabled' : 'Disabled' }}
                </Badge>
              </TableCell>
              <TableCell>{{ app.max_connections === null ? 'Global/Unlimited' : app.max_connections }}</TableCell>
              <TableCell class="text-right">
                <div class="flex justify-end gap-2">
                  <Link :href="route('apps.show', app.id)">
                    <Button variant="ghost" size="sm">View</Button>
                  </Link>
                  <Link :href="route('apps.edit', app.id)">
                    <Button variant="ghost" size="sm">Edit</Button>
                  </Link>
                </div>
              </TableCell>
            </TableRow>
            <TableRow v-if="apps.data.length === 0">
              <TableCell colspan="5" class="h-24 text-center">
                No applications found.
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
