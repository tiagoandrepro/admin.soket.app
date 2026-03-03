<script setup>
import { cn } from "@/lib/utils";
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
  Field,
  FieldGroup,
  FieldLabel,
  FieldError,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { useForm, Head, Link } from '@inertiajs/vue3';
import { GalleryVerticalEnd } from 'lucide-vue-next';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'),
  });
};
</script>

<template>
  <Head title="Login" />
  
  <div class="flex min-h-svh flex-col items-center justify-center bg-muted p-6 md:p-10">
    <div class="w-full max-w-sm md:max-w-3xl">
      <div class="flex flex-col gap-6">
        <Card class="overflow-hidden p-0">
          <CardContent class="grid p-0 md:grid-cols-2">
            <form @submit.prevent="submit" class="p-6 md:p-8">
              <FieldGroup class="gap-6">
                <div class="flex flex-col items-center gap-2 text-center">
                  <h1 class="text-2xl font-bold">Welcome back</h1>
                  <p class="text-muted-foreground text-balance">
                    Login to your Soketi Control Plane account
                  </p>
                </div>
                
                <Field>
                  <FieldLabel for="email"> Email </FieldLabel>
                  <Input
                    id="email"
                    v-model="form.email"
                    type="email"
                    placeholder="admin@soketi.app"
                    required
                    :class="{ 'border-destructive': form.errors.email }"
                  />
                  <FieldError v-if="form.errors.email">{{ form.errors.email }}</FieldError>
                </Field>
                
                <Field>
                  <div class="flex items-center">
                    <FieldLabel for="password"> Password </FieldLabel>
                    <a
                      href="#"
                      class="ml-auto text-sm underline-offset-2 hover:underline"
                    >
                      Forgot your password?
                    </a>
                  </div>
                  <Input 
                    id="password" 
                    v-model="form.password" 
                    type="password" 
                    required 
                    :class="{ 'border-destructive': form.errors.password }"
                  />
                  <FieldError v-if="form.errors.password">{{ form.errors.password }}</FieldError>
                </Field>

                <Button type="submit" class="w-full" :disabled="form.processing">
                  Login
                </Button>

                <div class="relative text-center text-sm after:absolute after:inset-0 after:top-1/2 after:z-0 after:flex after:items-center after:border-t after:border-border">
                  <span class="relative z-10 bg-card px-2 text-muted-foreground">
                    Or
                  </span>
                </div>

                <div class="text-center text-sm">
                  Don&apos;t have an account?
                  <a href="#" class="underline underline-offset-4">
                    Contact your admin
                  </a>
                </div>
              </FieldGroup>
            </form>
            <div class="bg-muted relative hidden md:block">
              <div class="absolute inset-0 flex flex-col items-center justify-center p-12 text-center bg-blue-600 text-white">
                <div class="flex h-12 w-12 items-center justify-center rounded-md bg-white/20 mb-6">
                  <GalleryVerticalEnd class="size-6" />
                </div>
                <h2 class="text-3xl font-bold leading-tight mb-4">Soketi Control Plane</h2>
                <p class="opacity-80 text-lg">Reliable, real-time messaging at scale. Manage your clusters from a single pane of glass.</p>
              </div>
            </div>
          </CardContent>
        </Card>
        <div class="text-balance text-center text-xs text-muted-foreground [&_a]:underline [&_a]:underline-offset-4 hover:[&_a]:text-primary">
          By clicking continue, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
        </div>
      </div>
    </div>
  </div>
</template>
