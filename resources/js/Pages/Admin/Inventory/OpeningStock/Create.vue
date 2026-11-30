<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as openingStockIndex, store as storeOpeningStock } from '@/actions/App/Http/Controllers/Admin/Inventory/OpeningStockController'
import { ArrowLeft, Save } from 'lucide-vue-next'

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
    products: Product[]
    warehouses: Warehouse[]
}>()

const form = useForm({
    product_id: '',
    warehouse_id: '',
    quantity: '',
    cost_price: '',
    date: new Date().toISOString().split('T')[0],
    notes: '',
})

const submit = () => {
    form.post(storeOpeningStock())
}
</script>

<template>
    <AdminLayout>
        <Head title="Add Opening Stock" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="openingStockIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add Opening Stock</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Record initial inventory for a product</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-6">
                <!-- Product -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Product *</label>
                    <SearchableSelect
                        v-model="form.product_id"
                        :options="products.map(p => ({ id: p.id, name: `${p.name} (${p.sku})` }))"
                        :placeholder="__('Select a product')"
                        :error="form.errors.product_id"
                    />
                </div>

                <!-- Warehouse -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warehouse *</label>
                    <SearchableSelect
                        v-model="form.warehouse_id"
                        :options="warehouses"
                        :placeholder="__('Select a warehouse')"
                        :error="form.errors.warehouse_id"
                    />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantity *</label>
                        <input v-model="form.quantity" type="number" step="0.0001" min="0.0001" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            placeholder="0.00" />
                        <p v-if="form.errors.quantity" class="mt-1 text-sm text-red-600">{{ form.errors.quantity }}</p>
                    </div>

                    <!-- Cost Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cost Price (per unit)</label>
                        <input v-model="form.cost_price" type="number" step="0.01" min="0"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            placeholder="0.00" />
                        <p v-if="form.errors.cost_price" class="mt-1 text-sm text-red-600">{{ form.errors.cost_price }}</p>
                    </div>
                </div>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date *</label>
                    <input v-model="form.date" type="date" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                    <p v-if="form.errors.date" class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea v-model="form.notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                        placeholder="Optional notes about this opening stock..."></textarea>
                    <p v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</p>
                </div>

                <!-- Total Value Preview -->
                <div v-if="form.quantity && form.cost_price" class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Value:</span>
                        <span class="text-lg font-bold text-green-600 dark:text-green-400">
                            {{ (parseFloat(form.quantity) * parseFloat(form.cost_price)).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <Link :href="openingStockIndex()"
                        class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50">
                        <Save class="w-5 h-5" />
                        Add Opening Stock
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
