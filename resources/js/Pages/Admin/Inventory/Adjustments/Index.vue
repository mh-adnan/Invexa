<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as adjustmentsIndex, show as showAdjustment, destroy as destroyAdjustment, approve, reject } from '@/actions/App/Http/Controllers/Admin/Inventory/StockAdjustmentController'
import { create as createAdjustment } from '@/actions/App/Http/Controllers/Admin/Inventory/StockAdjustmentController'
import { Plus, Package, Clock, CheckCircle, XCircle, Trash2, Eye } from 'lucide-vue-next'
import { ref } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'

interface Adjustment {
    id: number
    adjustment_number: string
    quantity: string
    adjustment_type: 'add' | 'reduce'
    reason: string
    reason_label: string
    status: 'pending' | 'approved' | 'rejected'
    notes: string | null
    created_at: string
    approved_at: string | null
    product: { id: number; name: string; sku: string; primary_image?: { url: string } }
    warehouse: { id: number; name: string }
    created_by: { name: string } | null
    approved_by: { name: string } | null
}

const props = defineProps<{
    adjustments: { data: Adjustment[]; links: any[] }
}>()

const showDeleteModal = ref(false)
const adjustmentToDelete = ref<Adjustment | null>(null)

const confirmDelete = (adjustment: Adjustment) => {
    adjustmentToDelete.value = adjustment
    showDeleteModal.value = true
}

const deleteAdjustment = () => {
    if (adjustmentToDelete.value) {
        router.delete(destroyAdjustment({ adjustment: adjustmentToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const approveAdjustment = (adjustment: Adjustment) => {
    router.post(approve({ adjustment: adjustment.id }))
}

const rejectAdjustment = (adjustment: Adjustment) => {
    router.post(reject({ adjustment: adjustment.id }))
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        approved: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        rejected: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
</script>

<template>
    <AdminLayout>
        <Head title="Stock Adjustments" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Stock Adjustments</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage manual stock corrections</p>
                </div>
                <Link :href="createAdjustment()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                    <Plus class="w-5 h-5" />
                    New Adjustment
                </Link>
            </div>

            <!-- Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Adjustment #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Type</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Reason</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="adjustment in adjustments.data" :key="adjustment.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm text-gray-900 dark:text-white">{{ adjustment.adjustment_number }}</span>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(adjustment.created_at) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img v-if="adjustment.product.primary_image" :src="adjustment.product.primary_image.url" :alt="adjustment.product.name" class="w-full h-full object-cover">
                                        <Package v-else class="w-4 h-4 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ adjustment.product.name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ adjustment.product.sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ adjustment.warehouse.name }}</td>
                            <td class="px-6 py-4 text-center">
                                <span :class="adjustment.adjustment_type === 'add' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'"
                                    class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ adjustment.adjustment_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-medium"
                                :class="adjustment.adjustment_type === 'add' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                {{ adjustment.adjustment_type === 'add' ? '+' : '-' }}{{ parseFloat(adjustment.quantity).toLocaleString() }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ adjustment.reason_label }}</td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(adjustment.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ adjustment.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="showAdjustment({ adjustment: adjustment.id })"
                                        class="p-2 text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <template v-if="adjustment.status === 'pending'">
                                        <button @click="approveAdjustment(adjustment)"
                                            class="p-2 text-gray-500 hover:text-green-600 dark:text-gray-400 dark:hover:text-green-400">
                                            <CheckCircle class="w-4 h-4" />
                                        </button>
                                        <button @click="rejectAdjustment(adjustment)"
                                            class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400">
                                            <XCircle class="w-4 h-4" />
                                        </button>
                                        <button @click="confirmDelete(adjustment)"
                                            class="p-2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400">
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="adjustments.data.length === 0">
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No adjustments found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="adjustments.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in adjustments.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <!-- Delete Modal -->
        <ConfirmationModal :show="showDeleteModal" title="Delete Adjustment" @close="showDeleteModal = false" @confirm="deleteAdjustment">
            <p>Are you sure you want to delete adjustment <strong>{{ adjustmentToDelete?.adjustment_number }}</strong>?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
