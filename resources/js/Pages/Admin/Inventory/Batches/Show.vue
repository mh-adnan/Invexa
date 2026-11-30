<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as batchesIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/BatchController'
import { ArrowLeft, Package, Warehouse, Calendar, AlertTriangle, Clock, DollarSign, Hash } from 'lucide-vue-next'

interface SerialNumber {
    id: number
    serial_number: string
    status: string
}

interface Batch {
    id: number
    batch_number: string
    quantity: string
    available_quantity: string
    manufacturing_date: string | null
    expiry_date: string | null
    cost_price: string | null
    status: string
    notes: string | null
    days_until_expiry: number | null
    is_expired: boolean
    is_expiring_soon: boolean
    created_at: string
    product: { id: number; name: string; sku: string }
    warehouse: { id: number; name: string }
    serial_numbers: SerialNumber[]
}

const props = defineProps<{
    batch: Batch
}>()

const formatDate = (date: string | null) => date ? new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : '-'
const formatCurrency = (amount: string | null) => amount ? parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '-'

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        active: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        expired: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        depleted: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        quarantined: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        in_stock: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        sold: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        damaged: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Batch ${batch.batch_number}`" />

        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="batchesIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center">
                        <Hash class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ batch.batch_number }}</h1>
                        <span :class="getStatusColor(batch.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                            {{ batch.status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Expiry Warning -->
            <div v-if="batch.is_expired || batch.is_expiring_soon"
                :class="batch.is_expired ? 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800' : 'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800'"
                class="border rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <AlertTriangle :class="batch.is_expired ? 'text-red-600 dark:text-red-400' : 'text-yellow-600 dark:text-yellow-400'" class="w-5 h-5" />
                    <p :class="batch.is_expired ? 'text-red-700 dark:text-red-300' : 'text-yellow-700 dark:text-yellow-300'">
                        {{ batch.is_expired ? 'This batch has expired!' : `This batch expires in ${batch.days_until_expiry} days` }}
                    </p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Package class="w-4 h-4" />
                        Product
                    </div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ batch.product.name }}</p>
                    <p class="text-xs text-gray-500">{{ batch.product.sku }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Warehouse class="w-4 h-4" />
                        Warehouse
                    </div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ batch.warehouse.name }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Hash class="w-4 h-4" />
                        Quantity
                    </div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ parseFloat(batch.available_quantity).toLocaleString() }}</p>
                    <p class="text-xs text-gray-500">of {{ parseFloat(batch.quantity).toLocaleString() }} total</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <DollarSign class="w-4 h-4" />
                        Cost Price
                    </div>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ formatCurrency(batch.cost_price) }}</p>
                </div>
            </div>

            <!-- Details -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm divide-y divide-gray-200 dark:divide-gray-700">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Batch Details</h2>
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <Calendar class="w-4 h-4" /> Manufacturing Date
                            </dt>
                            <dd class="mt-1 text-gray-900 dark:text-white">{{ formatDate(batch.manufacturing_date) }}</dd>
                        </div>
                        <div>
                            <dt class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <AlertTriangle class="w-4 h-4" /> Expiry Date
                            </dt>
                            <dd class="mt-1" :class="batch.is_expired ? 'text-red-600 dark:text-red-400' : batch.is_expiring_soon ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-900 dark:text-white'">
                                {{ formatDate(batch.expiry_date) }}
                            </dd>
                        </div>
                        <div>
                            <dt class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <Clock class="w-4 h-4" /> Created At
                            </dt>
                            <dd class="mt-1 text-gray-900 dark:text-white">{{ formatDate(batch.created_at) }}</dd>
                        </div>
                    </dl>
                </div>

                <div v-if="batch.notes" class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</h3>
                    <p class="text-gray-900 dark:text-white">{{ batch.notes }}</p>
                </div>

                <!-- Serial Numbers -->
                <div v-if="batch.serial_numbers && batch.serial_numbers.length > 0" class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Serial Numbers ({{ batch.serial_numbers.length }})</h3>
                    <div class="flex flex-wrap gap-2">
                        <span v-for="serial in batch.serial_numbers" :key="serial.id"
                            :class="getStatusColor(serial.status)"
                            class="px-3 py-1 text-sm font-mono rounded-full">
                            {{ serial.serial_number }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
