<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import DashboardBreadcrumb from '@/Components/Common/DashboardBreadcrumb.vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/Components/ui/table'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/Components/ui/select'
import Pagination from '@/Components/Common/Pagination.vue'
import { Search, Filter, AlertTriangle, CalendarOff } from 'lucide-vue-next'
import { Badge } from '@/Components/ui/badge'
import { debounce } from 'lodash'

const props = defineProps<{
  batches: {
    data: any[]
    links: any[]
    meta: any
  }
  warehouses: any[]
  filters: {
    search?: string
    warehouse_id?: string
    days?: number
  }
}>()

const search = ref(props.filters.search || '')
const warehouseId = ref(props.filters.warehouse_id || 'all')
const days = ref(props.filters.days || 30)

const handleSearch = debounce(() => {
  router.get(
    route('admin.inventory.reports.expiry'),
    {
      search: search.value,
      warehouse_id: warehouseId.value === 'all' ? null : warehouseId.value,
      days: days.value,
    },
    { preserveState: true, replace: true }
  )
}, 300)

watch([warehouseId, days], handleSearch)

const getDaysUntilExpiry = (expiryDate: string) => {
    const today = new Date()
    const expiry = new Date(expiryDate)
    const diffTime = expiry.getTime() - today.getTime()
    return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
}
const daysString = computed({
  get: () => String(days.value),
  set: (val: string) => days.value = Number(val)
})
</script>

<template>
  <Head title="Expiry Report" />

  <AdminLayout>
    <div class="space-y-6 animate-fade-in">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 border-b border-slate-200 dark:border-slate-800 pb-6">
        <div>
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
            <Link :href="route('admin.inventory.stock.index')" class="hover:text-brand-500">{{ __('Inventory') }}</Link>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-slate-400">{{ __('Reports') }}</span>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-brand-500">{{ __('Expiry Report') }}</span>
          </div>
          <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Batch Expiry Report') }}</h2>
          <p class="text-xs font-medium text-slate-500 mt-1">{{ __('Batches expiring soon or already expired.') }}</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[300px] relative">
          <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
          <input
            v-model="search"
            :placeholder="__('Search product or batch number...')"
            class="w-full pl-11 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-sm"
            @input="handleSearch"
          />
        </div>

        <SearchableSelect
            v-model="warehouseId"
            :options="[{ id: 'all', name: __('All Warehouses') }, ...warehouses]"
            :placeholder="__('Select Warehouse')"
            class="w-full md:w-[200px]"
        />

        <div class="flex items-center gap-3">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest whitespace-nowrap">{{ __('Expires within') }}:</span>
            <SearchableSelect
                v-model="days"
                :options="[
                    { id: 7, name: __('7 Days') },
                    { id: 15, name: __('15 Days') },
                    { id: 30, name: __('30 Days') },
                    { id: 60, name: __('60 Days') },
                    { id: 90, name: __('90 Days') }
                ]"
                :placeholder="__('Select Days')"
                class="w-full md:w-[150px]"
            />
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <table class="w-full">
          <thead class="bg-slate-50 dark:bg-slate-900/50">
            <tr>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Product') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Batch Number') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Warehouse') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Expiry Date') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Days Left') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Quantity') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Status') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <tr v-for="batch in batches.data" :key="batch.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
              <td class="px-6 py-4">
                <div class="font-bold text-slate-900 dark:text-white text-sm">{{ batch.product?.name }}</div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ batch.product?.sku }}</div>
              </td>
              <td class="px-6 py-4 text-sm font-mono text-slate-600 dark:text-slate-400">{{ batch.batch_number }}</td>
              <td class="px-6 py-4 text-sm text-slate-500">{{ batch.warehouse?.name }}</td>
              <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                {{ new Date(batch.expiry_date).toLocaleDateString() }}
              </td>
              <td class="px-6 py-4">
                 <span class="text-sm font-bold" :class="getDaysUntilExpiry(batch.expiry_date) < 0 ? 'text-red-500' : 'text-amber-500'">
                    {{ getDaysUntilExpiry(batch.expiry_date) }} {{ __('days') }}
                 </span>
              </td>
              <td class="px-6 py-4 text-right text-sm font-bold text-slate-700 dark:text-slate-300">
                {{ Number(batch.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
              </td>
              <td class="px-6 py-4">
                 <span :class="['px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider',
                   getDaysUntilExpiry(batch.expiry_date) < 0 ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400' : 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400']">
                    {{ getDaysUntilExpiry(batch.expiry_date) < 0 ? __('Expired') : __('Expiring Soon') }}
                 </span>
              </td>
            </tr>
             <tr v-if="batches.data.length === 0">
              <td colspan="7" class="text-center py-12 text-slate-400 text-sm">
                {{ __('No expiring batches found within the selected period.') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination :links="batches.links" />
    </div>
  </AdminLayout>
</template>
