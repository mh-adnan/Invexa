<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as serialsIndex, markDamaged, markLost, transfer } from '@/actions/App/Http/Controllers/Admin/Inventory/SerialController'
import { ArrowLeft, Hash, Package, Warehouse, Calendar, ArrowRight, AlertTriangle, ArrowRightLeft } from 'lucide-vue-next'
import { ref } from 'vue'

interface Movement {
    id: number
    from_status: string | null
    to_status: string
    movement_type: string
    notes: string | null
    created_at: string
    from_warehouse: { id: number; name: string } | null
    to_warehouse: { id: number; name: string } | null
    created_by: { id: number; name: string } | null
}

interface Serial {
    id: number
    serial_number: string
    status: string
    notes: string | null
    created_at: string
    product: { id: number; name: string; sku: string }
    batch: { id: number; batch_number: string } | null
    warehouse: { id: number; name: string }
}

const props = defineProps<{
    serial: Serial
    movements: Movement[]
}>()

const showTransferModal = ref(false)
const transferWarehouseId = ref('')
const transferNotes = ref('')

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

const formatDate = (date: string) => new Date(date).toLocaleString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
})

const handleMarkDamaged = () => {
    if (confirm('Mark this serial as damaged?')) {
        router.post(markDamaged({ serial: props.serial.id }), { notes: 'Marked as damaged from UI' })
    }
}

const handleMarkLost = () => {
    if (confirm('Mark this serial as lost?')) {
        router.post(markLost({ serial: props.serial.id }), { notes: 'Marked as lost from UI' })
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Serial ${serial.serial_number}`" />

        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <Link :href="serialsIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center">
                            <Hash class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 dark:text-white font-mono">{{ serial.serial_number }}</h1>
                            <span :class="getStatusColor(serial.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                {{ serial.status.replace('_', ' ') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div v-if="serial.status === 'in_stock'" class="flex gap-2">
                    <button @click="handleMarkDamaged"
                        class="px-3 py-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition">
                        <AlertTriangle class="w-5 h-5" />
                    </button>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Package class="w-4 h-4" />
                        Product
                    </div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ serial.product.name }}</p>
                    <p class="text-xs text-gray-500">{{ serial.product.sku }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Warehouse class="w-4 h-4" />
                        Warehouse
                    </div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ serial.warehouse.name }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400 text-sm mb-1">
                        <Hash class="w-4 h-4" />
                        Batch
                    </div>
                    <p v-if="serial.batch" class="font-medium font-mono text-gray-900 dark:text-white">{{ serial.batch.batch_number }}</p>
                    <p v-else class="text-gray-400">No batch assigned</p>
                </div>
            </div>

            <!-- Movement History -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Movement History</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    <div v-for="movement in movements" :key="movement.id" class="px-6 py-4">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                    <ArrowRightLeft class="w-5 h-5 text-gray-500" />
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <span v-if="movement.from_status" :class="getStatusColor(movement.from_status)" class="px-2 py-0.5 rounded-full text-xs">
                                            {{ movement.from_status.replace('_', ' ') }}
                                        </span>
                                        <span v-else class="text-gray-400 text-xs">New</span>
                                        <ArrowRight class="w-4 h-4 text-gray-400" />
                                        <span :class="getStatusColor(movement.to_status)" class="px-2 py-0.5 rounded-full text-xs">
                                            {{ movement.to_status.replace('_', ' ') }}
                                        </span>
                                    </div>
                                    <p v-if="movement.notes" class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ movement.notes }}</p>
                                    <div v-if="movement.from_warehouse || movement.to_warehouse" class="text-xs text-gray-500 mt-1">
                                        <span v-if="movement.from_warehouse">From: {{ movement.from_warehouse.name }}</span>
                                        <span v-if="movement.from_warehouse && movement.to_warehouse"> → </span>
                                        <span v-if="movement.to_warehouse">To: {{ movement.to_warehouse.name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right text-xs text-gray-500 dark:text-gray-400">
                                <div>{{ formatDate(movement.created_at) }}</div>
                                <div v-if="movement.created_by">by {{ movement.created_by.name }}</div>
                            </div>
                        </div>
                    </div>
                    <div v-if="movements.length === 0" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No movement history
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
