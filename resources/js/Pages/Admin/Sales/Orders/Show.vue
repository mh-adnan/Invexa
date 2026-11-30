<template>
    <Head :title="order.order_number" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <!-- Header Section -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Link :href="ordersIndex()" class="p-2 text-slate-500 hover:text-brand-500 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Link>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black   text-slate-400 mb-1">
                                <span>{{ __('Sales Operations') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ order.order_number }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ order.order_number }}</h2>
                                <span :class="getStatusColor(order.status)" class="px-2.5 py-0.5 rounded-full text-[10px] font-black   ring-1 ring-inset shadow-sm border border-transparent">
                                    {{ order.status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <!-- Workflow Actions -->
                        <button v-if="order.status === 'draft'" @click="showConfirmModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-brand-600/10 hover:opacity-90 transition-all">
                            <CheckCircle :size="16" /> {{ __('Confirm Order') }}
                        </button>

                        <button v-if="['confirmed', 'processing'].includes(order.status)" @click="showProcessModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-purple-600/10 hover:opacity-90 transition-all">
                            <Truck :size="16" /> {{ __('Process / Ship') }}
                        </button>

                        <button v-if="order.status === 'shipped'" @click="showDeliverModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-emerald-600/10 hover:opacity-90 transition-all">
                            <Package :size="16" /> {{ __('Mark as Delivered') }}
                        </button>

                        <button v-if="!['draft', 'cancelled'].includes(order.status) && order.payment_status !== 'paid'" @click="showPaymentModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-blue-600/10 hover:opacity-90 transition-all">
                            <CreditCard :size="16" /> {{ __('Record Payment') }}
                        </button>

                        <button v-if="!['draft', 'cancelled'].includes(order.status) && order.invoices.length === 0" @click="showInvoiceModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-amber-600 text-white rounded-2xl font-bold text-sm shadow-xl shadow-amber-600/10 hover:opacity-90 transition-all">
                            <FileText :size="16" /> {{ __('Create Invoice') }}
                        </button>

                        <Link v-if="order.status === 'draft'" :href="editOrder({ order: order.id })"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-2xl font-bold text-sm hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                            <Edit :size="16" /> {{ __('Edit') }}
                        </Link>

                        <button v-if="!['shipped', 'delivered', 'cancelled'].includes(order.status)" @click="showCancelModal = true"
                            class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 rounded-2xl font-bold text-sm transition-all">
                            <XCircle :size="16" /> {{ __('Cancel') }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Items Ordered Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden anim-fade-in-up">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black   text-slate-400 flex items-center">
                                <Package :size="16" class="me-3 text-brand-500" /> {{ __('Revenue Items') }}
                            </h3>
                            <span class="text-[10px] font-bold bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700">
                                {{ order.items.length }} {{ __('SKUs') }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-800">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-[10px] font-black   text-slate-400">{{ __('Product') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Unit Price') }}</th>
                                        <th class="px-6 py-4 text-center text-[10px] font-black   text-slate-400">{{ __('Quantity') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Discount') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Tax') }}</th>
                                        <th class="px-8 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Extension') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                                    <tr v-for="item in order.items" :key="item.id" class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="font-bold text-slate-900 dark:text-white mb-0.5 tracking-tight group-hover:text-brand-500 transition-colors">{{ item.product.name }}</div>
                                            <div class="text-[10px] font-black font-mono text-slate-400  tracking-tighter">{{ item.product.sku }}</div>
                                        </td>
                                        <td class="px-6 py-5 text-right font-bold text-slate-700 dark:text-slate-300">
                                            {{ formatCurrency(item.unit_price) }}
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <span class="font-black text-slate-900 dark:text-white text-lg">
                                                {{ Math.round(parseFloat(item.quantity)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <div class="text-slate-900 dark:text-white font-bold">{{ formatCurrency(item.discount_amount) }}</div>
                                            <div v-if="parseFloat(item.discount_percent) > 0" class="text-[10px] font-black text-rose-500  tracking-tighter">{{ item.discount_percent }}% OFF</div>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <div class="text-slate-900 dark:text-white font-bold">{{ formatCurrency(item.tax_amount) }}</div>
                                            <div v-if="parseFloat(item.tax_rate) > 0" class="text-[10px] font-black text-slate-400  tracking-tighter">Rate: {{ item.tax_rate }}%</div>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-slate-900 dark:text-white group-hover:text-brand-600 transition-colors">
                                            {{ formatCurrency(item.total) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Invoices History -->
                    <div v-if="order.invoices.length > 0" class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden anim-fade-in-up delay-75">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black   text-slate-400 flex items-center">
                                <FileText :size="16" class="me-3 text-emerald-500" /> {{ __('Billing History') }}
                            </h3>
                        </div>
                        <div class="divide-y divide-slate-100 dark:divide-slate-800/50">
                            <div v-for="inv in order.invoices" :key="inv.id" class="px-8 py-5 flex items-center justify-between group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-105 transition-transform">
                                        <FileText :size="18" />
                                    </div>
                                    <div>
                                        <Link :href="route('admin.sales.invoices.show', inv.id)" class="text-sm font-black text-slate-900 dark:text-white tracking-tight group-hover:text-emerald-500 transition-colors  font-mono">
                                            {{ inv.invoice_number }}
                                        </Link>
                                        <div class="text-[10px] font-bold text-slate-400  ">{{ __('Maturity') }}: {{ formatDate(inv.due_date) }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Invoice Value') }}</div>
                                        <div class="text-sm font-black text-slate-900 dark:text-white">{{ formatCurrency(inv.total) }}</div>
                                    </div>
                                    <span class="text-[10px] px-3 py-1 bg-slate-100 dark:bg-slate-900/80 rounded-xl font-black   text-slate-500 border border-slate-200/50 dark:border-slate-700/50">{{ inv.status }}</span>
                                    <ChevronRight :size="14" class="text-slate-300 dark:text-slate-600 group-hover:translate-x-1 transition-transform" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div v-if="order.notes" class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-150">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Operational Notes') }}
                        </h3>
                        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium italic whitespace-pre-line">
                            {{ order.notes }}
                        </div>
                    </div>
                </div>

                <!-- Sidebar Content -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Customer Profile Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden group anim-fade-in-right">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <User :size="12" class="me-2 text-brand-500" /> {{ __('Client Portfolio') }}
                        </h3>

                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 bg-brand-50 dark:bg-brand-500/10 rounded-2.5xl flex items-center justify-center text-brand-600 dark:text-brand-400 border border-brand-100 dark:border-brand-500/20 shadow-sm transition-transform group-hover:scale-105">
                                <User :size="24" />
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-tight mb-1 group-hover:text-brand-500 transition-colors">{{ order.customer.name }}</h4>
                                <div class="text-[10px] font-bold text-slate-400 truncate w-32 tracking-tighter">{{ order.customer.email }}</div>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div v-if="order.customer.phone" class="p-3 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 flex items-center gap-3">
                                <div class="w-7 h-7 bg-white dark:bg-slate-800 rounded-lg flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm">
                                    <Phone :size="12" />
                                </div>
                                <div class="text-[11px] font-bold text-slate-600 dark:text-slate-300">{{ order.customer.phone }}</div>
                            </div>
                            <div v-if="order.customer.billing_address" class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800">
                                <div class="text-[10px] font-black   text-slate-400 mb-2 leading-none">{{ __('Destination') }}</div>
                                <div class="text-[11px] font-bold text-slate-600 dark:text-slate-300 leading-normal">{{ order.customer.billing_address }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Status Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm group anim-fade-in-right delay-75">
                         <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <CreditCard :size="12" class="me-2 text-blue-500" /> {{ __('Collections Status') }}
                        </h3>

                        <div class="flex items-center justify-between mb-4">
                            <span :class="getPaymentStatusColor(order.payment_status)" class="px-3 py-1 rounded-xl text-[10px] font-black   ring-1 ring-inset shadow-sm">
                                {{ order.payment_status }}
                            </span>
                            <div class="text-right">
                                <div class="text-[9px] font-black  text-slate-400  leading-none mb-1">{{ __('Paid so far') }}</div>
                                <div class="text-sm font-black text-slate-900 dark:text-white">{{ formatCurrency(order.paid_amount) }}</div>
                            </div>
                        </div>

                        <div class="w-full bg-slate-100 dark:bg-slate-900 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-blue-500 h-full transition-all duration-500" :style="{ width: `${Math.min(100, (order.paid_amount / order.total) * 100)}%` }"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-[9px] font-bold text-slate-400  tracking-tighter">
                            <span>0%</span>
                            <span>100%</span>
                        </div>
                    </div>

                    <!-- Order Summary / Chronology Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-right delay-150">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <Calendar :size="12" class="me-2 text-brand-500" /> {{ __('Timeline & Context') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-800/50">
                                <span class="text-[10px] font-black text-slate-400  ">{{ __('Established') }}</span>
                                <span class="text-[11px] font-black text-slate-900 dark:text-white">{{ formatDate(order.order_date) }}</span>
                            </div>
                            <div class="flex justify-between items-center bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-800/50">
                                <span class="text-[10px] font-black text-slate-400  ">{{ __('Origin') }}</span>
                                <span class="text-[11px] font-black text-brand-600  tracking-tight">{{ order.warehouse.name }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Ledger Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm relative overflow-hidden group anim-fade-in-right delay-200">
                        <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-brand-500/5 blur-[40px] rounded-full group-hover:bg-brand-500/10 transition-colors"></div>
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 relative z-10">{{ __('Revenue Analysis') }}</h3>

                        <div class="space-y-4 relative z-10 px-2 text-[11px] font-bold">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400  tracking-tighter">{{ __('Base Valuation') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.subtotal) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400  tracking-tighter">{{ __('Logistics') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.shipping_cost) }}</span>
                            </div>
                            <div v-if="parseFloat(order.discount_amount) > 0" class="flex justify-between items-center">
                                <span class="text-rose-400  tracking-tighter">{{ __('Rebate/Discount') }}</span>
                                <span class="text-rose-600">-{{ formatCurrency(order.discount_amount) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400  tracking-tighter">{{ __('Taxation') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.tax_amount) }}</span>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                                <div class="bg-slate-900 dark:bg-white p-4 rounded-2.5xl shadow-xl shadow-slate-900/10 dark:shadow-white/5 transition-transform group-hover:scale-[1.02]">
                                    <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Contract Total') }}</div>
                                    <div class="text-2xl font-black text-white dark:text-slate-900 tracking-tight leading-none">{{ formatCurrency(order.total) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <ConfirmationModal :show="showConfirmModal" title="Confirm Order" :processing="processing" @close="!processing && (showConfirmModal = false)" @confirm="handleConfirm">
            <p class="text-slate-600 dark:text-slate-300 font-medium">Are you sure you want to confirm this order? Stock availability will be checked and inventory committed for fulfillment.</p>

            <div v-if="Object.keys(confirmErrors).length > 0" class="mt-4 text-left bg-rose-50 dark:bg-rose-900/20 p-3 rounded-xl border border-rose-100 dark:border-rose-800 animate-fade-in">
                <div class="text-xs font-bold text-rose-600 dark:text-rose-400 mb-2 flex items-center">
                    <XCircle class="w-3 h-3 mr-1.5" />
                    {{ __('Unable to confirm order:') }}
                </div>
                <ul class="list-disc list-inside text-[10px] text-rose-500 dark:text-rose-300 space-y-1 font-medium">
                    <li v-for="(error, key) in confirmErrors" :key="key">{{ error }}</li>
                </ul>
            </div>
        </ConfirmationModal>

        <ConfirmationModal :show="showProcessModal" title="Process & Ship" @close="showProcessModal = false" @confirm="handleProcess">
            <p class="text-slate-600 dark:text-slate-300 font-medium">This will mark the order as <strong>Shipped</strong> and deduct inventory items from the warehouse. Ensure the package is ready for courier hand-off.</p>
        </ConfirmationModal>

        <ConfirmationModal :show="showDeliverModal" title="Mark as Delivered" @close="showDeliverModal = false" @confirm="handleDeliver">
            <p class="text-slate-600 dark:text-slate-300 font-medium">Confirm that the client has received the goods. This will finalize the fulfillment stage of the order lifecycle.</p>
        </ConfirmationModal>

        <ConfirmationModal :show="showPaymentModal" title="Record Payment" @close="showPaymentModal = false" @confirm="handlePayment">
            <div class="space-y-4">
                <p class="text-slate-600 dark:text-slate-300 font-medium">Enter the amount received from the client for this order.</p>
                <div>
                    <label class="block text-[10px] font-black   text-slate-400 mb-2">{{ __('Payment Amount') }}</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                        <input v-model="paymentForm.amount" type="number" step="0.01" min="0.01" required
                             class="w-full pl-8 pr-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                    </div>
                    <p v-if="paymentForm.errors.amount" class="mt-2 text-xs font-bold text-rose-500">{{ paymentForm.errors.amount }}</p>
                </div>
                <div class="p-4 bg-blue-50 dark:bg-blue-500/10 rounded-2xl border border-blue-100 dark:border-blue-800/50">
                    <div class="flex justify-between text-[11px] font-bold">
                        <span class="text-blue-600">{{ __('Remaining Balance') }}:</span>
                        <span class="text-blue-700">{{ formatCurrency(order.total - order.paid_amount) }}</span>
                    </div>
                </div>
            </div>
        </ConfirmationModal>

        <ConfirmationModal :show="showCancelModal" title="Cancel Order" @close="showCancelModal = false" @confirm="handleCancel">
            <p class="text-slate-600 dark:text-slate-300 font-medium">Are you sure you want to cancel this order? This action will release any committed inventory and may affect financial reporting.</p>
        </ConfirmationModal>

        <ConfirmationModal :show="showInvoiceModal" title="Generate Invoice" @close="showInvoiceModal = false" @confirm="handleInvoice">
            <p class="text-slate-600 dark:text-slate-300 font-medium">Generate a final sales invoice for this order? This will document the transaction for the client's accounting records.</p>
        </ConfirmationModal>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import {
    index as ordersIndex, edit as editOrder, invoice as createInvoice,
    confirm as confirmOrder, process as processOrder, cancel as cancelOrder,
    deliver as deliverOrder, payment as recordOrderPayment
} from '@/actions/App/Http/Controllers/Admin/Sales/SalesOrderController'
import {
    ArrowLeft, Edit, FileText, Truck, CheckCircle, XCircle, Printer,
    DollarSign, Calendar, User, MapPin, ChevronRight, Package, CreditCard,
    Phone
} from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'

const props = defineProps<{
    order: any
}>()

const formatCurrency = (amount: string | number) => {
    const numericAmount = typeof amount === 'string' ? parseFloat(amount) : amount
    return numericAmount.toLocaleString('en-US', { style: 'currency', currency: 'USD' })
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })

const processing = ref(false)

const showConfirmModal = ref(false)
const showProcessModal = ref(false)
const showDeliverModal = ref(false)
const showPaymentModal = ref(false)
const showCancelModal = ref(false)
const showInvoiceModal = ref(false)

const paymentForm = useForm({
    amount: (props.order.total - props.order.paid_amount).toFixed(2)
})

watch(() => showPaymentModal.value, (isOpen) => {
    if (isOpen) {
        paymentForm.amount = (props.order.total - props.order.paid_amount).toFixed(2)
    }
})

const confirmErrors = ref<Record<string, string>>({})

const handleConfirm = () => {
    confirmErrors.value = {}
    router.post(confirmOrder({ order: props.order.id }).url, {}, {
        onStart: () => processing.value = true,
        onFinish: () => processing.value = false,
        onSuccess: () => showConfirmModal.value = false,
        onError: (errors) => {
            confirmErrors.value = errors
        }
    })
}

const handleProcess = () => {
    router.post(processOrder({ order: props.order.id }).url, {}, {
        onSuccess: () => showProcessModal.value = false,
    })
}

const handleDeliver = () => {
    router.post(deliverOrder({ order: props.order.id }).url, {}, {
        onSuccess: () => showDeliverModal.value = false,
    })
}

const handlePayment = () => {
    paymentForm.post(recordOrderPayment({ order: props.order.id }).url, {
        onSuccess: () => {
            showPaymentModal.value = false
            paymentForm.reset()
        }
    })
}

const handleCancel = () => {
    router.post(cancelOrder({ order: props.order.id }).url, {}, {
        onSuccess: () => showCancelModal.value = false,
    })
}

const handleInvoice = () => {
    router.post(createInvoice({ order: props.order.id }).url, {}, {
        onSuccess: () => showInvoiceModal.value = false,
    })
}

const getStatusColor = (status: string) => ({
    draft: 'bg-slate-100 text-slate-700 ring-slate-400/20',
    confirmed: 'bg-blue-50 text-blue-700 ring-blue-400/20',
    processing: 'bg-yellow-50 text-yellow-700 ring-yellow-400/20',
    shipped: 'bg-purple-50 text-purple-700 ring-purple-400/20',
    delivered: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    cancelled: 'bg-rose-50 text-rose-700 ring-rose-400/20',
}[status] || 'bg-slate-100 text-slate-700 ring-slate-400/20')

const getPaymentStatusColor = (status: string) => ({
    unpaid: 'bg-rose-50 text-rose-600 ring-rose-600/20',
    partial: 'bg-amber-50 text-amber-600 ring-amber-600/20',
    paid: 'bg-emerald-50 text-emerald-600 ring-emerald-600/20',
}[status] || 'bg-slate-50 text-slate-600 ring-slate-600/20')
</script>

<style scoped>
.anim-fade-in { animation: fadeIn 0.5s ease-out; }
.anim-fade-in-up { animation: fadeInUp 0.5s ease-out both; }
.anim-fade-in-right { animation: fadeInRight 0.5s ease-out both; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

.delay-75 { animation-delay: 75ms; }
.delay-150 { animation-delay: 150ms; }
.delay-200 { animation-delay: 200ms; }
</style>
