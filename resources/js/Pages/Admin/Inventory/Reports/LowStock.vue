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
import { Search, Filter, AlertTriangle, Eye } from 'lucide-vue-next'
import { Badge } from '@/Components/ui/badge'
import { debounce } from 'lodash'

const props = defineProps<{
  products: {
    data: any[]
    links: any[]
    meta: any
  }
  warehouses: any[]
  categories: any[]
  filters: {
    search?: string
    warehouse_id?: string
    category_id?: string
  }
}>()

const search = ref(props.filters.search || '')
const warehouseId = ref(props.filters.warehouse_id || 'all')
const categoryId = ref(props.filters.category_id || 'all')

const handleSearch = debounce(() => {
  router.get(
    route('admin.inventory.reports.low-stock'),
    {
      search: search.value,
      warehouse_id: warehouseId.value === 'all' ? null : warehouseId.value,
      category_id: categoryId.value === 'all' ? null : categoryId.value,
    },
    { preserveState: true, replace: true }
  )
}, 300)

watch([warehouseId, categoryId], handleSearch)

const getStockForProduct = (product: any) => {
    // If filtering by warehouse, we should show stock for that warehouse (which is handled by query in controller)
    // The controller returns products joined with stocks or loaded stocks.
    // Given the controller implementation:
    // ->with(['stocks' => function($q) use ($request) { $q->when($request->warehouse_id, fn($sq) => $sq->where('warehouse_id', $request->warehouse_id)); }])

    // We can sum the stocks relation.
    return product.stocks.reduce((acc: number, stock: any) => acc + Number(stock.quantity), 0)
}
</script>

<template>
  <Head title="Low Stock Report" />

  <AdminLayout>
    <div class="space-y-6 animate-fade-in">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 border-b border-slate-200 dark:border-slate-800 pb-6">
        <div>
          <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
            <Link :href="route('admin.inventory.stock.index')" class="hover:text-brand-500">{{ __('Inventory') }}</Link>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-slate-400">{{ __('Reports') }}</span>
            <ChevronRight :size="8" class="opacity-40" />
            <span class="text-brand-500">{{ __('Low Stock') }}</span>
          </div>
          <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Low Stock Report') }}</h2>
          <p class="text-xs font-medium text-slate-500 mt-1">{{ __('Products below minimum stock levels.') }}</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[300px] relative">
          <Search class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
          <input
            v-model="search"
            :placeholder="__('Search product name or SKU...')"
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

        <SearchableSelect
            v-model="categoryId"
            :options="[{ id: 'all', name: __('All Categories') }, ...categories]"
            :placeholder="__('Select Category')"
            class="w-full md:w-[200px]"
        />
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <table class="w-full">
          <thead class="bg-slate-50 dark:bg-slate-900/50">
            <tr>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Product') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('SKU') }}</th>
              <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Category') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Min Level') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Current Stock') }}</th>
              <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Action') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            <tr v-for="product in products.data" :key="product.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
              <td class="px-6 py-4">
                <div class="font-bold text-slate-900 dark:text-white text-sm">{{ product.name }}</div>
              </td>
              <td class="px-6 py-4 text-sm text-slate-500">{{ product.sku }}</td>
              <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ product.category?.name || '-' }}</td>
              <td class="px-6 py-4 text-right text-sm font-bold text-slate-500">{{ product.min_stock_level }}</td>
              <td class="px-6 py-4 text-right">
                 <span class="text-sm font-black text-red-500">
                    {{ Number(getStockForProduct(product)).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                 </span>
              </td>
              <td class="px-6 py-4 text-right">
                 <Link :href="route('admin.inventory.stock.show', product.id)" class="w-8 h-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-brand-50 hover:text-brand-600 transition-all inline-flex" :title="__('View Stock')">
                    <Eye :size="16" />
                 </Link>
              </td>
            </tr>
             <tr v-if="products.data.length === 0">
              <td colspan="6" class="text-center py-12 text-slate-400 text-sm">
                {{ __('No low stock products found matching the criteria.') }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <Pagination :links="products.links" />
    </div>
  </AdminLayout>
</template>
