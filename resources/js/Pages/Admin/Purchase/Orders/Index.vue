<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as ordersIndex, show as showOrder, create as createOrder, submit, approve, cancel, destroy as destroyOrder } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import { Plus, FileText, Search, Building2, Warehouse, Clock, CheckCircle, XCircle, Trash2, Eye, Send, Check } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import { Button } from '@/Components/ui/button'

interface Order {
    id: number
    order_number: string
    status: string
    order_date: string
    expected_date: string | null
    total: string
    supplier: { id: number; name: string; code: string }
    warehouse: { id: number; name: string }
    created_by: { id: number; name: string } | null
}

interface Supplier {
    id: number
    name: string
    code: string
}

const props = defineProps<{
    orders: { data: Order[]; links: any[] }
    suppliers: Supplier[]
    statuses: Record<string, string>
    filters: { supplier_id?: number; status?: string; search?: string }
}>()

const search = ref(props.filters.search || '')
const supplierId = ref(props.filters.supplier_id || '')
const status = ref(props.filters.status || '')

const showDeleteModal = ref(false)
const orderToDelete = ref<Order | null>(null)

const applyFilters = () => {
    router.get(ordersIndex(), {
        search: search.value || undefined,
        supplier_id: supplierId.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true })
}

watch([search, supplierId, status], applyFilters, { debounce: 300 } as any)

const confirmDelete = (order: Order) => {
    orderToDelete.value = order
    showDeleteModal.value = true
}

const deleteOrder = () => {
    if (orderToDelete.value) {
        router.delete(destroyOrder({ order: orderToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        approved: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        partial: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
        completed: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        cancelled: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
const formatCurrency = (amount: string) => parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
const formatQuantity = (quantity: string | number) => Math.round(parseFloat(quantity.toString()))
</script>

<template>
    <AdminLayout>
        <Head title="Purchase Orders" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Purchase Orders</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage orders to suppliers</p>
                </div>
                <Button :href="createOrder()" as="Link">
                    <Plus class="w-5 h-5 mr-2" />
                    New Order
                </Button>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[300px] relative">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Search order number..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                </div>
                <SearchableSelect
                    v-model="supplierId"
                    :options="[{ id: '', name: 'All Suppliers' }, ...suppliers]"
                    :placeholder="__('Select Supplier')"
                    class="w-full md:w-[200px]"
                />
                <SearchableSelect
                    v-model="status"
                    :options="[{ id: '', name: 'All Status' }, ...Object.entries(statuses).map(([key, label]) => ({ id: key, name: label }))]"
                    :placeholder="__('Select Status')"
                    class="w-full md:w-[150px]"
                />
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Order #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Date</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Total</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-medium text-gray-900 dark:text-white">{{ order.order_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Building2 class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ order.supplier.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Warehouse class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ order.warehouse.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-300">
                                {{ formatDate(order.order_date) }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                {{ formatCurrency(order.total) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(order.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                                    {{ statuses[order.status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <Button :href="showOrder({ order: order.id })" variant="ghost" size="icon" as="Link" class="text-gray-500 hover:text-blue-600" title="View Order">
                                        <Eye class="w-4 h-4" />
                                    </Button>
                                    <Button v-if="order.status === 'draft'" @click="router.post(submit({ order: order.id }))" variant="ghost" size="icon" class="text-gray-500 hover:text-yellow-600" title="Submit Order">
                                        <Send class="w-4 h-4" />
                                    </Button>
                                    <Button v-if="order.status === 'pending'" @click="router.post(approve({ order: order.id }))" variant="ghost" size="icon" class="text-gray-500 hover:text-green-600" title="Approve Order">
                                        <Check class="w-4 h-4" />
                                    </Button>
                                    <Button v-if="order.status === 'draft'" @click="confirmDelete(order)" variant="ghost" size="icon" class="text-gray-500 hover:text-red-600" title="Delete Order">
                                        <Trash2 class="w-4 h-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="orders.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">No orders found</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="orders.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in orders.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <ConfirmationModal :show="showDeleteModal" title="Delete Order" @close="showDeleteModal = false" @confirm="deleteOrder">
            <p>Are you sure you want to delete order <strong class="font-mono">{{ orderToDelete?.order_number }}</strong>?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
