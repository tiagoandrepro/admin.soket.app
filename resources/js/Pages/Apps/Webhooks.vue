<script setup>
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

const props = defineProps({
    app: Object,
});

const form = useForm({
    url: '',
    event_types: [],
});

const eventTypes = [
    'client_event',
    'channel_occupied',
    'channel_vacated',
    'member_added',
    'member_removed',
];

const toggleEventType = (type) => {
    const index = form.event_types.indexOf(type);
    if (index > -1) {
        form.event_types.splice(index, 1);
    } else {
        form.event_types.push(type);
    }
};

const addWebhook = () => {
    form.post(route('apps.webhooks.store', props.app.id), {
        onSuccess: () => form.reset(),
    });
};

const removeWebhook = (index) => {
    if (confirm('Are you sure you want to remove this webhook?')) {
        form.delete(route('apps.webhooks.destroy', [props.app.id, index]));
    }
};
</script>

<template>
    <div class="space-y-6">
        <Card>
            <CardHeader>
                <CardTitle>Add New Webhook</CardTitle>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="addWebhook" class="space-y-4">
                    <div class="space-y-2">
                        <Label for="url">Webhook URL</Label>
                        <Input id="url" v-model="form.url" placeholder="https://example.com/webhook" required />
                    </div>

                    <div class="space-y-2">
                        <Label>Event Types</Label>
                        <div class="grid grid-cols-2 gap-2">
                            <div v-for="type in eventTypes" :key="type" class="flex items-center space-x-2">
                                <Checkbox :id="type" :checked="form.event_types.includes(type)" @update:checked="toggleEventType(type)" />
                                <label :for="type" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                                    {{ type }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <Button type="submit" :disabled="form.processing">Add Webhook</Button>
                </form>
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle>Configured Webhooks</CardTitle>
            </CardHeader>
            <CardContent>
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>URL</TableHead>
                            <TableHead>Events</TableHead>
                            <TableHead class="text-right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="(webhook, index) in app.webhooks" :key="index">
                            <TableCell class="font-medium">{{ webhook.url }}</TableCell>
                            <TableCell>{{ webhook.event_types.join(', ') }}</TableCell>
                            <TableCell class="text-right">
                                <Button variant="destructive" size="sm" @click="removeWebhook(index)">Remove</Button>
                            </TableCell>
                        </TableRow>
                        <TableRow v-if="!app.webhooks || app.webhooks.length === 0">
                            <TableCell colspan="3" class="text-center text-gray-500 py-4">
                                No webhooks configured for this app.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
