<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'

const props = defineProps<{
  clusters: Array<{ id: number, name: string }>
}>()

const form = useForm({
  cluster_id: '',
  base_url: '',
  tags: '',
})

const submit = () => {
  form.post('/nodes')
}
</script>

<template>
  <Head title="Create Node" />

  <AuthenticatedLayout title="Create Node">
    <div class="max-w-2xl space-y-6">
      <div>
        <h1 class="text-2xl font-bold tracking-tight">Create Node</h1>
        <p class="text-muted-foreground">Add a new server to a cluster.</p>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <Card>
          <CardHeader>
            <CardTitle>Node Configuration</CardTitle>
            <CardDescription>Server connection details and grouping.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid gap-2">
              <Label for="cluster">Cluster</Label>
              <Select v-model="form.cluster_id">
                <SelectTrigger id="cluster">
                  <SelectValue placeholder="Select a cluster" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem v-for="cluster in clusters" :key="cluster.id" :value="cluster.id.toString()">
                    {{ cluster.name }}
                  </SelectItem>
                </SelectContent>
              </Select>
              <p v-if="form.errors.cluster_id" class="text-sm font-medium text-destructive">{{ form.errors.cluster_id }}</p>
            </div>
            
            <div class="grid gap-2">
              <Label for="base_url">Base URL</Label>
              <Input 
                id="base_url" 
                type="url" 
                v-model="form.base_url" 
                placeholder="http://127.0.0.1:6001" 
                required 
              />
              <p v-if="form.errors.base_url" class="text-sm font-medium text-destructive">{{ form.errors.base_url }}</p>
            </div>

            <div class="grid gap-2">
              <Label for="tags">Tags</Label>
              <Input 
                id="tags" 
                v-model="form.tags" 
                placeholder="zone-a, worker, etc." 
              />
            </div>
          </CardContent>
        </Card>

        <div class="flex items-center gap-4">
          <Button type="submit" :disabled="form.processing">Save Node</Button>
          <Link :href="route('nodes.index')">
            <Button variant="ghost">Cancel</Button>
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
