<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as adjustmentsIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/StockAdjustmentController'
import { ArrowLeft, Package, Warehouse, User, Clock, CheckCircle, XCircle } from 'lucide-vue-next'

interface Adjustment {
    id: number
    adjustment_number: string
    quantity: string
    adjustment_type: 'add' | 'reduce'
    reason: string
    reason_label: string
    status: 'pending' | 'approved' | 'rejected'
    notes: string | null
    created_at: string
    approved_at: string | null
    product: { id: number; name: string; sku: string }
    warehouse: { id: number; name: string }
    created_by: { name: string } | null
    approved_by: { name: string } | null
}

const props = defineProps<{
    adjustment: Adjustment
}>()

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })

const getStatusIcon = (status: string) => {
    const icons: Record<string, any> = { pending: Clock, approved: CheckCircle, rejected: XCircle }
    return icons[status] || Clock
}

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        pending: 'text-yellow-600 dark:text-yellow-400',
        approved: 'text-green-600 dark:text-green-400',
        rejected: 'text-red-600 dark:text-red-400',
    }
    return colors[status] || 'text-gray-600'
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Adjustment ${adjustment.adjustment_number}`" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="adjustmentsIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ adjustment.adjustment_number }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Stock Adjustment Details</p>
                </div>
            </div>

            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center"
                        :class="adjustment.status === 'approved' ? 'bg-green-100 dark:bg-green-900' : adjustment.status === 'rejected' ? 'bg-red-100 dark:bg-red-900' : 'bg-yellow-100 dark:bg-yellow-900'">
                        <component :is="getStatusIcon(adjustment.status)" class="w-6 h-6" :class="getStatusColor(adjustment.status)" />
                    </div>
                    <div>
                        <p class="text-lg font-semibold capitalize" :class="getStatusColor(adjustment.status)">{{ adjustment.status }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ adjustment.status === 'pending' ? 'Awaiting approval' : adjustment.approved_at ? `Processed on ${formatDate(adjustment.approved_at)}` : '' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm divide-y divide-gray-200 dark:divide-gray-700">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Adjustment Details</h2>
                    <dl class="space-y-4">
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Product</dt>
                            <dd class="flex items-center gap-2 text-gray-900 dark:text-white">
                                <Package class="w-4 h-4 text-gray-400" />
                                {{ adjustment.product.name }} ({{ adjustment.product.sku }})
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Warehouse</dt>
                            <dd class="flex items-center gap-2 text-gray-900 dark:text-white">
                                <Warehouse class="w-4 h-4 text-gray-400" />
                                {{ adjustment.warehouse.name }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Type</dt>
                            <dd>
                                <span :class="adjustment.adjustment_type === 'add' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'"
                                    class="px-2 py-1 text-sm font-medium rounded-full capitalize">
                                    {{ adjustment.adjustment_type }}
                                </span>
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Quantity</dt>
                            <dd class="text-lg font-bold" :class="adjustment.adjustment_type === 'add' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                {{ adjustment.adjustment_type === 'add' ? '+' : '-' }}{{ parseFloat(adjustment.quantity).toLocaleString('en-US', { maximumFractionDigits: 0 }) }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Reason</dt>
                            <dd class="text-gray-900 dark:text-white">{{ adjustment.reason_label }}</dd>
                        </div>
                    </dl>
                </div>

                <div v-if="adjustment.notes" class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</h3>
                    <p class="text-gray-900 dark:text-white">{{ adjustment.notes }}</p>
                </div>

                <div class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Audit Trail</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <User class="w-4 h-4" /> Created by
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ adjustment.created_by?.name || 'System' }}</dd>
                        </div>
                        <div class="flex justify-between text-sm">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <Clock class="w-4 h-4" /> Created at
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ formatDate(adjustment.created_at) }}</dd>
                        </div>
                        <div v-if="adjustment.approved_by" class="flex justify-between text-sm">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <User class="w-4 h-4" /> Processed by
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ adjustment.approved_by.name }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
