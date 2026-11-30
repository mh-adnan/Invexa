<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import {
    ArrowLeft,
    CheckCircle,
    Truck,
    PackageCheck,
    Ban,
    Pencil,
    Trash2,
    MapPin,
    Calendar,
    User,
    X,
    FileText
} from 'lucide-vue-next'
import DashboardBreadcrumb from '@/Components/Common/DashboardBreadcrumb.vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import {
    index,
    edit,
    destroy,
    approve,
    ship,
    cancel,
    receive as receiveTransferRoute
} from '@/actions/App/Http/Controllers/Admin/Inventory/StockTransferController'

const props = defineProps<{
  transfer: any
  can: {
    approve: boolean
    ship: boolean
    receive: boolean
    update: boolean
    delete: boolean
    cancel: boolean
  }
}>()

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-700 border-gray-200',
        pending: 'bg-yellow-100 text-yellow-700 border-yellow-200',
        in_transit: 'bg-blue-100 text-blue-700 border-blue-200',
        completed: 'bg-green-100 text-green-700 border-green-200',
        cancelled: 'bg-red-100 text-red-700 border-red-200',
    }
    return colors[status] || 'bg-gray-100 text-gray-700 border-gray-200'
}

const actionModal = ref({
    show: false,
    title: '',
    message: '',
    processing: false,
    action: () => {}
})

const confirmAction = (title: string, message: string, action: () => void) => {
    actionModal.value = { show: true, title, message, processing: false, action }
}

const proceedAction = () => {
    actionModal.value.processing = true
    // Wrap action in a try-finally or expect action to handle state if async
    // simpler to just call it and let Inertia handle navigation
    actionModal.value.action()
    // Modal acts as a guard, actual closing happens on success or manually if needed,
    // but usually we want to keep it open if processing or close if fired.
    // For simplicity with Inertia:
    actionModal.value.show = false
}

const approveTransfer = () => {
    confirmAction('Approve Transfer', 'Are you sure you want to approve this transfer? Stock availability will be checked.', () => {
        router.post(approve(props.transfer.id))
    })
}

const shipTransfer = () => {
    confirmAction('Ship Transfer', 'Are you sure you want to ship this transfer? Stock will be deducted from the source warehouse.', () => {
        router.post(ship(props.transfer.id))
    })
}

const cancelTransfer = () => {
    confirmAction('Cancel Transfer', 'Are you sure you want to cancel this transfer?', () => {
        router.post(cancel(props.transfer.id))
    })
}

const deleteTransfer = () => {
    confirmAction('Delete Transfer', 'Are you sure you want to delete this transfer? This cannot be undone.', () => {
        router.delete(destroy(props.transfer.id))
    })
}

// Receiving Logic
const isReceivingOpen = ref(false)
const receiveForm = useForm({
    items: props.transfer.items.map((item: any) => ({
        id: item.id,
        received_quantity: Number(item.quantity) - Number(item.received_quantity)
    }))
})

const submitReceive = () => {
    receiveForm.post(receiveTransferRoute(props.transfer.id), {
        onSuccess: () => {
            isReceivingOpen.value = false
        }
    })
}

const getItemName = (itemId: number) => {
    const item = props.transfer.items.find((i: any) => i.id === itemId)
    return item ? item.product.name : 'Unknown Item'
}
</script>

<template>
  <Head :title="`Transfer ${transfer.transfer_number}`" />

  <AdminLayout>
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <Link :href="index()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ transfer.transfer_number }}</h1>
                        <span :class="getStatusColor(transfer.status)" class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize border">
                            {{ transfer.status.replace('_', ' ') }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Created on {{ new Date(transfer.created_at).toLocaleDateString() }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Draft Actions -->
                <template v-if="transfer.status === 'draft'">
                    <button v-if="can.approve" @click="approveTransfer"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-2 transition shadow-sm">
                        <CheckCircle class="w-4 h-4" /> Approve
                    </button>
                    <Link v-if="can.update" :href="edit(transfer.id)"
                        class="px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 rounded-lg flex items-center gap-2 transition">
                        <Pencil class="w-4 h-4" /> Edit
                    </Link>
                    <button v-if="can.delete" @click="deleteTransfer"
                        class="px-4 py-2 bg-white dark:bg-gray-800 border border-red-200 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg flex items-center gap-2 transition">
                        <Trash2 class="w-4 h-4" /> Delete
                    </button>
                </template>

                <!-- Pending Actions -->
                <template v-if="transfer.status === 'pending'">
                    <button v-if="can.ship" @click="shipTransfer"
                        class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg flex items-center gap-2 transition shadow-sm">
                        <Truck class="w-4 h-4" /> Ship Transfer
                    </button>
                    <button v-if="can.cancel" @click="cancelTransfer"
                        class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg flex items-center gap-2 transition">
                        <Ban class="w-4 h-4" /> Cancel
                    </button>
                </template>

                <!-- In Transit Actions -->
                 <template v-if="transfer.status === 'in_transit'">
                    <button v-if="can.receive" @click="isReceivingOpen = true"
                        class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2 transition shadow-sm">
                        <PackageCheck class="w-4 h-4" /> Receive Items
                    </button>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                 <!-- Items Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 font-semibold text-gray-900 dark:text-white">
                        Transfer Items
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left font-medium text-gray-500">Product</th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-500">Details</th>
                                    <th class="px-6 py-3 text-right font-medium text-gray-500">Transferred</th>
                                    <th class="px-6 py-3 text-right font-medium text-gray-500">Received</th>
                                    <th class="px-6 py-3 text-right font-medium text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="item in transfer.items" :key="item.id">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ item.product.name }}</div>
                                        <div class="text-xs text-gray-500">{{ item.product.sku }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-xs text-gray-500">Batch: <span class="font-mono text-gray-700 dark:text-gray-300">{{ item.batch?.batch_number || 'N/A' }}</span></div>
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-900 dark:text-white font-medium">
                                        {{ Math.round(Number(item.quantity)) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-900 dark:text-white">
                                        {{ Math.round(Number(item.received_quantity)) }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                         <span class="px-2 py-1 text-xs font-medium rounded-full"
                                            :class="item.received_quantity >= item.quantity ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'">
                                            {{ Math.round((item.received_quantity / item.quantity) * 100) }}%
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                 <div v-if="transfer.notes" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Notes</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 whitespace-pre-wrap">{{ transfer.notes }}</p>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Warehouse Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Route Info</h3>

                    <div class="space-y-6">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 p-1.5 bg-blue-50 dark:bg-blue-900/20 rounded text-blue-600 dark:text-blue-400">
                                <MapPin class="w-4 h-4" />
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase block mb-1">From</span>
                                <div class="font-medium text-gray-900 dark:text-white">{{ transfer.source_warehouse?.name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ transfer.source_warehouse?.address || 'No address' }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 p-1.5 bg-purple-50 dark:bg-purple-900/20 rounded text-purple-600 dark:text-purple-400">
                                <MapPin class="w-4 h-4" />
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase block mb-1">To</span>
                                <div class="font-medium text-gray-900 dark:text-white">{{ transfer.destination_warehouse?.name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ transfer.destination_warehouse?.address || 'No address' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline / Summary -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                     <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Transfer Details</h3>

                     <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Transfer Date</span>
                            <span class="text-gray-900 dark:text-white">{{ new Date(transfer.transfer_date).toLocaleDateString() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Expected Arrival</span>
                            <span class="text-gray-900 dark:text-white">{{ transfer.expected_arrival_date ? new Date(transfer.expected_arrival_date).toLocaleDateString() : 'N/A' }}</span>
                        </div>
                        <div class="border-t border-gray-100 dark:border-gray-700 my-3"></div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created By</span>
                            <span class="text-gray-900 dark:text-white">{{ transfer.creator?.name }}</span>
                        </div>
                     </div>
                </div>
            </div>
        </div>

        <!-- Receive Modal -->
        <div v-if="isReceivingOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Receive Items</h3>
                    <button @click="isReceivingOpen = false" class="text-gray-400 hover:text-gray-500">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-6 overflow-y-auto flex-1 space-y-4">
                    <div v-for="(item, index) in receiveForm.items" :key="item.id" class="flex gap-4 items-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="flex-1">
                            <div class="font-medium text-gray-900 dark:text-white">{{ getItemName(item.id) }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                Expected: {{ transfer.items.find((i: any) => i.id === item.id).quantity }}
                                | Received: {{ transfer.items.find((i: any) => i.id === item.id).received_quantity }}
                            </div>
                        </div>
                        <div class="w-32">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Receive Now</label>
                            <input type="number" step="0.01" v-model="item.received_quantity"
                                class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white text-right" />
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3 bg-gray-50 dark:bg-gray-700/30">
                    <button @click="isReceivingOpen = false" class="px-4 py-2 text-gray-700 hover:bg-gray-200 rounded-lg transition">Cancel</button>
                    <button @click="submitReceive" :disabled="receiveForm.processing"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition disabled:opacity-50">
                        Confirm Receipt
                    </button>
                </div>
            </div>
        </div>

        <ConfirmationModal
            :show="actionModal.show"
            :title="actionModal.title"
            @close="actionModal.show = false"
            @confirm="proceedAction"
        >
            <p>{{ actionModal.message }}</p>
        </ConfirmationModal>

    </div>
  </AdminLayout>
</template>
