<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'

const form = useForm({
  name: '',
  environment: 'production',
  description: '',
})

const submit = () => {
  form.post('/clusters')
}
</script>

<template>
  <Head title="Create Cluster" />

  <AuthenticatedLayout title="Create Cluster">
    <div class="max-w-2xl space-y-6">
      <div>
        <h1 class="text-2xl font-bold tracking-tight">Create Cluster</h1>
        <p class="text-muted-foreground">Define a new cluster to group your Soketi nodes.</p>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <Card>
          <CardHeader>
            <CardTitle>Cluster Details</CardTitle>
            <CardDescription>Configuration for the new cluster.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid gap-2">
              <Label for="name">Name</Label>
              <Input 
                id="name" 
                v-model="form.name" 
                placeholder="e.g. US-East Production" 
                required 
                autofocus 
                :error="!!form.errors.name"
              />
              <p v-if="form.errors.name" class="text-sm font-medium text-destructive">{{ form.errors.name }}</p>
            </div>
            
            <div class="grid gap-2">
              <Label for="environment">Environment</Label>
              <Input 
                id="environment" 
                v-model="form.environment" 
                placeholder="production, staging, etc." 
                required 
              />
            </div>

            <div class="grid gap-2">
              <Label for="description">Description</Label>
              <Textarea 
                id="description" 
                v-model="form.description" 
                placeholder="Optional description for this cluster..." 
                rows="3"
              />
            </div>
          </CardContent>
        </Card>

        <div class="flex items-center gap-4">
          <Button type="submit" :disabled="form.processing">Save Cluster</Button>
          <Link href="/clusters">
            <Button variant="ghost">Cancel</Button>
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
