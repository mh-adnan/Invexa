<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as serialsIndex, store as storeSerial } from '@/actions/App/Http/Controllers/Admin/Inventory/SerialController'
import { ArrowLeft, Save, Plus, X, Hash, Wand2 } from 'lucide-vue-next'
import { ref, computed } from 'vue'

interface Product {
    id: number
    name: string
    sku: string
}

interface Warehouse {
    id: number
    name: string
}

interface Batch {
    id: number
    batch_number: string
    product_id: number
}

const props = defineProps<{
    products: Product[]
    warehouses: Warehouse[]
    batches: Batch[]
}>()

const form = useForm({
    product_id: '',
    warehouse_id: '',
    batch_id: '',
    serial_numbers: [] as string[],
})

const newSerial = ref('')

const filteredBatches = computed(() => {
    if (!form.product_id) return []
    return props.batches.filter(b => b.product_id === Number(form.product_id))
})

const addSerial = () => {
    if (newSerial.value && !form.serial_numbers.includes(newSerial.value)) {
        form.serial_numbers.push(newSerial.value)
        newSerial.value = ''
    }
}

const generateSerial = () => {
    const date = new Date();
    const dateStr = date.getFullYear().toString().substr(-2) +
                   (date.getMonth() + 1).toString().padStart(2, '0') +
                   date.getDate().toString().padStart(2, '0');
    newSerial.value = 'SN-' + dateStr + '-' + Math.floor(1000 + Math.random() * 9000);
}

const removeSerial = (index: number) => {
    form.serial_numbers.splice(index, 1)
}

const submit = () => {
    form.post(storeSerial())
}
</script>

<template>
    <AdminLayout>
        <Head title="Add Serial Numbers" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="serialsIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add Serial Numbers</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Register new serial numbers for a product</p>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 space-y-6">
                <!-- Product -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Product *</label>
                    <select v-model="form.product_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Select a product</option>
                        <option v-for="product in products" :key="product.id" :value="product.id">
                            {{ product.name }} ({{ product.sku }})
                        </option>
                    </select>
                    <p v-if="form.errors.product_id" class="mt-1 text-sm text-red-600">{{ form.errors.product_id }}</p>
                </div>

                <!-- Warehouse -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warehouse *</label>
                    <select v-model="form.warehouse_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Select a warehouse</option>
                        <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
                            {{ warehouse.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.warehouse_id" class="mt-1 text-sm text-red-600">{{ form.errors.warehouse_id }}</p>
                </div>

                <!-- Batch (Optional) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Batch (Optional)</label>
                    <select v-model="form.batch_id" :disabled="!form.product_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white disabled:opacity-50">
                        <option value="">No batch</option>
                        <option v-for="batch in filteredBatches" :key="batch.id" :value="batch.id">
                            {{ batch.batch_number }}
                        </option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Select a product first to see available batches</p>
                </div>

                <!-- Serial Numbers -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Serial Numbers *</label>
                    <div class="flex gap-2">
                        <input v-model="newSerial" type="text" @keydown.enter.prevent="addSerial"
                            class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            placeholder="Enter serial number and press Enter" />

                        <button type="button" @click="generateSerial" :title="__('Generate Random Serial')"
                            class="px-3 py-2 bg-purple-50 hover:bg-purple-100 dark:bg-purple-900/20 dark:hover:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg transition border border-purple-100 dark:border-purple-800">
                            <Wand2 class="w-5 h-5" />
                        </button>

                        <button type="button" @click="addSerial"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition">
                            <Plus class="w-5 h-5" />
                        </button>
                    </div>
                    <p v-if="form.errors.serial_numbers" class="mt-1 text-sm text-red-600">{{ form.errors.serial_numbers }}</p>

                    <!-- Serial List -->
                    <div v-if="form.serial_numbers.length > 0" class="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Added Serials ({{ form.serial_numbers.length }})</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <div v-for="(serial, index) in form.serial_numbers" :key="index"
                                class="flex items-center gap-1 px-3 py-1 bg-white dark:bg-gray-600 rounded-full border border-gray-200 dark:border-gray-500">
                                <Hash class="w-3 h-3 text-gray-400" />
                                <span class="text-sm font-mono text-gray-900 dark:text-white">{{ serial }}</span>
                                <button type="button" @click="removeSerial(index)"
                                    class="ml-1 text-gray-400 hover:text-red-500">
                                    <X class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <Link :href="serialsIndex()"
                        class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing || form.serial_numbers.length === 0"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50">
                        <Save class="w-5 h-5" />
                        Add {{ form.serial_numbers.length }} Serial(s)
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
