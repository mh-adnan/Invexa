<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as openingStockIndex, show as showOpeningStock, destroy as destroyOpeningStock } from '@/actions/App/Http/Controllers/Admin/Inventory/OpeningStockController'
import { create as createOpeningStock } from '@/actions/App/Http/Controllers/Admin/Inventory/OpeningStockController'
import { Plus, Package, Warehouse, Trash2, Eye } from 'lucide-vue-next'
import { ref } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'

interface OpeningStock {
    id: number
    quantity: string
    cost_price: string | null
    date: string
    notes: string | null
    product: { id: number; name: string; sku: string }
    warehouse: { id: number; name: string }
    created_by: { name: string } | null
}

const props = defineProps<{
    openingStocks: { data: OpeningStock[]; links: any[] }
}>()

const showDeleteModal = ref(false)
const stockToDelete = ref<OpeningStock | null>(null)

const confirmDelete = (stock: OpeningStock) => {
    stockToDelete.value = stock
    showDeleteModal.value = true
}

const deleteStock = () => {
    if (stockToDelete.value) {
        router.delete(destroyOpeningStock({ opening_stock: stockToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
const formatCurrency = (amount: string | null) => amount ? parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '-'
</script>

<template>
    <AdminLayout>
        <Head title="Opening Stock" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Opening Stock</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Initial inventory entries</p>
                </div>
                <Link :href="createOpeningStock()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    <Plus class="w-5 h-5" />
                    Add Opening Stock
                </Link>
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Cost Price</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total Value</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="stock in openingStocks.data" :key="stock.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white whitespace-nowrap">
                                {{ formatDate(stock.date) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                        <Package class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ stock.product.name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ stock.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Warehouse class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ stock.warehouse.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                {{ parseFloat(stock.quantity).toLocaleString() }}
                            </td>
                            <td class="px-6 py-4 text-right text-gray-500 dark:text-gray-400">
                                {{ formatCurrency(stock.cost_price) }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-green-600 dark:text-green-400">
                                {{ stock.cost_price ? formatCurrency(String(parseFloat(stock.quantity) * parseFloat(stock.cost_price))) : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="showOpeningStock({ opening_stock: stock.id })"
                                        class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <button @click="confirmDelete(stock)"
                                        class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="openingStocks.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No opening stock entries found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="openingStocks.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in openingStocks.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <!-- Delete Modal -->
        <ConfirmationModal :show="showDeleteModal" title="Delete Opening Stock" @close="showDeleteModal = false" @confirm="deleteStock">
            <p>Are you sure you want to delete this opening stock entry?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
