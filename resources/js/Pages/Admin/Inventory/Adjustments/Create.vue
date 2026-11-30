<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as adjustmentsIndex, store as storeAdjustment } from '@/actions/App/Http/Controllers/Admin/Inventory/StockAdjustmentController'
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
    reasons: Record<string, string>
}>()

const form = useForm({
    product_id: '',
    warehouse_id: '',
    quantity: '',
    adjustment_type: 'add',
    reason: 'correction',
    notes: '',
})

const submit = () => {
    form.post(storeAdjustment())
}
</script>

<template>
    <AdminLayout>
        <Head title="Create Stock Adjustment" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="adjustmentsIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create Stock Adjustment</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Record a manual stock correction</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-6">
                <!-- Product -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Product *</label>
                    <SearchableSelect
                        v-model="form.product_id"
                        :options="products"
                        placeholder="Select a product"
                        required
                        :error="form.errors.product_id"
                    />
                </div>

                <!-- Warehouse -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warehouse *</label>
                    <SearchableSelect
                        v-model="form.warehouse_id"
                        :options="warehouses"
                        placeholder="Select a warehouse"
                        required
                        :error="form.errors.warehouse_id"
                    />
                </div>

                <!-- Adjustment Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Adjustment Type *</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 px-4 py-3 border rounded-lg cursor-pointer"
                            :class="form.adjustment_type === 'add' ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-gray-600'">
                            <input v-model="form.adjustment_type" type="radio" value="add" class="text-green-600" />
                            <span class="font-medium text-green-700 dark:text-green-400">Add Stock</span>
                        </label>
                        <label class="flex items-center gap-2 px-4 py-3 border rounded-lg cursor-pointer"
                            :class="form.adjustment_type === 'reduce' ? 'border-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-gray-600'">
                            <input v-model="form.adjustment_type" type="radio" value="reduce" class="text-red-600" />
                            <span class="font-medium text-red-700 dark:text-red-400">Reduce Stock</span>
                        </label>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantity *</label>
                    <input v-model="form.quantity" type="number" step="0.0001" min="0.0001" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                        placeholder="Enter quantity" />
                    <p v-if="form.errors.quantity" class="mt-1 text-sm text-red-600">{{ form.errors.quantity }}</p>
                </div>

                <!-- Reason -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reason *</label>
                    <SearchableSelect
                        v-model="form.reason"
                        :options="Object.entries(reasons).map(([value, label]) => ({ id: value, name: label }))"
                        placeholder="Select a reason"
                        required
                        :error="form.errors.reason"
                    />
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea v-model="form.notes" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                        placeholder="Optional notes about this adjustment..."></textarea>
                    <p v-if="form.errors.notes" class="mt-1 text-sm text-red-600">{{ form.errors.notes }}</p>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <Link :href="adjustmentsIndex()"
                        class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50">
                        <Save class="w-5 h-5" />
                        Create Adjustment
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
