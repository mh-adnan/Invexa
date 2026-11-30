<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { movements } from '@/actions/App/Http/Controllers/Admin/Inventory/StockController'
import { Package, Search, ArrowRight, Calendar, Filter } from 'lucide-vue-next'
import { ref, watch } from 'vue'

interface Movement {
    id: number
    type: string
    quantity: string
    balance_before: string
    balance_after: string
    notes: string | null
    created_at: string
    product: { id: number; name: string; sku: string; primary_image?: { url: string } }
    warehouse: { id: number; name: string }
    created_by: { name: string } | null
}

interface Product {
    id: number
    name: string
    sku: string
}

interface Warehouse {
    id: number
    name: string
}

const props = defineProps<{
    movements: { data: Movement[]; links: any[] }
    products: Product[]
    warehouses: Warehouse[]
    filters: { product_id?: number; warehouse_id?: number; type?: string; date_from?: string; date_to?: string }
}>()

const productId = ref(props.filters.product_id || '')
const warehouseId = ref(props.filters.warehouse_id || '')
const type = ref(props.filters.type || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

const applyFilters = () => {
    router.get(movements(), {
        product_id: productId.value || undefined,
        warehouse_id: warehouseId.value || undefined,
        type: type.value || undefined,
        date_from: dateFrom.value || undefined,
        date_to: dateTo.value || undefined,
    }, { preserveState: true })
}

const movementTypes = [
    { value: 'in', label: 'Stock In' },
    { value: 'out', label: 'Stock Out' },
    { value: 'adjustment', label: 'Adjustment' },
    { value: 'transfer_in', label: 'Transfer In' },
    { value: 'transfer_out', label: 'Transfer Out' },
    { value: 'opening', label: 'Opening Stock' },
    { value: 'return', label: 'Return' },
]

const getMovementTypeLabel = (t: string) => movementTypes.find(m => m.value === t)?.label || t

const getMovementTypeColor = (t: string) => {
    const colors: Record<string, string> = {
        in: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        out: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        adjustment: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        transfer_in: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        transfer_out: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
        opening: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        return: 'bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-300',
    }
    return colors[t] || 'bg-gray-100 text-gray-700'
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })
</script>

<template>
    <AdminLayout>
        <Head title="Stock Movements" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Stock Movements</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Complete audit trail of all stock changes</p>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
                <div class="flex items-center gap-2 mb-4">
                    <Filter class="w-5 h-5 text-gray-400" />
                    <span class="font-medium text-gray-700 dark:text-gray-300">Filters</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <SearchableSelect
                        v-model="productId"
                        :options="[{ id: '', name: 'All Products' }, ...products]"
                        :placeholder="__('Select Product')"
                        @change="applyFilters"
                    />
                    <SearchableSelect
                        v-model="warehouseId"
                        :options="[{ id: '', name: 'All Warehouses' }, ...warehouses]"
                        :placeholder="__('Select Warehouse')"
                        @change="applyFilters"
                    />
                    <SearchableSelect
                        v-model="type"
                        :options="[{ value: '', label: 'All Types' }, ...movementTypes]"
                        :placeholder="__('Select Type')"
                        label-key="label"
                        value-key="value"
                        @change="applyFilters"
                    />
                    <input v-model="dateFrom" @change="applyFilters" type="date" placeholder="From Date"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                    <input v-model="dateTo" @change="applyFilters" type="date" placeholder="To Date"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Type</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Balance</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="movement in movements.data" :key="movement.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                {{ formatDate(movement.created_at) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img v-if="movement.product.primary_image" :src="movement.product.primary_image.url" :alt="movement.product.name" class="w-full h-full object-cover">
                                        <Package v-else class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ movement.product.name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ movement.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ movement.warehouse.name }}</td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getMovementTypeColor(movement.type)" class="px-2 py-1 text-xs font-medium rounded-full">
                                    {{ getMovementTypeLabel(movement.type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span :class="parseFloat(movement.quantity) >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-medium">
                                    {{ parseFloat(movement.quantity) >= 0 ? '+' : '' }}{{ parseFloat(movement.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                    <span>{{ parseFloat(movement.balance_before).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                                    <ArrowRight class="w-4 h-4" />
                                    <span class="font-medium text-gray-900 dark:text-white">{{ parseFloat(movement.balance_after).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ movement.created_by?.name || 'System' }}</td>
                        </tr>
                        <tr v-if="movements.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No movements found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="movements.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in movements.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>
    </AdminLayout>
</template>
