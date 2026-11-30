<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as invoicesIndex } from '@/actions/App/Http/Controllers/Admin/Sales/SalesInvoiceController'
import { show as showOrder } from '@/actions/App/Http/Controllers/Admin/Sales/SalesOrderController'
import { ArrowLeft, Printer, Download, Mail } from 'lucide-vue-next'
import { ref, computed } from 'vue'

const props = defineProps<{
    invoice: any
}>()

const page = usePage()
const businessSettings = computed(() => page.props.branding?.business_settings || {})
const businessName = computed(() => businessSettings.value.business_name || 'Your Company Name')
const businessAddress = computed(() => businessSettings.value.business_address || '123 Business Street\nCity, Country 12345')
const businessEmail = computed(() => businessSettings.value.business_email || 'support@example.com')

const printInvoice = () => {
    window.print()
}

const formatCurrency = (amount: string) => parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
</script>

<template>
    <AdminLayout>
        <Head :title="invoice.invoice_number" />

        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex items-center justify-between print:hidden">
                <div class="flex items-center gap-4">
                    <Link :href="invoicesIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoice {{ invoice.invoice_number }}</h1>
                </div>
                <div class="flex gap-3">
                    <button @click="printInvoice" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <Printer class="w-4 h-4" /> Print
                    </button>
                    <!-- Email button removed as requested -->
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden print:shadow-none">
                <div class="p-8 md:p-12">
                    <!-- Header -->
                    <div class="flex flex-col md:flex-row justify-between mb-12">
                        <div>
                            <div class="text-3xl font-bold text-gray-900 dark:text-white mb-2">INVOICE</div>
                            <div class="text-gray-500">#{{ invoice.invoice_number }}</div>
                            <div class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                                <div><span class="font-semibold">Date:</span> {{ formatDate(invoice.invoice_date) }}</div>
                                <div><span class="font-semibold">Due Date:</span> {{ formatDate(invoice.due_date) }}</div>
                                <div><span class="font-semibold">Status:</span> <span class="capitalize">{{ invoice.status }}</span></div>
                            </div>
                        </div>
                        <div class="mt-6 md:mt-0 text-right">
                             <!-- Company details would go here -->
                            <div class="font-bold text-lg text-gray-900 dark:text-white">{{ businessName }}</div>
                            <div class="text-gray-500 text-sm whitespace-pre-line">
                                {{ businessAddress }}<br>
                                {{ businessEmail }}
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                        <div>
                            <div class="text-xs  font-bold text-gray-500 mb-2">Bill To</div>
                            <div class="text-gray-900 dark:text-white font-semibold">{{ invoice.customer.name }}</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                {{ invoice.customer.billing_address }}<br>
                                {{ invoice.customer.city }}, {{ invoice.customer.country }}<br>
                                {{ invoice.customer.email }}
                            </div>
                        </div>
                         <div>
                            <div class="text-xs  font-bold text-gray-500 mb-2">Order Details</div>
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                Link to Order: <Link :href="showOrder({ order: invoice.sales_order.id })" class="text-blue-600 hover:underline">{{ invoice.sales_order.order_number }}</Link>
                            </div>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="relative overflow-x-auto mb-12">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-700  bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-6 py-3">Description</th>
                                    <th class="px-6 py-3 text-right">Quantity</th>
                                    <th class="px-6 py-3 text-right">Unit Price</th>
                                    <th class="px-6 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="item in invoice.sales_order.items" :key="item.id">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ item.product.name }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-right">{{ Math.round(parseFloat(item.quantity)) }}</td>
                                    <td class="px-6 py-4 text-right">{{ formatCurrency(item.unit_price) }}</td>
                                    <td class="px-6 py-4 text-right font-medium text-gray-900 dark:text-white">{{ formatCurrency(item.total) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="flex justify-end">
                        <div class="w-full md:w-1/3 space-y-3">
                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span>{{ formatCurrency(invoice.subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Tax</span>
                                <span>{{ formatCurrency(invoice.tax_amount) }}</span>
                            </div>
                             <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Discount</span>
                                <span>-{{ formatCurrency(invoice.discount_amount) }}</span>
                            </div>
                            <div class="pt-3 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">
                                <span class="font-bold text-gray-900 dark:text-white">Total</span>
                                <span class="text-xl font-bold text-blue-600">{{ formatCurrency(invoice.total) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
