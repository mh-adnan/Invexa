<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as invoicesIndex, show as showInvoice } from '@/actions/App/Http/Controllers/Admin/Sales/SalesInvoiceController'
import { show as showOrder } from '@/actions/App/Http/Controllers/Admin/Sales/SalesOrderController'
import { Search, FileText, User, Calendar, DollarSign, Eye } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import { router } from '@inertiajs/vue3'

interface Invoice {
    id: number
    invoice_number: string
    sales_order: { id: number; order_number: string }
    customer: { id: number; name: string }
    invoice_date: string
    due_date: string
    total: string
    status: string
}

const props = defineProps<{
    invoices: { data: Invoice[]; links: any[] }
}>()

const formatCurrency = (amount: string) => parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })

const getStatusColor = (status: string) => ({
    draft: 'bg-gray-100 text-gray-700',
    sent: 'bg-blue-100 text-blue-700',
    partial: 'bg-yellow-100 text-yellow-700',
    paid: 'bg-green-100 text-green-700',
    overdue: 'bg-red-100 text-red-700',
    cancelled: 'bg-gray-100 text-gray-500 line-through',
}[status] || 'bg-gray-100 text-gray-700')
</script>

<template>
    <AdminLayout>
        <Head title="Invoices" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Sales Invoices</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage customer invoices and payments</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-for="invoice in invoices.data" :key="invoice.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <Link :href="showInvoice({ invoice: invoice.id })" class="font-mono text-sm font-medium text-blue-600 hover:underline">
                                    {{ invoice.invoice_number }}
                                </Link>
                            </td>
                            <td class="px-6 py-4">
                                <Link :href="showOrder({ order: invoice.sales_order.id })" class="text-sm text-gray-600 dark:text-gray-300 hover:text-blue-600">
                                    {{ invoice.sales_order.order_number }}
                                </Link>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <User class="w-4 h-4 text-gray-400" />
                                    <span class="text-sm text-gray-900 dark:text-white">{{ invoice.customer.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ formatDate(invoice.invoice_date) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                {{ formatDate(invoice.due_date) }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">
                                {{ formatCurrency(invoice.total) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(invoice.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                                    {{ invoice.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="showInvoice({ invoice: invoice.id })" class="p-2 text-gray-500 hover:text-blue-600 inline-block">
                                    <Eye class="w-4 h-4" />
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="invoices.data.length === 0">
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">No invoices found</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="invoices.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in invoices.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>
    </AdminLayout>
</template>
