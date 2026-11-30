<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as ordersIndex, store as storeOrder } from '@/actions/App/Http/Controllers/Admin/Sales/SalesOrderController'
import { ArrowLeft, Save, Trash2, Plus } from 'lucide-vue-next'
import { ref, computed, watch } from 'vue'

const props = defineProps<{
    customers: any[]
    warehouses: any[]
    products: any[]
    orderNumber: string
}>()

const form = useForm({
    customer_id: '',
    warehouse_id: '',
    order_date: new Date().toISOString().split('T')[0],
    delivery_date: '',
    shipping_cost: 0,
    discount_amount: 0, // Order level discount
    notes: '',
    items: [] as any[],
})

const addItem = () => {
    form.items.push({
        product_id: '',
        quantity: 1,
        unit_price: 0,
        tax_rate: 0,
        discount_percent: 0,
        total: 0
    })
}

const removeItem = (index: number) => {
    form.items.splice(index, 1)
}

const updateItem = (index: number) => {
    const item = form.items[index]
    const product = props.products.find(p => p.id === item.product_id)

    if (product) {
        if (!item.unit_price) item.unit_price = parseFloat(product.selling_price)
        // Set default tax rate if product has tax_id (simplified, would need tax rate lookup)
    }

    const qty = parseFloat(item.quantity) || 0
    const price = parseFloat(item.unit_price) || 0
    const discount = parseFloat(item.discount_percent) || 0
    const taxRate = parseFloat(item.tax_rate) || 0

    const sub = qty * price
    const discAmount = sub * (discount / 100)
    const afterDisc = sub - discAmount
    const taxAmount = afterDisc * (taxRate / 100)

    item.total = afterDisc + taxAmount
}

// Watch items for product selection changes
watch(() => form.items, (items) => {
    items.forEach((item, index) => {
        // Logic to update defaults if product changed is handled in updateItem mostly
    })
}, { deep: true })

const subtotal = computed(() => {
    return form.items.reduce((sum, item) => sum + (parseFloat(item.total) || 0), 0)
})

const total = computed(() => {
    return subtotal.value + (parseFloat(form.shipping_cost as any) || 0) - (parseFloat(form.discount_amount as any) || 0)
})

const formatCurrency = (amount: number) => amount.toLocaleString('en-US', { style: 'currency', currency: 'USD' })

const submit = () => {
    form.post(storeOrder())
}

// Initialize with one item
if (form.items.length === 0) addItem()
</script>

<template>
    <AdminLayout>
        <Head title="Create Sales Order" />

        <div class="w-full space-y-6">
            <div class="flex items-center gap-4">
                <Link :href="ordersIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">New Sales Order</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Create a new order for a customer</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-8">
                <!-- Header Info -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Details</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Order Number</label>
                            <input :value="orderNumber" readonly disabled
                                class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-gray-500 font-mono text-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Customer *</label>
                            <SearchableSelect
                                v-model="form.customer_id"
                                :options="customers"
                                placeholder="Select Customer"
                                required
                                :error="form.errors.customer_id"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warehouse *</label>
                            <SearchableSelect
                                v-model="form.warehouse_id"
                                :options="warehouses"
                                placeholder="Select Warehouse"
                                required
                                :error="form.errors.warehouse_id"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Order Date *</label>
                            <input v-model="form.order_date" type="date" required
                                class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Delivery Date</label>
                            <input v-model="form.delivery_date" type="date"
                                class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                        </div>
                    </div>
                </div>

                <!-- Items -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/50">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Items</h2>
                        <button type="button" @click="addItem"
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50 rounded-lg transition-colors border border-blue-200 dark:border-blue-800">
                            <Plus class="w-4 h-4" /> Add Item
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div v-for="(item, index) in form.items" :key="index"
                            class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 transition-colors bg-white dark:bg-gray-800 shadow-sm">
                            <div class="flex flex-col md:flex-row gap-4 items-center">
                                <div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4 w-full">
                                    <div class="md:col-span-4">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5">Product</label>
                                        <SearchableSelect
                                            v-model="item.product_id"
                                            :options="products.map(p => ({ id: p.id, name: `${p.name} (${p.sku})` }))"
                                            placeholder="Select Product"
                                            @update:modelValue="updateItem(index)"
                                            :error="form.errors[`items.${index}.product_id`]"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Quantity</label>
                                        <input v-model="item.quantity" type="number" step="1" min="1" @input="updateItem(index)" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right font-medium" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Unit Price</label>
                                        <input v-model="item.unit_price" type="number" step="0.01" min="0" @input="updateItem(index)" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right font-medium" />
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Tax %</label>
                                        <input v-model="item.tax_rate" type="number" step="0.01" min="0" max="100" @input="updateItem(index)"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right text-gray-600 dark:text-gray-300" />
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Disc %</label>
                                        <input v-model="item.discount_percent" type="number" step="0.01" min="0" max="100" @input="updateItem(index)"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right text-gray-600 dark:text-gray-300" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Total</label>
                                        <div class="px-3 py-2 text-sm font-bold text-right text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-100 dark:border-gray-600">
                                            {{ formatCurrency(item.total) }}
                                        </div>
                                    </div>
                                </div>
                                <button type="button" @click="removeItem(index)" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                                    <Trash2 class="w-5 h-5" />
                                </button>
                            </div>
                        </div>
                     </div>
                     <p v-if="form.errors.items" class="mt-2 text-sm text-red-600 px-6 pb-6">{{ form.errors.items }}</p>
                </div>

                <!-- Totals & Notes -->
                <div class="flex flex-row gap-8 items-start">
                    <div class="flex-1 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4  ">Additional Information</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                                <textarea v-model="form.notes" rows="4" placeholder="Add any extra notes here..."
                                    class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-96 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4  ">Summary</h3>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ formatCurrency(subtotal) }}</span>
                        </div>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Shipping Cost</span>
                            <div class="w-32 relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input v-model="form.shipping_cost" type="number" step="0.01" min="0"
                                    class="w-full pl-6 pr-3 py-1.5 text-right text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Discount Amount</span>
                            <div class="w-32 relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input v-model="form.discount_amount" type="number" step="0.01" min="0"
                                    class="w-full pl-6 pr-3 py-1.5 text-right text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <span class="text-base font-bold text-gray-900 dark:text-white">Total</span>
                            <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ formatCurrency(total) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <Link :href="ordersIndex()" class="px-6 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl shadow-lg shadow-blue-600/20 transition-all hover:scale-[1.02] disabled:opacity-50 disabled:hover:scale-100">
                        <Save class="w-5 h-5" />
                        Create Sales Order
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
