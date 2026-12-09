import { createRouter, createWebHistory } from 'vue-router'
import BackofficeLayout from '@/layouts/BackofficeLayout.vue'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      component: BackofficeLayout,
      children: [
        {
          path: '',
          name: 'dashboard',
          component: () => import('@/modules/dashboard/DashboardView.vue'),
          meta: { title: 'Dashboard Ejecutivo' },
        },
        {
          path: 'cartera',
          name: 'debts',
          component: () => import('@/modules/debts/DebtsView.vue'),
          meta: { title: 'Cartera y Carga de Deudas' },
        },
        {
          path: 'campanas',
          name: 'campaigns',
          component: () => import('@/modules/campaigns/CampaignsView.vue'),
          meta: { title: 'Campañas WhatsApp' },
        },
        {
          path: 'conciliacion',
          name: 'reconciliation',
          component: () => import('@/modules/reconciliation/ReconciliationView.vue'),
          meta: { title: 'Conciliación y Bóveda' },
        },
        {
          path: 'documentos',
          name: 'documents',
          component: () => import('@/modules/documents/DocumentsView.vue'),
          meta: { title: 'Recibos y Solvencias' },
        },
        {
          path: 'configuracion',
          name: 'settings',
          component: () => import('@/modules/settings/SettingsView.vue'),
          meta: { title: 'Configuración y API Keys' },
        },
      ],
    },
  ],
})
