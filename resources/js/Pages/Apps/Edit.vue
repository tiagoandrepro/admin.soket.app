<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Checkbox } from '@/components/ui/checkbox'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'

const props = defineProps<{
  app: {
    id: string
    name: string
    enabled: boolean
    enable_client_messages: boolean
    enable_user_authentication: boolean
    max_connections: number | null
    max_backend_events_per_sec: number | null
    max_client_events_per_sec: number | null
    max_read_req_per_sec: number | null
  }
}>()

const form = useForm({
  name: props.app.name,
  enabled: props.app.enabled,
  enable_client_messages: props.app.enable_client_messages,
  enable_user_authentication: props.app.enable_user_authentication,
  max_connections: props.app.max_connections ?? '',
  max_backend_events_per_sec: props.app.max_backend_events_per_sec ?? '',
  max_client_events_per_sec: props.app.max_client_events_per_sec ?? '',
  max_read_req_per_sec: props.app.max_read_req_per_sec ?? '',
})

const submit = () => {
  form.put(route('apps.update', props.app.id))
}
</script>

<template>
  <Head :title="`Edit App: ${app.name}`" />

  <AuthenticatedLayout :title="`Edit App: ${app.name}`">
    <div class="max-w-4xl space-y-6">
      <div>
        <h1 class="text-2xl font-bold tracking-tight">Edit Application</h1>
        <p class="text-muted-foreground font-mono text-sm">{{ app.id }}</p>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <Card>
          <CardHeader>
            <CardTitle>General Information</CardTitle>
            <CardDescription>Update basic settings for your application.</CardDescription>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="grid gap-2">
              <Label for="name">App Name</Label>
              <Input 
                id="name" 
                v-model="form.name" 
                placeholder="e.g. My Production App" 
                required 
                :error="!!form.errors.name"
              />
              <p v-if="form.errors.name" class="text-sm font-medium text-destructive">{{ form.errors.name }}</p>
            </div>

            <div class="flex flex-wrap gap-6 pt-2">
              <div class="flex items-center space-x-2">
                <Checkbox 
                  id="enabled" 
                  :checked="form.enabled" 
                  @update:checked="val => form.enabled = val" 
                />
                <Label for="enabled" class="text-sm font-medium leading-none">Enabled</Label>
              </div>
              <div class="flex items-center space-x-2">
                <Checkbox 
                  id="enable_client_messages" 
                  :checked="form.enable_client_messages" 
                  @update:checked="val => form.enable_client_messages = val" 
                />
                <Label for="enable_client_messages" class="text-sm font-medium leading-none">Enable Client Messages</Label>
              </div>
              <div class="flex items-center space-x-2">
                <Checkbox 
                  id="enable_user_authentication" 
                  :checked="form.enable_user_authentication" 
                  @update:checked="val => form.enable_user_authentication = val" 
                />
                <Label for="enable_user_authentication" class="text-sm font-medium leading-none">Enable User Authentication</Label>
              </div>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Limits & Quotas</CardTitle>
            <CardDescription>Define usage limits for this application. Leave empty for global/unlimited.</CardDescription>
          </CardHeader>
          <CardContent class="grid md:grid-cols-2 gap-6">
            <div class="grid gap-2">
              <Label for="max_connections">Max Connections</Label>
              <Input id="max_connections" type="number" v-model="form.max_connections" placeholder="Unlimited" />
            </div>
            <div class="grid gap-2">
              <Label for="max_backend_events_per_sec">Max Backend Events / sec</Label>
              <Input id="max_backend_events_per_sec" type="number" v-model="form.max_backend_events_per_sec" placeholder="Unlimited" />
            </div>
            <div class="grid gap-2">
              <Label for="max_client_events_per_sec">Max Client Events / sec</Label>
              <Input id="max_client_events_per_sec" type="number" v-model="form.max_client_events_per_sec" placeholder="Unlimited" />
            </div>
            <div class="grid gap-2">
              <Label for="max_read_req_per_sec">Max Read Req / sec</Label>
              <Input id="max_read_req_per_sec" type="number" v-model="form.max_read_req_per_sec" placeholder="Unlimited" />
            </div>
          </CardContent>
        </Card>

        <div class="flex items-center gap-4">
          <Button type="submit" :disabled="form.processing">Save Changes</Button>
          <Link :href="route('apps.index')">
            <Button variant="ghost">Cancel</Button>
          </Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
