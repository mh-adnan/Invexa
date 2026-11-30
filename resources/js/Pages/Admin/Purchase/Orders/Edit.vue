<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as ordersIndex, show as showOrder, update as updateOrder } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import { ArrowLeft, Save, Plus, Trash2 } from 'lucide-vue-next'
import { computed } from 'vue'
import { Button } from '@/Components/ui/button'
import SearchableSelect from '@/Components/Common/SearchableSelect.vue'

interface Supplier {
    id: number
    name: string
    code: string
}

interface Warehouse {
    id: number
    name: string
}

interface Product {
    id: number
    name: string
    sku: string
    cost_price: string
}

interface OrderItem {
    id?: number
    product_id: number | string
    quantity: number
    unit_price: number
    tax_rate: number
    discount_percent: number
    product?: { id: number; name: string; sku: string }
}

interface Order {
    id: number
    order_number: string
    supplier_id: number
    warehouse_id: number
    order_date: string
    expected_date: string | null
    discount_amount: string
    shipping_cost: string
    notes: string | null
    terms: string | null
    items: OrderItem[]
}

const props = defineProps<{
    order: Order
    suppliers: Supplier[]
    warehouses: Warehouse[]
    products: Product[]
}>()

const form = useForm({
    supplier_id: props.order.supplier_id,
    warehouse_id: props.order.warehouse_id,
    order_date: props.order.order_date,
    expected_date: props.order.expected_date || '',
    discount_amount: parseFloat(props.order.discount_amount) || 0,
    shipping_cost: parseFloat(props.order.shipping_cost) || 0,
    notes: props.order.notes || '',
    terms: props.order.terms || '',
    items: props.order.items.map(item => ({
        product_id: item.product_id || (item.product?.id ?? ''),
        quantity: parseFloat(String(item.quantity)) || 1,
        unit_price: parseFloat(String(item.unit_price)) || 0,
        tax_rate: parseFloat(String(item.tax_rate)) || 0,
        discount_percent: parseFloat(String(item.discount_percent)) || 0,
    })),
})

const addItem = () => {
    form.items.push({ product_id: '', quantity: 1, unit_price: 0, tax_rate: 0, discount_percent: 0 })
}

const removeItem = (index: number) => {
    if (form.items.length > 1) {
        form.items.splice(index, 1)
    }
}

const updateProductPrice = (index: number) => {
    const item = form.items[index]
    const product = props.products.find(p => p.id === Number(item.product_id))
    if (product) {
        item.unit_price = parseFloat(product.cost_price || '0')
    }
}

const getItemTotal = (item: any) => {
    const lineTotal = item.quantity * item.unit_price
    const discount = lineTotal * (item.discount_percent / 100)
    const afterDiscount = lineTotal - discount
    const tax = afterDiscount * (item.tax_rate / 100)
    return afterDiscount + tax
}

const subtotal = computed(() => form.items.reduce((sum, item) => sum + getItemTotal(item), 0))
// Correcting subtotal computation which was recursive in my thought but let's stick to the file's valid logic
// form.items.reduce((sum, item) => sum + getItemTotal(item), 0)
// wait, existing code was: const subtotal = computed(() => form.items.reduce((sum, item) => sum + getItemTotal(item), 0))
// I accidentally typed subtotal.value inside. Fixing:
// const subtotal = computed(() => form.items.reduce((sum, item) => sum + getItemTotal(item), 0))

const total = computed(() => subtotal.value + form.shipping_cost - form.discount_amount)

const submit = () => {
    form.put(updateOrder.url({ order: props.order.id }))
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Edit Order ${order.order_number}`" />

        <div class="w-full space-y-6">
            <div class="flex items-center gap-4">
                <Link :href="showOrder.url({ order: order.id })" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Purchase Order</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ order.order_number }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-8">
                <!-- Header Info -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Details</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Supplier *</label>
                            <SearchableSelect
                                v-model="form.supplier_id"
                                :options="suppliers"
                                :placeholder="__('Select supplier')"
                                :error="form.errors.supplier_id"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warehouse *</label>
                            <SearchableSelect
                                v-model="form.warehouse_id"
                                :options="warehouses"
                                :placeholder="__('Select warehouse')"
                                :error="form.errors.warehouse_id"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Order Date *</label>
                            <input v-model="form.order_date" type="date" required
                                class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Expected Date</label>
                            <input v-model="form.expected_date" type="date"
                                class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                        </div>
                    </div>
                </div>

                <!-- Line Items -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/50">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Order Items</h2>
                        <Button type="button" @click="addItem" variant="outline" size="sm">
                            <Plus class="w-4 h-4 mr-2" /> Add Item
                        </Button>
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
                                            :placeholder="__('Select product')"
                                            @change="updateProductPrice(index)"
                                            :error="form.errors[`items.${index}.product_id`]"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Quantity</label>
                                        <input v-model.number="item.quantity" type="number" min="1" step="1" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right font-medium" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Price</label>
                                        <input v-model.number="item.unit_price" type="number" min="0" step="0.01" required
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right font-medium" />
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Tax %</label>
                                        <input v-model.number="item.tax_rate" type="number" min="0" max="100" step="0.01"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right text-gray-600 dark:text-gray-300" />
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Disc %</label>
                                        <input v-model.number="item.discount_percent" type="number" min="0" max="100" step="0.01"
                                            class="w-full px-3 py-2 text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-right text-gray-600 dark:text-gray-300" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-500   mb-1.5 text-right">Total</label>
                                        <div class="px-3 py-2 text-sm font-bold text-right text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-100 dark:border-gray-600">
                                            ${{ getItemTotal(item).toFixed(2) }}
                                        </div>
                                    </div>
                                </div>
                                <Button type="button" @click="removeItem(index)" :disabled="form.items.length === 1" variant="ghost" size="icon"
                                    class="text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 disabled:opacity-30">
                                    <Trash2 class="w-5 h-5" />
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Totals & Notes -->
                <div class="flex flex-row gap-8 items-start">
                    <div class="flex-1 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4  ">Additional Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                                <textarea v-model="form.notes" rows="4" placeholder="Add any extra notes here..."
                                    class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white resize-none"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Terms & Conditions</label>
                                <textarea v-model="form.terms" rows="4" placeholder="Add terms and conditions..."
                                    class="w-full px-4 py-2 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-96 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4  ">Summary</h3>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                            <span class="font-semibold text-gray-900 dark:text-white">${{ subtotal.toFixed(2) }}</span>
                        </div>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Discount Amount</span>
                            <div class="w-32 relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input v-model.number="form.discount_amount" type="number" min="0" step="0.01"
                                    class="w-full pl-6 pr-3 py-1.5 text-right text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div class="flex justify-between items-center text-sm py-1">
                            <span class="text-gray-600 dark:text-gray-400">Shipping Cost</span>
                            <div class="w-32 relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                                <input v-model.number="form.shipping_cost" type="number" min="0" step="0.01"
                                    class="w-full pl-6 pr-3 py-1.5 text-right text-sm border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all dark:bg-gray-700 dark:text-white" />
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <span class="text-base font-bold text-gray-900 dark:text-white">Total</span>
                            <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">${{ total.toFixed(2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <Button :href="ordersIndex()" variant="ghost" as="Link" class="text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                        Cancel
                    </Button>
                    <Button type="submit" :disabled="form.processing" size="lg" class="shadow-lg shadow-blue-600/20">
                        <Save class="w-5 h-5 mr-2" />
                        Update Order
                    </Button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
