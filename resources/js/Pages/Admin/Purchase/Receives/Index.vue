<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as receivesIndex, show as showReceive } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseReceiveController'
import { Plus, Package, Search, Building2, Eye, Calendar } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import { Button } from '@/Components/ui/button'

interface Receive {
    id: number
    receive_number: string
    receive_date: string
    status: string
    purchase_order: { id: number; order_number: string; supplier: { id: number; name: string } }
    warehouse: { id: number; name: string }
    received_by: { id: number; name: string } | null
}

const props = defineProps<{
    receives: { data: Receive[]; links: any[] }
    filters: { search?: string }
}>()

const search = ref(props.filters.search || '')

const applyFilters = () => {
    router.get(receivesIndex(), { search: search.value || undefined }, { preserveState: true })
}

watch([search], applyFilters, { debounce: 300 } as any)

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })

const getStatusColor = (status: string) => ({
    draft: 'bg-gray-100 text-gray-700',
    completed: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
})[status] || 'bg-gray-100 text-gray-700'
</script>

<template>
    <AdminLayout>
        <Head title="Goods Receipts" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Goods Receipts (GRN)</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Track received goods from purchase orders</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
                <div class="relative max-w-sm">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                    <input v-model="search" type="text" placeholder="Search GRN number..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">GRN #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">PO #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Warehouse</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="receive in receives.data" :key="receive.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-medium text-gray-900 dark:text-white">{{ receive.receive_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm text-blue-600">{{ receive.purchase_order.order_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Building2 class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ receive.purchase_order.supplier.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">{{ receive.warehouse.name }}</td>
                            <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-300">
                                {{ formatDate(receive.receive_date) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(receive.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ receive.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end">
                                    <Button :href="showReceive({ receive: receive.id })" variant="ghost" size="icon" as="Link" class="text-gray-500 hover:text-blue-600">
                                        <Eye class="w-4 h-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="receives.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                No goods receipts found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="receives.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in receives.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>
    </AdminLayout>
</template>
