<script setup lang="ts">
import { ref, watch } from 'vue'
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
import { Search, Filter, Download, ArrowRight, ArrowLeft, RefreshCw, ShoppingCart, Truck, ShieldAlert } from 'lucide-vue-next'
import { Badge } from '@/Components/ui/badge'
import { debounce } from 'lodash'

const props = defineProps<{
  movements: {
    data: any[]
    links: any[]
    meta: any
  }
  warehouses: any[]
  types: string[]
  filters: {
    search?: string
    type?: string
    start_date?: string
    end_date?: string
    warehouse_id?: string
  }
}>()

const search = ref(props.filters.search || '')
const type = ref(props.filters.type || 'all')
const startDate = ref(props.filters.start_date || '')
const endDate = ref(props.filters.end_date || '')
const warehouseId = ref(props.filters.warehouse_id || 'all')

const handleSearch = debounce(() => {
  router.get(
    route('admin.inventory.reports.stock-movements'),
    {
      search: search.value,
      type: type.value === 'all' ? null : type.value,
      start_date: startDate.value,
      end_date: endDate.value,
      warehouse_id: warehouseId.value === 'all' ? null : warehouseId.value,
    },
    { preserveState: true, replace: true }
  )
}, 300)

watch([type, startDate, endDate, warehouseId], handleSearch)

const getMovementIcon = (type: string) => {
    switch(type) {
        case 'in': return ArrowRight
        case 'out': return ArrowLeft
        case 'adjustment': return RefreshCw
        case 'sale': return ShoppingCart
        case 'return': return RefreshCw // Reusing icon
        case 'purchase': return Truck
        case 'transfer_in': return ArrowRight
        case 'transfer_out': return ArrowLeft
        default: return CheckCircle
    }
}

const getMovementVariant = (type: string) => {
    if (['in', 'purchase', 'transfer_in', 'return'].includes(type)) return 'success'
    if (['out', 'sale', 'transfer_out'].includes(type)) return 'destructive'
    return 'secondary'
}
</script>

<template>
  <Head title="Stock Movement Report" />

  <AdminLayout>
    <div class="space-y-6 animate-fade-in">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 border-b border-slate-200 dark:border-slate-800 pb-6">
        <div>
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
            <Link :href="route('admin.inventory.stock.index')" class="hover:text-brand-500">{{ __('Inventory') }}</Link>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-slate-400">{{ __('Reports') }}</span>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-brand-500">{{ __('Stock Movements') }}</span>
          </div>
          <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Stock Movements') }}</h2>
          <p class="text-xs font-medium text-slate-500 mt-1">{{ __('History of all stock transactions.') }}</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[300px] relative">
          <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
          <input
            v-model="search"
            :placeholder="__('Search product...')"
            class="w-full pl-11 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-sm"
            @input="handleSearch"
          />
        </div>

        <SearchableSelect
            v-model="type"
            :options="[{ id: 'all', name: __('All Types') }, ...types.map(t => ({ id: t, name: t.toUpperCase().replace('_', ' ') }))]"
            :placeholder="__('Select Type')"
            class="w-full md:w-[150px]"
        />

        <SearchableSelect
            v-model="warehouseId"
            :options="[{ id: 'all', name: __('All Warehouses') }, ...warehouses]"
            :placeholder="__('Select Warehouse')"
            class="w-full md:w-[180px]"
        />

        <div class="flex items-center gap-2">
            <input type="date" v-model="startDate" class="px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-sm" />
            <span class="text-slate-400">-</span>
            <input type="date" v-model="endDate" class="px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-sm" />
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <table class="w-full">
          <thead class="bg-slate-50 dark:bg-slate-900/50">
            <tr>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Date') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Type') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Product') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Warehouse') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Quantity') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Balance') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('User') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <tr v-for="movement in movements.data" :key="movement.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
              <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                {{ new Date(movement.created_at).toLocaleString() }}
              </td>
              <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">
                <span :class="['px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider',
                  ['in', 'purchase', 'transfer_in', 'return'].includes(movement.type) ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400' :
                  ['out', 'sale', 'transfer_out'].includes(movement.type) ? 'bg-red-50 text-red-600 dark:bg-red-500/10 dark:text-red-400' :
                  'bg-slate-50 text-slate-600 dark:bg-slate-500/10 dark:text-slate-400']">
                    {{ movement.type.toUpperCase().replace('_', ' ') }}
                </span>
              </td>
              <td class="px-6 py-4">
                 <div class="font-bold text-slate-900 dark:text-white text-sm">{{ movement.product?.name }}</div>
                 <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ movement.product?.sku }}</div>
              </td>
              <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ movement.warehouse?.name }}</td>
              <td class="px-6 py-4 text-right">
                <span class="text-sm font-bold" :class="movement.quantity > 0 ? 'text-emerald-600' : 'text-red-600'">
                    {{ movement.quantity > 0 ? '+' : '' }}{{ Number(movement.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                </span>
              </td>
              <td class="px-6 py-4 text-right text-xs font-bold text-slate-400">
                {{ Number(movement.balance_after).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
              </td>
              <td class="px-6 py-4 text-xs text-slate-500">
                {{ movement.creator?.name || 'System' }}
              </td>
            </tr>
             <tr v-if="movements.data.length === 0">
              <td colspan="7" class="text-center py-12 text-slate-400 text-sm">
                {{ __('No movements found for the selected period.') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination :links="movements.links" />
    </div>
  </AdminLayout>
</template>
