<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as batchesIndex, show as showBatch, destroy as destroyBatch, expiring as expiringBatches, quarantine } from '@/actions/App/Http/Controllers/Admin/Inventory/BatchController'
import { create as createBatch } from '@/actions/App/Http/Controllers/Admin/Inventory/BatchController'
import { Plus, Package, Warehouse, Calendar, AlertTriangle, Trash2, Eye, ShieldAlert, Search } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'

interface Batch {
    id: number
    batch_number: string
    quantity: string
    available_quantity: string
    manufacturing_date: string | null
    expiry_date: string | null
    cost_price: string | null
    status: 'active' | 'expired' | 'depleted' | 'quarantined'
    days_until_expiry: number | null
    is_expired: boolean
    is_expiring_soon: boolean
    product: { id: number; name: string; sku: string; primary_image?: { url: string } }
    warehouse: { id: number; name: string }
}

interface Product {
    id: number
    name: string
    sku: string
}

interface WarehouseItem {
    id: number
    name: string
}

const props = defineProps<{
    batches: { data: Batch[]; links: any[] }
    products: Product[]
    warehouses: WarehouseItem[]
    filters: { product_id?: number; warehouse_id?: number; status?: string; expiring?: boolean; search?: string }
}>()

const search = ref(props.filters.search || '')
const productId = ref(props.filters.product_id || '')
const warehouseId = ref(props.filters.warehouse_id || '')
const status = ref(props.filters.status || '')
const expiring = ref(props.filters.expiring || false)

const showDeleteModal = ref(false)
const batchToDelete = ref<Batch | null>(null)

const applyFilters = () => {
    router.get(batchesIndex(), {
        search: search.value || undefined,
        product_id: productId.value || undefined,
        warehouse_id: warehouseId.value || undefined,
        status: status.value || undefined,
        expiring: expiring.value || undefined,
    }, { preserveState: true })
}

watch([search, productId, warehouseId, status, expiring], applyFilters, { debounce: 300 } as any)

const confirmDelete = (batch: Batch) => {
    batchToDelete.value = batch
    showDeleteModal.value = true
}

const deleteBatch = () => {
    if (batchToDelete.value) {
        router.delete(destroyBatch({ batch: batchToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        active: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        expired: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        depleted: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        quarantined: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}

const formatDate = (date: string | null) => date ? new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }) : '-'
</script>

<template>
    <AdminLayout>
        <Head title="Batches" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Batches</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage product batches and expiry dates</p>
                </div>
                <div class="flex gap-3">
                    <Link :href="expiringBatches()"
                        class="inline-flex items-center gap-2 px-4 py-2 text-yellow-700 bg-yellow-100 hover:bg-yellow-200 dark:bg-yellow-900 dark:text-yellow-300 rounded-lg transition">
                        <AlertTriangle class="w-5 h-5" />
                        Expiry Alerts
                    </Link>
                    <Link :href="createBatch()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        <Plus class="w-5 h-5" />
                        New Batch
                    </Link>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[300px] relative">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Search batch number..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                </div>
                <SearchableSelect
                    v-model="productId"
                    :options="[{ id: '', name: 'All Products' }, ...products]"
                    :placeholder="__('Select Product')"
                    class="w-full md:w-[200px]"
                />
                <SearchableSelect
                    v-model="warehouseId"
                    :options="[{ id: '', name: 'All Warehouses' }, ...warehouses]"
                    :placeholder="__('Select Warehouse')"
                    class="w-full md:w-[200px]"
                />
                <SearchableSelect
                    v-model="status"
                    :options="[
                        { id: '', name: 'All Status' },
                        { id: 'active', name: 'Active' },
                        { id: 'expired', name: 'Expired' },
                        { id: 'depleted', name: 'Depleted' },
                        { id: 'quarantined', name: 'Quarantined' }
                    ]"
                    :placeholder="__('Select Status')"
                    class="w-full md:w-[150px]"
                />
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Batch #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Expiry</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="batch in batches.data" :key="batch.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm text-gray-900 dark:text-white">{{ batch.batch_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img v-if="batch.product.primary_image" :src="batch.product.primary_image.url" :alt="batch.product.name" class="w-full h-full object-cover">
                                        <Package v-else class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ batch.product.name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ batch.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Warehouse class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ batch.warehouse.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ parseFloat(batch.available_quantity).toLocaleString() }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400"> / {{ parseFloat(batch.quantity).toLocaleString() }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div v-if="batch.expiry_date" class="flex items-center justify-center gap-1">
                                    <Calendar class="w-4 h-4" :class="batch.is_expired ? 'text-red-500' : batch.is_expiring_soon ? 'text-yellow-500' : 'text-gray-400'" />
                                    <span :class="batch.is_expired ? 'text-red-600 dark:text-red-400' : batch.is_expiring_soon ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-900 dark:text-white'" class="text-sm">
                                        {{ formatDate(batch.expiry_date) }}
                                    </span>
                                </div>
                                <span v-else class="text-sm text-gray-400">-</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(batch.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ batch.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="showBatch({ batch: batch.id })"
                                        class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <button v-if="batch.status === 'active'" @click="router.post(quarantine({ batch: batch.id }))"
                                        class="p-2 text-gray-500 hover:text-yellow-600 dark:text-gray-400 dark:hover:text-yellow-400">
                                        <ShieldAlert class="w-4 h-4" />
                                    </button>
                                    <button @click="confirmDelete(batch)"
                                        class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="batches.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No batches found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="batches.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in batches.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <!-- Delete Modal -->
        <ConfirmationModal :show="showDeleteModal" title="Delete Batch" @close="showDeleteModal = false" @confirm="deleteBatch">
            <p>Are you sure you want to delete batch <strong>{{ batchToDelete?.batch_number }}</strong>?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
