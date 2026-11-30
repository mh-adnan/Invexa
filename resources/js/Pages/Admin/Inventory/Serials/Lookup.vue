<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as serialsIndex, lookup, show as showSerial } from '@/actions/App/Http/Controllers/Admin/Inventory/SerialController'
import { Search, Hash, Package, Warehouse, ArrowLeft, CheckCircle, AlertTriangle } from 'lucide-vue-next'
import { ref } from 'vue'

interface Serial {
    id: number
    serial_number: string
    status: string
    product: { id: number; name: string; sku: string }
    batch: { id: number; batch_number: string } | null
    warehouse: { id: number; name: string }
}

const props = defineProps<{
    serial: Serial | null
    searchTerm: string | null
}>()

const serialNumber = ref(props.searchTerm || '')

const search = () => {
    router.get(lookup(), { serial_number: serialNumber.value })
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        in_stock: 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
        reserved: 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300',
        sold: 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300',
        returned: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300',
        damaged: 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
        lost: 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}
</script>

<template>
    <AdminLayout>
        <Head title="Serial Lookup" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="serialsIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Serial Lookup</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Search for a serial number to view its details</p>
                </div>
            </div>

            <!-- Search Form -->
            <form @submit.prevent="search" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex gap-4">
                    <div class="flex-1 relative">
                        <Hash class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                        <input v-model="serialNumber" type="text" required
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-lg font-mono"
                            placeholder="Enter serial number..." />
                    </div>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition flex items-center gap-2">
                        <Search class="w-5 h-5" />
                        Search
                    </button>
                </div>
            </form>

            <!-- Results -->
            <div v-if="searchTerm">
                <!-- Found -->
                <div v-if="serial" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-green-50 dark:bg-green-900/20 border-b border-green-200 dark:border-green-800">
                        <div class="flex items-center gap-2 text-green-700 dark:text-green-300">
                            <CheckCircle class="w-5 h-5" />
                            <span class="font-medium">Serial Found</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center">
                                <Hash class="w-8 h-8 text-blue-600 dark:text-blue-400" />
                            </div>
                            <div>
                                <h2 class="text-xl font-bold font-mono text-gray-900 dark:text-white">{{ serial.serial_number }}</h2>
                                <span :class="getStatusColor(serial.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ serial.status.replace('_', ' ') }}
                                </span>
                            </div>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <Package class="w-4 h-4" /> Product
                                </dt>
                                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ serial.product.name }}</dd>
                                <dd class="text-xs text-gray-500">{{ serial.product.sku }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                                    <Warehouse class="w-4 h-4" /> Warehouse
                                </dt>
                                <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ serial.warehouse.name }}</dd>
                            </div>
                        </dl>

                        <Link :href="showSerial({ serial: serial.id })"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                            View Full Details
                        </Link>
                    </div>
                </div>

                <!-- Not Found -->
                <div v-else class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-yellow-50 dark:bg-yellow-900/20 border-b border-yellow-200 dark:border-yellow-800">
                        <div class="flex items-center gap-2 text-yellow-700 dark:text-yellow-300">
                            <AlertTriangle class="w-5 h-5" />
                            <span class="font-medium">Not Found</span>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-gray-600 dark:text-gray-400">
                            No serial number matching "<span class="font-mono font-medium">{{ searchTerm }}</span>" was found.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
