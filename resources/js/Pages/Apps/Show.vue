<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'
import axios from 'axios'
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Separator } from '@/components/ui/separator'
import Webhooks from './Webhooks.vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Eye, RotateCcw, ChevronLeft, Edit, ShieldAlert } from 'lucide-vue-next'

const props = defineProps<{
  app: {
    id: string
    name: string
    key: string
    enabled: boolean
    enable_client_messages: boolean
    enable_user_authentication: boolean
    max_connections: number | null
    max_backend_events_per_sec: number | null
    max_client_events_per_sec: number | null
    max_read_req_per_sec: number | null
    max_presence_members_per_channel: number | null
    max_presence_member_size_in_kb: number | null
    max_channel_name_length: number | null
    max_event_channels_at_once: number | null
    max_event_name_length: number | null
    max_event_payload_in_kb: number | null
    max_event_batch_size: number | null
    webhooks: any[]
  }
}>()

const secret = ref('********************')
const revealing = ref(false)

const revealSecret = async () => {
  if (revealing.value) return
  revealing.value = true
  try {
    const response = await axios.post(route('apps.reveal', props.app.id))
    secret.value = response.data.secret
  } catch (e) {
    alert('Failed to reveal secret. Check permissions.')
  } finally {
    revealing.value = false
  }
}

const rotateSecret = () => {
  if (confirm('Are you sure you want to rotate the secret? This will immediately invalidate the current secret.')) {
    router.post(route('apps.rotate', props.app.id))
  }
}
</script>

<template>
  <Head :title="`App: ${app.name}`" />

  <AuthenticatedLayout :title="`App: ${app.name}`">
    <div class="space-y-6">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <h1 class="text-3xl font-bold tracking-tight">{{ app.name }}</h1>
            <Badge :variant="app.enabled ? 'outline' : 'destructive'">
              {{ app.enabled ? 'Active' : 'Inactive' }}
            </Badge>
          </div>
          <p class="text-sm text-muted-foreground font-mono">{{ app.id }}</p>
        </div>
        <div class="flex items-center gap-2">
          <Link :href="route('apps.index')">
            <Button variant="outline" size="sm">
              <ChevronLeft class="size-4 mr-2" />
              Back
            </Button>
          </Link>
          <Link :href="route('apps.edit', app.id)">
            <Button size="sm">
              <Edit class="size-4 mr-2" />
              Edit App
            </Button>
          </Link>
        </div>
      </div>

      <Tabs default-value="details" class="space-y-4">
        <TabsList>
          <TabsTrigger value="details">Details</TabsTrigger>
          <TabsTrigger value="limits">Rate Limiting & Safety</TabsTrigger>
          <TabsTrigger value="webhooks">Webhooks</TabsTrigger>
          <TabsTrigger value="audit">Audit Log</TabsTrigger>
        </TabsList>

        <TabsContent value="details" class="space-y-6">
          <div class="grid md:grid-cols-2 gap-6">
            <Card>
              <CardHeader>
                <CardTitle>Credentials</CardTitle>
                <CardDescription>Use these keys to connect to your Soketi cluster.</CardDescription>
              </CardHeader>
              <CardContent class="space-y-4">
                <div class="space-y-1.5">
                  <span class="text-xs font-semibold uppercase text-muted-foreground">App ID</span>
                  <div class="flex items-center justify-between p-2 bg-muted rounded-md font-mono text-sm border">
                    {{ app.id }}
                  </div>
                </div>
                <div class="space-y-1.5">
                  <span class="text-xs font-semibold uppercase text-muted-foreground">App Key</span>
                  <div class="flex items-center justify-between p-2 bg-muted rounded-md font-mono text-sm border">
                    {{ app.key }}
                  </div>
                </div>
                <div class="space-y-1.5">
                  <span class="text-xs font-semibold uppercase text-muted-foreground">App Secret</span>
                  <div class="flex gap-2">
                    <div class="flex-1 p-2 bg-muted rounded-md font-mono text-sm border truncate">
                      {{ secret }}
                    </div>
                    <Button variant="outline" size="icon" @click="revealSecret" :disabled="revealing" title="Reveal Secret">
                      <Eye class="size-4" />
                    </Button>
                    <Button variant="destructive" size="icon" @click="rotateSecret" title="Rotate Secret">
                      <RotateCcw class="size-4" />
                    </Button>
                  </div>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Features</CardTitle>
                <CardDescription>Enabled capabilities for this application.</CardDescription>
              </CardHeader>
              <CardContent>
                <dl class="grid gap-6">
                  <div class="flex items-center justify-between">
                    <div>
                      <dt class="font-medium">Client Messages</dt>
                      <dd class="text-xs text-muted-foreground">Allow clients to send events starting with client-</dd>
                    </div>
                    <Badge :variant="app.enable_client_messages ? 'default' : 'secondary'">
                      {{ app.enable_client_messages ? 'Enabled' : 'Disabled' }}
                    </Badge>
                  </div>
                  <Separator />
                  <div class="flex items-center justify-between">
                    <div>
                      <dt class="font-medium">User Authentication</dt>
                      <dd class="text-xs text-muted-foreground">Enable modern user-based presence and notifications</dd>
                    </div>
                    <Badge :variant="app.enable_user_authentication ? 'default' : 'secondary'">
                      {{ app.enable_user_authentication ? 'Enabled' : 'Disabled' }}
                    </Badge>
                  </div>
                </dl>
              </CardContent>
            </Card>
          </div>
        </TabsContent>

        <TabsContent value="limits">
          <div class="grid md:grid-cols-2 gap-6">
            <Card>
              <CardHeader>
                <CardTitle class="flex items-center gap-2">
                  <ShieldAlert class="size-4 text-amber-500" />
                  Broadcast Rate Limiting
                </CardTitle>
                <CardDescription>Events per second per connection/app.</CardDescription>
              </CardHeader>
              <CardContent>
                <dl class="space-y-4 text-sm">
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Backend Events / sec</dt>
                    <dd class="font-mono font-bold">{{ app.max_backend_events_per_sec ?? 'Global' }}</dd>
                  </div>
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Client Events / sec</dt>
                    <dd class="font-mono font-bold">{{ app.max_client_events_per_sec ?? 'Global' }}</dd>
                  </div>
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Read Requests / sec</dt>
                    <dd class="font-mono font-bold">{{ app.max_read_req_per_sec ?? 'Global' }}</dd>
                  </div>
                </dl>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Usage Quotas</CardTitle>
                <CardDescription>Payload sizes and channel limits.</CardDescription>
              </CardHeader>
              <CardContent>
                <dl class="space-y-4 text-sm">
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Max Connections</dt>
                    <dd class="font-mono font-bold">{{ app.max_connections ?? 'Global' }}</dd>
                  </div>
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Max Channels at Once</dt>
                    <dd class="font-mono font-bold">{{ app.max_event_channels_at_once ?? 'Global' }}</dd>
                  </div>
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Max Payload (KB)</dt>
                    <dd class="font-mono font-bold">{{ app.max_event_payload_in_kb ?? 'Global' }}</dd>
                  </div>
                  <div class="flex justify-between border-b pb-2">
                    <dt class="text-muted-foreground">Presence Members / Channel</dt>
                    <dd class="font-mono font-bold">{{ app.max_presence_members_per_channel ?? 'Global' }}</dd>
                  </div>
                </dl>
              </CardContent>
            </Card>
          </div>
        </TabsContent>

        <TabsContent value="webhooks">
          <Webhooks :app="app" />
        </TabsContent>

        <TabsContent value="audit">
          <Card>
            <CardHeader>
              <CardTitle>Audit Trail</CardTitle>
              <CardDescription>History of changes for this application.</CardDescription>
            </CardHeader>
            <CardContent>
              <p class="text-sm text-muted-foreground italic">Audit log filtering for specific apps coming soon.</p>
            </CardContent>
          </Card>
        </TabsContent>
      </Tabs>
    </div>
  </AuthenticatedLayout>
</template>
