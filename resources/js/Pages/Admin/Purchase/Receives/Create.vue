<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as receivesIndex, store as storeReceive } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseReceiveController'
import { show as showOrder } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import { ArrowLeft, Save, Package, Building2, Warehouse, Calendar } from 'lucide-vue-next'
import { ref, watch, computed } from 'vue'
import { Button } from '@/Components/ui/button'

interface OrderItem {
    id: number
    quantity: string
    received_quantity: string
    unit_price: string
    product: { id: number; name: string; sku: string }
}

interface Order {
    id: number
    order_number: string
    supplier: { id: number; name: string; code: string }
    warehouse: { id: number; name: string }
    items: OrderItem[]
}

interface PendingOrder {
    id: number
    order_number: string
    supplier: { id: number; name: string }
}

const props = defineProps<{
    order: Order | null
    pendingOrders: PendingOrder[]
    batches: any[]
}>()

const selectedOrderId = ref(props.order?.id || '')

const form = useForm({
    purchase_order_id: props.order?.id || '',
    warehouse_id: props.order?.warehouse?.id || '',
    receive_date: new Date().toISOString().split('T')[0],
    notes: '',
    items: props.order ? props.order.items.map(item => ({
        purchase_order_item_id: item.id,
        product_name: item.product.name,
        product_sku: item.product.sku,
        ordered_qty: parseFloat(item.quantity),
        received_qty: parseFloat(item.received_quantity),
        remaining_qty: parseFloat(item.quantity) - parseFloat(item.received_quantity),
        quantity: parseFloat(item.quantity) - parseFloat(item.received_quantity),
        unit_cost: parseFloat(item.unit_price),
        batch_id: '',
        batch_number: '',
        manufacturing_date: '',
        expiry_date: '',
    })).filter(item => item.remaining_qty > 0) : [],
})

const selectOrder = () => {
    if (selectedOrderId.value) {
        window.location.href = receivesIndex.definition.url.replace(/\/+$/, '') + '/create?order_id=' + selectedOrderId.value
    }
}

const formatCurrency = (amount: number) => amount.toLocaleString('en-US', { style: 'currency', currency: 'USD' })

const totalValue = computed(() => form.items.reduce((sum, item) => sum + (item.quantity * item.unit_cost), 0))

const submit = () => {
    form.post(storeReceive())
}
</script>

<template>
    <AdminLayout>
        <Head title="Receive Goods" />

        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex items-center gap-4">
                <Button :href="order ? showOrder.url({ order: order.id }) : receivesIndex()" variant="outline" size="icon" as="Link"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow border-none text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <ArrowLeft class="w-5 h-5" />
                </Button>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Receive Goods (GRN)</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ order ? `Receiving for ${order.order_number}` : 'Select a purchase order to receive goods' }}
                    </p>
                </div>
            </div>

            <!-- Order Selection (no order yet) -->
            <div v-if="!order" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Purchase Order *</label>
                <div class="flex gap-3">
                    <select v-model="selectedOrderId"
                        class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Choose an approved order...</option>
                        <option v-for="po in pendingOrders" :key="po.id" :value="po.id">
                            {{ po.order_number }} — {{ po.supplier.name }}
                        </option>
                    </select>
                    <Button type="button" @click="selectOrder" :disabled="!selectedOrderId" class="disabled:opacity-50">
                        Load Order
                    </Button>
                </div>
                <p v-if="pendingOrders.length === 0" class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    No approved purchase orders available for receiving.
                </p>
            </div>

            <!-- Receive Form (order loaded) -->
            <form v-if="order" @submit.prevent="submit" class="space-y-6">
                <!-- Order Info -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                        <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                            <Package class="w-4 h-4" /> PO Number
                        </div>
                        <p class="font-mono font-medium text-gray-900 dark:text-white">{{ order.order_number }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                        <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                            <Building2 class="w-4 h-4" /> Supplier
                        </div>
                        <p class="font-medium text-gray-900 dark:text-white">{{ order.supplier.name }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                        <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                            <Warehouse class="w-4 h-4" /> Warehouse
                        </div>
                        <p class="font-medium text-gray-900 dark:text-white">{{ order.warehouse.name }}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                        <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                            <Calendar class="w-4 h-4" /> Receive Date *
                        </div>
                        <input v-model="form.receive_date" type="date" required
                            class="w-full px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm" />
                    </div>
                </div>

                <!-- Items -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Items to Receive</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase w-20">Ordered</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase w-20">Received</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase w-24">Qty to Receive *</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase w-28">Unit Cost</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase w-28">Batch #</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase w-24">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="(item, index) in form.items" :key="index">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900 dark:text-white text-sm">{{ item.product_name }}</div>
                                        <div class="text-xs text-gray-500">{{ item.product_sku }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-600 dark:text-gray-300">{{ item.ordered_qty }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-gray-600 dark:text-gray-300">{{ item.received_qty }}</td>
                                    <td class="px-4 py-3">
                                        <input v-model.number="item.quantity" type="number" min="0.0001" :max="item.remaining_qty" step="any" required
                                            class="w-full px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm text-center" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <input v-model.number="item.unit_cost" type="number" min="0" step="0.01"
                                            class="w-full px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm text-center" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <input v-model="item.batch_number" type="text" placeholder="Optional"
                                            class="w-full px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm" />
                                    </td>
                                    <td class="px-4 py-3 text-right font-medium text-gray-900 dark:text-white text-sm">
                                        {{ formatCurrency(item.quantity * item.unit_cost) }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <td colspan="6" class="px-4 py-3 text-right font-semibold text-gray-900 dark:text-white">Total Value</td>
                                    <td class="px-4 py-3 text-right font-bold text-blue-600">{{ formatCurrency(totalValue) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea v-model="form.notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <Button :href="showOrder.url({ order: order.id })" variant="ghost" as="Link" class="text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing" class="bg-green-600 hover:bg-green-700 text-white shadow-xl shadow-green-600/20">
                        <Save class="w-5 h-5 mr-2" />
                        Confirm Receipt
                    </Button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
