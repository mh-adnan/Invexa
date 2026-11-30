<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { ArrowLeft, Save, Trash2, Plus, ArrowRight } from 'lucide-vue-next'
import { ref, computed } from 'vue'
import { index, store } from '@/actions/App/Http/Controllers/Admin/Inventory/StockTransferController'

const props = defineProps<{
  sourceWarehouses: any[]
  destinationWarehouses: any[]
  products: any[]
  transferNumber: string
}>()

const form = useForm({
  transfer_number: props.transferNumber,
  source_warehouse_id: '',
  destination_warehouse_id: '',
  transfer_date: new Date().toISOString().split('T')[0],
  expected_arrival_date: '',
  notes: '',
  items: [
    { product_id: '', quantity: 1 }
  ]
})

const addItem = () => {
  form.items.push({ product_id: '', quantity: 1 })
}

const removeItem = (index: number) => {
  form.items.splice(index, 1)
}

const submit = () => {
  form.post(store())
}

// Ensure at least one item
if (form.items.length === 0) addItem()
</script>

<template>
    <AdminLayout>
        <Head title="Create Stock Transfer" />

        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex items-center gap-4">
                <Link :href="index()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">New Stock Transfer</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Move stock between warehouses</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Header Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Transfer Number</label>
                        <input :value="transferNumber" readonly disabled
                            class="w-full px-4 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Transfer Date *</label>
                        <input v-model="form.transfer_date" type="date" required
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                         <p v-if="form.errors.transfer_date" class="mt-1 text-sm text-red-600">{{ form.errors.transfer_date }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Source Warehouse *</label>
                        <SearchableSelect
                            v-model="form.source_warehouse_id"
                            :options="sourceWarehouses.filter(w => String(w.id) !== form.destination_warehouse_id)"
                            placeholder="Select Source"
                            :error="form.errors.source_warehouse_id"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Destination Warehouse *</label>
                        <SearchableSelect
                            v-model="form.destination_warehouse_id"
                            :options="destinationWarehouses.filter(w => String(w.id) !== form.source_warehouse_id)"
                            placeholder="Select Destination"
                            :error="form.errors.destination_warehouse_id"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Expected Arrival (Optional)</label>
                        <input v-model="form.expected_arrival_date" type="date"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                    </div>
                </div>

                <!-- Items -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Items to Transfer</h2>
                        <button type="button" @click="addItem" class="text-sm text-blue-600 hover:text-blue-700 font-medium flex items-center gap-1">
                            <Plus class="w-4 h-4" /> Add Item
                        </button>
                    </div>

                    <div class="space-y-4">
                         <div v-if="form.errors.items" class="text-sm text-red-600 mb-4">
                            {{ form.errors.items }}
                         </div>

                        <div v-for="(item, index) in form.items" :key="index" class="flex gap-4 items-start p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg group">
                            <div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-4">
                                <div class="md:col-span-8">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Product</label>
                                    <SearchableSelect
                                        v-model="item.product_id"
                                        :options="products.map(p => ({ id: String(p.id), name: `${p.name} (${p.sku})` }))"
                                        placeholder="Select Product"
                                        :error="form.errors[`items.${index}.product_id`]"
                                    />
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Quantity</label>
                                    <input v-model="item.quantity" type="number" step="0.01" min="0" required
                                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-right" />
                                    <p v-if="form.errors[`items.${index}.quantity`]" class="mt-1 text-xs text-red-600">{{ form.errors[`items.${index}.quantity`] }}</p>
                                </div>
                            </div>
                            <button type="button" @click="removeItem(index)" v-if="form.items.length > 1" class="mt-6 text-gray-400 hover:text-red-500 transition">
                                <Trash2 class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea v-model="form.notes" rows="3" placeholder="Additional notes..."
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <Link :href="index()" class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50 shadow-md hover:shadow-lg">
                        <Save class="w-5 h-5" />
                        Create Transfer
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
