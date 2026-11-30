<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as serialsIndex, show as showSerial, destroy as destroySerial, lookup, markDamaged, markLost, transfer } from '@/actions/App/Http/Controllers/Admin/Inventory/SerialController'
import { create as createSerial } from '@/actions/App/Http/Controllers/Admin/Inventory/SerialController'
import { Plus, Hash, Package, Warehouse, Search, Trash2, Eye, AlertTriangle, ArrowRightLeft } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import SearchableSelect from '@/Components/Common/SearchableSelect.vue'

interface Serial {
    id: number
    serial_number: string
    status: string
    product: { id: number; name: string; sku: string; primary_image?: { url: string } }
    batch: { id: number; batch_number: string } | null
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
    serials: { data: Serial[]; links: any[] }
    products: Product[]
    warehouses: WarehouseItem[]
    statuses: Record<string, string>
    filters: { product_id?: number; warehouse_id?: number; batch_id?: number; status?: string; search?: string }
}>()

const search = ref(props.filters.search || '')
const productId = ref(props.filters.product_id || '')
const warehouseId = ref(props.filters.warehouse_id || '')
const status = ref(props.filters.status || '')

const showDeleteModal = ref(false)
const serialToDelete = ref<Serial | null>(null)

const applyFilters = () => {
    router.get(serialsIndex(), {
        search: search.value || undefined,
        product_id: productId.value || undefined,
        warehouse_id: warehouseId.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true })
}

watch([search, productId, warehouseId, status], applyFilters, { debounce: 300 } as any)

const confirmDelete = (serial: Serial) => {
    serialToDelete.value = serial
    showDeleteModal.value = true
}

const deleteSerial = () => {
    if (serialToDelete.value) {
        router.delete(destroySerial({ serial: serialToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        in_stock: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        reserved: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        sold: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
        returned: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        damaged: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        lost: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}
</script>

<template>
    <AdminLayout>
        <Head title="Serial Numbers" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Serial Numbers</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Track individual product units by serial number</p>
                </div>
                <div class="flex gap-3">
                    <Link :href="lookup()"
                        class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 rounded-lg transition">
                        <Search class="w-5 h-5" />
                        Lookup
                    </Link>
                    <Link :href="createSerial()"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        <Plus class="w-5 h-5" />
                        Add Serials
                    </Link>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[200px] relative">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Search serial number..."
                        class="w-full pl-10 pr-4 py-2 bg-gray-50 dark:bg-gray-900/50 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:text-white text-sm" />
                </div>

                <SearchableSelect
                    v-model="productId"
                    :options="[{ id: '', name: 'All Products' }, ...products]"
                    placeholder="Select Product"
                    class="w-full md:w-[200px]"
                />

                <SearchableSelect
                    v-model="warehouseId"
                    :options="[{ id: '', name: 'All Warehouses' }, ...warehouses]"
                    placeholder="Select Warehouse"
                    class="w-full md:w-[200px]"
                />

                <SearchableSelect
                    v-model="status"
                    :options="[{ id: '', name: 'All Status' }, ...Object.entries(statuses).map(([id, name]) => ({ id, name }))]"
                    placeholder="Select Status"
                    class="w-full md:w-[150px]"
                />
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Serial #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Batch</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="serial in serials.data" :key="serial.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-medium text-gray-900 dark:text-white">{{ serial.serial_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img v-if="serial.product.primary_image" :src="serial.product.primary_image.url" :alt="serial.product.name" class="w-full h-full object-cover">
                                        <Package v-else class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ serial.product.name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ serial.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span v-if="serial.batch" class="text-sm font-mono text-gray-600 dark:text-gray-300">{{ serial.batch.batch_number }}</span>
                                <span v-else class="text-sm text-gray-400">-</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Warehouse class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ serial.warehouse.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(serial.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ statuses[serial.status] || serial.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="showSerial({ serial: serial.id })"
                                        class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <button v-if="serial.status === 'in_stock'" @click="confirmDelete(serial)"
                                        class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="serials.data.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No serial numbers found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="serials.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in serials.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <!-- Delete Modal -->
        <ConfirmationModal :show="showDeleteModal" title="Delete Serial" @close="showDeleteModal = false" @confirm="deleteSerial">
            <p>Are you sure you want to delete serial <strong class="font-mono">{{ serialToDelete?.serial_number }}</strong>?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
