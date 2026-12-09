<script setup lang="ts">
import { RouterLink, RouterView, useRoute } from 'vue-router'
import {
  LayoutDashboard,
  FileSpreadsheet,
  MessageSquareShare,
  Landmark,
  FileCheck2,
  Settings,
} from 'lucide-vue-next'
import { useAppStore } from '@/stores/app'

const route = useRoute()
const appStore = useAppStore()

const navItems = [
  { name: 'Dashboard', to: '/', icon: LayoutDashboard },
  { name: 'Cartera y Deudas', to: '/cartera', icon: FileSpreadsheet },
  { name: 'Campañas WhatsApp', to: '/campanas', icon: MessageSquareShare },
  { name: 'Conciliación Bóveda', to: '/conciliacion', icon: Landmark },
  { name: 'Recibos y Solvencias', to: '/documentos', icon: FileCheck2 },
  { name: 'Configuración', to: '/configuracion', icon: Settings },
]
</script>

<template>
  <div class="flex min-h-screen bg-slate-50">
    <aside class="w-64 border-r border-slate-200 bg-white px-4 py-6">
      <div class="mb-8 px-2">
        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">
          Authenology C.A.
        </p>
        <h1 class="mt-1 text-lg font-bold text-slate-900">Kobrax</h1>
        <p class="mt-0.5 text-xs text-slate-500">{{ appStore.tenantName }}</p>
      </div>

      <nav class="space-y-1">
        <RouterLink
          v-for="item in navItems"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors"
          :class="
            route.path === item.to
              ? 'bg-indigo-50 text-indigo-700'
              : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
          "
        >
          <component :is="item.icon" class="h-4 w-4" />
          <span>{{ item.name }}</span>
        </RouterLink>
      </nav>
    </aside>

    <div class="flex flex-1 flex-col">
      <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-8">
        <h2 class="text-base font-semibold text-slate-800">
          {{ route.meta.title || 'Panel de Control' }}
        </h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
          API {{ appStore.apiVersion }} · BCV Bs. {{ appStore.bcvRate }}
        </span>
      </header>

      <main class="flex-1 p-8">
        <RouterView />
      </main>
    </div>
  </div>
</template>
