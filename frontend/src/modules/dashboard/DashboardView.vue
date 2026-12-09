<script setup lang="ts">
import { onMounted } from 'vue'
import { useAppStore } from '@/stores/app'

const appStore = useAppStore()

onMounted(() => {
  appStore.checkHealth()
})
</script>

<template>
  <div class="space-y-6">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
      <h3 class="text-base font-semibold text-slate-900">Dashboard Ejecutivo</h3>
      <p class="mt-1 text-sm text-slate-600">
        Resumen diario de cartera vencida, campañas WhatsApp y conciliación en Bóveda Bancaria.
      </p>

      <div class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium">
        <span
          class="h-2.5 w-2.5 rounded-full"
          :class="{
            'bg-emerald-500': appStore.apiStatus === 'ok',
            'bg-amber-400': appStore.apiStatus === 'checking',
            'bg-rose-500': appStore.apiStatus === 'error',
          }"
        />
        <span>Estado Core API (/api/v1/health): {{ appStore.apiStatus }}</span>
      </div>
    </div>
  </div>
</template>
