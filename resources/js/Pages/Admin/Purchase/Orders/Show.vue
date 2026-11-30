<template>
    <Head :title="`Order ${order.order_number}`" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <!-- Header Section -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Button :href="ordersIndex()" variant="outline" size="icon" as="Link" class="rounded-2xl border-slate-200 dark:border-slate-800 shadow-sm hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Button>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black   text-slate-400 mb-1">
                                <span>{{ __('Purchase Orders') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ order.order_number }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ order.order_number }}</h2>
                                <span :class="getStatusColor(order.status)" class="px-2.5 py-0.5 rounded-full text-[10px] font-black   ring-1 ring-inset shadow-sm">
                                    {{ order.status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button v-if="['draft', 'pending'].includes(order.status)" :href="editOrder({ order: order.id })" variant="outline" as="Link"
                              class="flex-1 sm:flex-none gap-2 rounded-2xl font-bold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700">
                            <Edit :size="16" />
                            {{ __('Edit') }}
                        </Button>
                        <Button v-if="order.status === 'draft'" @click="router.post(submit({ order: order.id }))"
                                class="flex-1 sm:flex-none gap-2 rounded-2xl font-bold bg-yellow-500 hover:bg-yellow-600 text-white shadow-xl shadow-yellow-500/10">
                            <Send :size="16" />
                            {{ __('Submit') }}
                        </Button>
                        <Button v-if="order.status === 'pending'" @click="router.post(approve({ order: order.id }))"
                                class="flex-1 sm:flex-none gap-2 rounded-2xl font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xl shadow-emerald-600/10">
                            <Check :size="16" />
                            {{ __('Approve') }}
                        </Button>
                        <Button v-if="canReceive" :href="createReceive({ query: { order_id: order.id } })" as="Link"
                                class="flex-1 sm:flex-none gap-2 rounded-2xl font-bold shadow-xl shadow-brand-600/10">
                            <Package :size="16" />
                            {{ __('Receive Goods') }}
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Items Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black   text-slate-400 flex items-center">
                                <Package :size="16" class="me-3 text-brand-500" /> {{ __('Ordered Items') }}
                            </h3>
                            <span class="text-[10px] font-bold bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700">
                                {{ order.items.length }} {{ __('Lines') }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-800">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-[10px] font-black   text-slate-400">{{ __('Product') }}</th>
                                        <th class="px-6 py-4 text-center text-[10px] font-black   text-slate-400">{{ __('Quantity') }}</th>
                                        <th class="px-6 py-4 text-center text-[10px] font-black   text-slate-400">{{ __('Goods Receipt') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Unit Price') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Discount') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Tax') }}</th>
                                        <th class="px-8 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                                    <tr v-for="item in order.items" :key="item.id" class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="font-bold text-slate-900 dark:text-white mb-0.5 tracking-tight group-hover:text-brand-500 transition-colors">{{ item.product.name }}</div>
                                            <div class="text-[10px] font-black font-mono text-slate-400  tracking-tighter">{{ item.product.sku }}</div>
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <span class="font-black text-slate-900 dark:text-white text-lg">
                                                {{ formatQuantity(item.quantity) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex flex-col items-center gap-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[10px] font-black text-slate-900 dark:text-white">{{ formatQuantity(item.received_quantity) }}</span>
                                                    <span class="text-[10px] font-bold text-slate-400  ">/ {{ formatQuantity(item.quantity) }}</span>
                                                </div>
                                                <div class="w-24 h-2 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden p-0.5 border border-slate-200/50 dark:border-slate-700/50 shadow-inner">
                                                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-500" :style="{ width: getReceiveProgress(item) + '%' }"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-right font-bold text-slate-700 dark:text-slate-300">{{ formatCurrency(item.unit_price) }}</td>
                                        <td class="px-6 py-5 text-right">
                                            <div class="text-slate-900 dark:text-white font-bold">{{ formatCurrency(item.discount_amount) }}</div>
                                            <div v-if="parseFloat(item.discount_percent) > 0" class="text-[10px] font-black text-rose-500  tracking-tighter">{{ item.discount_percent }}% OFF</div>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <div class="text-slate-900 dark:text-white font-bold">{{ formatCurrency(item.tax_amount) }}</div>
                                            <div v-if="parseFloat(item.tax_rate) > 0" class="text-[10px] font-black text-slate-400  tracking-tighter">Rate: {{ item.tax_rate }}%</div>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-slate-900 dark:text-white group-hover:text-brand-600 transition-colors">{{ formatCurrency(item.total) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Receives History -->
                    <div v-if="order.receives.length > 0" class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden anim-fade-in-up">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black   text-slate-400 flex items-center">
                                <Box :size="16" class="me-3 text-emerald-500" /> {{ __('Goods Receipts Log') }}
                            </h3>
                        </div>
                        <div class="divide-y divide-slate-100 dark:divide-slate-800/50">
                            <div v-for="receive in order.receives" :key="receive.id" class="px-8 py-5 flex items-center justify-between group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-105 transition-transform">
                                        <Check :size="18" />
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-slate-900 dark:text-white tracking-tight group-hover:text-emerald-500 transition-colors  font-mono">{{ receive.receive_number }}</div>
                                        <div class="text-[10px] font-bold text-slate-400  ">{{ formatDate(receive.receive_date) }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Items Received') }}</div>
                                        <div class="text-sm font-black text-slate-900 dark:text-white">{{ receive.items.length }} {{ __('Units') }}</div>
                                    </div>
                                    <ChevronRight :size="14" class="text-slate-300 dark:text-slate-600 group-hover:translate-x-1 transition-transform" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions Section -->
                    <div v-if="order.notes || order.terms" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-if="order.notes" class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                            <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                                <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Internal Remarks') }}
                            </h3>
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium whitespace-pre-line italic">
                                {{ order.notes }}
                            </div>
                        </div>
                        <div v-if="order.terms" class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                            <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                                <ShieldCheck :size="16" class="me-3 text-brand-500" /> {{ __('Payment Terms') }}
                            </h3>
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium whitespace-pre-line">
                                {{ order.terms }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Content -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Supplier Profile Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden group">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <Building2 :size="12" class="me-2 text-brand-500" /> {{ __('Entity Overview') }}
                        </h3>

                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-14 h-14 bg-brand-50 dark:bg-brand-500/10 rounded-2.5xl flex items-center justify-center text-brand-600 dark:text-brand-400 border border-brand-100 dark:border-brand-500/20 shadow-sm">
                                <Building2 :size="24" />
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-tight mb-1 group-hover:text-brand-500 transition-colors">{{ order.supplier.name }}</h4>
                                <div class="text-[10px] font-black   text-slate-400 border border-slate-100 dark:border-slate-800 px-2 py-0.5 rounded-lg inline-block">{{ order.supplier.code }}</div>
                            </div>
                        </div>

                        <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3">
                                <Warehouse :size="14" class="text-brand-500 flex-shrink-0" />
                                <div>
                                    <div class="text-[10px] font-black   text-slate-400 mb-0.5 leading-none">{{ __('Warehouse Target') }}</div>
                                    <div class="text-[11px] font-bold text-slate-700 dark:text-slate-300 ">{{ order.warehouse.name }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Chronology -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <Clock :size="12" class="me-2 text-brand-500" /> {{ __('Chronology') }}
                        </h3>

                        <div class="space-y-6">
                            <div class="relative pl-6 border-l border-slate-100 dark:border-slate-800 space-y-6">
                                <div class="relative">
                                    <div class="absolute -left-[29px] top-0 w-3 h-3 rounded-full bg-brand-500 ring-4 ring-white dark:ring-slate-800"></div>
                                    <div class="text-[10px] font-black   text-slate-400 leading-none mb-1">{{ __('Order Placement') }}</div>
                                    <div class="text-[11px] font-bold text-slate-900 dark:text-white">{{ formatDate(order.order_date) }}</div>
                                </div>
                                <div class="relative">
                                    <div class="absolute -left-[29px] top-0 w-3 h-3 rounded-full bg-slate-200 dark:bg-slate-700 ring-4 ring-white dark:ring-slate-800" :class="{ 'bg-blue-500': order.expected_date }"></div>
                                    <div class="text-[10px] font-black   text-slate-400 leading-none mb-1">{{ __('Expected Horizon') }}</div>
                                    <div class="text-[11px] font-bold text-slate-900 dark:text-white">{{ order.expected_date ? formatDate(order.expected_date) : __('Not Defined') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm relative overflow-hidden group">
                        <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-brand-500/5 blur-[40px] rounded-full group-hover:bg-brand-500/10 transition-colors"></div>
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 relative z-10">{{ __('Financial Ledger') }}</h3>

                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between items-center text-[11px] font-bold px-2">
                                <span class="text-slate-400  tracking-tighter">{{ __('Subtotal') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.subtotal) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[11px] font-bold px-2">
                                <span class="text-slate-400  tracking-tighter">{{ __('Tax Accrual') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.tax_amount) }}</span>
                            </div>
                            <div v-if="parseFloat(order.discount_amount) > 0" class="flex justify-between items-center text-[11px] font-bold px-2">
                                <span class="text-rose-400  tracking-tighter">{{ __('Discount Applied') }}</span>
                                <span class="text-rose-600">{{ formatCurrency(order.discount_amount) }}</span>
                            </div>
                            <div v-if="parseFloat(order.shipping_cost) > 0" class="flex justify-between items-center text-[11px] font-bold px-2">
                                <span class="text-slate-400  tracking-tighter">{{ __('Freight/Logistics') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ formatCurrency(order.shipping_cost) }}</span>
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                                <div class="bg-slate-900 dark:bg-white p-4 rounded-2.5xl shadow-xl shadow-slate-900/10 dark:shadow-white/5 group-hover:scale-[1.02] transition-transform">
                                    <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Grand Obligation') }}</div>
                                    <div class="text-2xl font-black text-white dark:text-slate-900 tracking-tight leading-none">{{ formatCurrency(order.total) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as ordersIndex, edit as editOrder, submit, approve, cancel } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import { create as createReceive } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseReceiveController'
import {
    ArrowLeft, Building2, Warehouse, Calendar, FileText, Edit, Send,
    Check, X, Package, Printer, ChevronRight, Box, Clock, ShieldCheck
} from 'lucide-vue-next'
import { Button } from '@/Components/ui/button'

interface OrderItem {
    id: number
    quantity: string
    received_quantity: string
    unit_price: string
    tax_rate: string
    tax_amount: string
    discount_percent: string
    discount_amount: string
    total: string
    product: { id: number; name: string; sku: string }
}

interface Receive {
    id: number
    receive_number: string
    receive_date: string
    status: string
    items: { id: number; quantity: string }[]
}

interface Order {
    id: number
    order_number: string
    status: string
    order_date: string
    expected_date: string | null
    subtotal: string
    tax_amount: string
    discount_amount: string
    shipping_cost: string
    total: string
    notes: string | null
    terms: string | null
    approved_at: string | null
    supplier: { id: number; name: string; code: string }
    warehouse: { id: number; name: string }
    items: OrderItem[]
    receives: Receive[]
    created_by: { id: number; name: string } | null
    approved_by: { id: number; name: string } | null
}

const props = defineProps<{ order: Order }>()

const formatCurrency = (amount: string) => parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
const formatQuantity = (quantity: string | number) => Math.round(parseFloat(quantity.toString()))

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-slate-100 text-slate-700 ring-slate-400/20',
        pending: 'bg-yellow-50 text-yellow-700 ring-yellow-400/20',
        approved: 'bg-blue-50 text-blue-700 ring-blue-400/20',
        partial: 'bg-purple-50 text-purple-700 ring-purple-400/20',
        completed: 'bg-emerald-50 text-emerald-700 ring-emerald-400/20',
        cancelled: 'bg-rose-50 text-rose-700 ring-rose-400/20',
    }
    return colors[status] || 'bg-slate-100 text-slate-700 ring-slate-400/20'
}

const getReceiveProgress = (item: OrderItem) => {
    const qty = parseFloat(item.quantity)
    const rcvd = parseFloat(item.received_quantity)
    return qty > 0 ? Math.min(100, (rcvd / qty) * 100) : 0
}

const canReceive = computed(() => ['approved', 'partial'].includes(props.order.status))
</script>
