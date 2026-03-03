<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Input } from '@/components/ui/input'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import debounce from 'lodash/debounce'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Search, Clock, User as UserIcon, Activity } from 'lucide-vue-next'

const props = defineProps<{
  logs: {
    data: Array<{
      id: number
      created_at: string
      user: { name: string } | null
      action: string
      resource_type: string
      resource_id: string
      new_values: any
      ip_address: string
    }>
    from: number
    to: number
    total: number
    prev_page_url: string | null
    next_page_url: string | null
  }
  filters: { search: string }
}>()

const search = ref(props.filters.search)

watch(search, debounce((value) => {
  router.get(route('audit.index'), { search: value }, { preserveState: true, replace: true })
}, 300))

const formatValue = (value: any) => {
  if (value === null || value === undefined) return '-'
  if (typeof value === 'object') return JSON.stringify(value)
  return value
}

const getActionColor = (action: string) => {
  switch (action) {
    case 'created': return 'default'
    case 'updated': return 'outline'
    case 'deleted': return 'destructive'
    case 'reveal_secret': return 'secondary'
    default: return 'outline'
  }
}
</script>

<template>
  <Head title="Audit Log" />

  <AuthenticatedLayout title="Audit Logs">
    <div class="space-y-6">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-3xl font-bold tracking-tight text-foreground">Audit Logs</h1>
          <p class="text-muted-foreground">Track all administrative actions across your clusters.</p>
        </div>
        <div class="relative w-full md:w-72">
          <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input 
            v-model="search" 
            placeholder="Filter actions or resources..." 
            class="pl-9"
          />
        </div>
      </div>

      <div class="border rounded-md">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead class="w-[180px]">Timestamp</TableHead>
              <TableHead>User</TableHead>
              <TableHead>Action</TableHead>
              <TableHead>Resource</TableHead>
              <TableHead>Changes</TableHead>
              <TableHead class="text-right">Origin</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow v-for="log in logs.data" :key="log.id">
              <TableCell class="text-xs">
                <div class="flex items-center gap-2">
                  <Clock class="size-3 text-muted-foreground" />
                  {{ new Date(log.created_at).toLocaleString() }}
                </div>
              </TableCell>
              <TableCell>
                <div class="flex items-center gap-2">
                  <UserIcon class="size-3 text-muted-foreground" />
                  <span class="text-sm font-medium">{{ log.user?.name || 'System' }}</span>
                </div>
              </TableCell>
              <TableCell>
                <Badge :variant="getActionColor(log.action)" class="capitalize text-[10px] px-1.5 h-5">
                  {{ log.action.replace('_', ' ') }}
                </Badge>
              </TableCell>
              <TableCell>
                <div class="text-[10px] uppercase font-bold text-muted-foreground tracking-wider leading-none mb-1">
                  {{ log.resource_type.split('\\').pop() }}
                </div>
                <div class="font-mono text-xs">{{ log.resource_id }}</div>
              </TableCell>
              <TableCell>
                <div v-if="log.new_values" class="text-xs max-w-xs truncate text-muted-foreground italic">
                  <span v-for="(val, key) in log.new_values" :key="key" class="mr-2">
                    <strong class="text-foreground not-italic font-semibold">{{ key }}:</strong> {{ formatValue(val) }}
                  </span>
                </div>
                <div v-else class="text-muted-foreground italic text-xs">No data recorded</div>
              </TableCell>
              <TableCell class="text-right">
                <div class="flex flex-col items-end gap-0.5">
                  <span class="text-[10px] font-mono text-muted-foreground">{{ log.ip_address }}</span>
                </div>
              </TableCell>
            </TableRow>
            <TableRow v-if="logs.data.length === 0">
              <TableCell colspan="6" class="h-32 text-center">
                <div class="flex flex-col items-center justify-center text-muted-foreground">
                  <Activity class="size-8 mb-2 opacity-20" />
                  <p>No audit logs found matching your criteria.</p>
                </div>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>
      
      <div class="flex items-center justify-between px-2">
        <div class="text-sm text-muted-foreground">
          Showing {{ logs.from || 0 }} to {{ logs.to || 0 }} of {{ logs.total }} logs
        </div>
        <div class="flex gap-2">
          <Link v-if="logs.prev_page_url" :href="logs.prev_page_url">
            <Button variant="outline" size="sm">Previous</Button>
          </Link>
          <Link v-if="logs.next_page_url" :href="logs.next_page_url">
            <Button variant="outline" size="sm">Next</Button>
          </Link>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
