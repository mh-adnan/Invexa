<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as receivesIndex } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseReceiveController'
import { show as showOrder } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import {
    ArrowLeft, Package, Building2, Warehouse, Calendar, User,
    FileText, Box, ChevronRight, Hash, DollarSign, Clock, ShieldCheck
} from 'lucide-vue-next'
import { Button } from '@/Components/ui/button'

interface ReceiveItem {
    id: number
    quantity: string
    unit_cost: string
    notes: string | null
    product: { id: number; name: string; sku: string }
    batch: { id: number; batch_number: string } | null
}

interface Receive {
    id: number
    receive_number: string
    receive_date: string
    status: string
    notes: string | null
    purchase_order: {
        id: number
        order_number: string
        supplier: { id: number; name: string; code: string }
    }
    warehouse: { id: number; name: string }
    items: ReceiveItem[]
    received_by: { id: number; name: string } | null
}

const props = defineProps<{ receive: Receive }>()

const formatCurrency = (amount: string | number) => parseFloat(String(amount)).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })

const getStatusColor = (status: string) => ({
    draft: 'bg-slate-100 text-slate-700 ring-slate-400/20',
    completed: 'bg-emerald-50 text-emerald-700 ring-emerald-400/20',
    cancelled: 'bg-rose-50 text-rose-700 ring-rose-400/20',
})[status] || 'bg-slate-100 text-slate-700 ring-slate-400/20'

const totalValue = props.receive.items.reduce((sum, item) => sum + (parseFloat(item.quantity) * parseFloat(item.unit_cost)), 0)
</script>

<template>
    <AdminLayout>
        <Head :title="`GRN ${receive.receive_number}`" />

        <div class="w-full space-y-6 animate-fade-in">
            <!-- Glassmorphic Header Section -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Button :href="receivesIndex()" variant="outline" size="icon" as="Link" class="rounded-2xl border-slate-200 dark:border-slate-800 shadow-sm hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Button>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black   text-slate-400 mb-1">
                                <span>{{ __('Inventory Operations') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ receive.receive_number }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white font-mono">{{ receive.receive_number }}</h2>
                                <span :class="getStatusColor(receive.status)" class="px-2.5 py-0.5 rounded-full text-[10px] font-black   ring-1 ring-inset shadow-sm border border-transparent">
                                    {{ receive.status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex items-center bg-slate-100 dark:bg-slate-800 rounded-2xl px-4 py-2 border border-slate-200 dark:border-slate-700">
                            <span class="text-[10px] font-black   text-slate-400 me-3">{{ __('Linked PO') }}:</span>
                            <Link :href="showOrder.url({ order: receive.purchase_order.id })" class="text-xs font-black text-brand-600 hover:underline">
                                {{ receive.purchase_order.order_number }}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Operations Column -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Received Items Table -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden anim-fade-in-up">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black   text-slate-400 flex items-center">
                                <Box :size="16" class="me-3 text-emerald-500" /> {{ __('Receipt Items') }}
                            </h3>
                            <span class="text-[10px] font-bold bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700">
                                {{ receive.items.length }} {{ __('SKUs Logged') }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-800">
                                    <tr>
                                        <th class="px-8 py-4 text-left text-[10px] font-black   text-slate-400">{{ __('Product Content') }}</th>
                                        <th class="px-6 py-4 text-center text-[10px] font-black   text-slate-400">{{ __('Quantity') }}</th>
                                        <th class="px-6 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Unit Cost') }}</th>
                                        <th class="px-6 py-4 text-center text-[10px] font-black   text-slate-400">{{ __('Batch / Lot') }}</th>
                                        <th class="px-8 py-4 text-right text-[10px] font-black   text-slate-400">{{ __('Valuation') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                                    <tr v-for="item in receive.items" :key="item.id" class="group hover:bg-slate-50/50 dark:hover:bg-slate-900/30 transition-colors">
                                        <td class="px-8 py-5">
                                            <div class="font-bold text-slate-900 dark:text-white mb-0.5 tracking-tight group-hover:text-emerald-600 transition-colors">{{ item.product.name }}</div>
                                            <div class="text-[10px] font-black font-mono text-slate-400  tracking-tighter">{{ item.product.sku }}</div>
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <span class="font-black text-slate-900 dark:text-white text-lg">
                                                {{ Math.round(parseFloat(item.quantity)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 text-right font-bold text-slate-700 dark:text-slate-300">
                                            {{ formatCurrency(item.unit_cost) }}
                                        </td>
                                        <td class="px-6 py-5 text-center">
                                            <div v-if="item.batch" class="inline-flex items-center gap-2 px-3 py-1 bg-blue-50 dark:bg-blue-500/10 text-blue-600 border border-blue-100 dark:border-blue-500/20 rounded-xl text-[10px] font-black  ">
                                                <Hash :size="10" /> {{ item.batch.batch_number }}
                                            </div>
                                            <span v-else class="text-[10px] font-black text-slate-300  underline decoration-dotted">{{ __('No Batch') }}</span>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-slate-900 dark:text-white group-hover:text-emerald-600 transition-colors">
                                            {{ formatCurrency(parseFloat(item.quantity) * parseFloat(item.unit_cost)) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Operational Remarks -->
                    <div v-if="receive.notes" class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Operational Remarks') }}
                        </h3>
                        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium italic whitespace-pre-line">
                            {{ receive.notes }}
                        </div>
                    </div>
                </div>

                <!-- Strategic Sidebar Column -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- GRN Overview Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden group">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <ShieldCheck :size="12" class="me-2 text-emerald-500" /> {{ __('Audit Context') }}
                        </h3>

                        <div class="space-y-4">
                            <!-- Link to PO -->
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800 transition-all hover:bg-white dark:hover:bg-slate-800 hover:shadow-md group/po">
                                <div class="text-[10px] font-black   text-slate-400 mb-2 leading-none">{{ __('Origin Document') }}</div>
                                <div class="flex items-center justify-between">
                                    <Link :href="showOrder.url({ order: receive.purchase_order.id })" class="text-sm font-black text-slate-900 dark:text-white tracking-tight group-hover/po:text-brand-500">
                                        {{ receive.purchase_order.order_number }}
                                    </Link>
                                    <ChevronRight :size="14" class="text-slate-300 group-hover/po:translate-x-1 transition-transform" />
                                </div>
                            </div>

                            <!-- Supplier Info -->
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800">
                                <div class="text-[10px] font-black   text-slate-400 mb-2 leading-none">{{ __('Dispatching Entity') }}</div>
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 bg-white dark:bg-slate-800 rounded-xl flex items-center justify-center text-slate-400 border border-slate-100 dark:border-slate-700 shadow-sm">
                                        <Building2 :size="14" />
                                    </div>
                                    <div class="text-[11px] font-bold text-slate-700 dark:text-slate-300 leading-tight">
                                        {{ receive.purchase_order.supplier.name }}
                                        <div class="text-[9px] font-black text-slate-400 mt-0.5  tracking-tighter">{{ receive.purchase_order.supplier.code }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Warehouse Info -->
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800">
                                <div class="text-[10px] font-black   text-slate-400 mb-2 leading-none">{{ __('Storage Destination') }}</div>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-emerald-50 dark:bg-emerald-500/10 rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-100 dark:border-emerald-500/20 shadow-sm">
                                        <Warehouse :size="14" />
                                    </div>
                                    <div class="text-[11px] font-black text-slate-900 dark:text-white ">{{ receive.warehouse.name }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking & Chronology -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 flex items-center">
                            <Clock :size="12" class="me-2 text-brand-500" /> {{ __('Timing & Personnel') }}
                        </h3>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-800/50">
                                <span class="text-[10px] font-black text-slate-400  ">{{ __('Arrival Date') }}</span>
                                <span class="text-[11px] font-black text-slate-900 dark:text-white">{{ formatDate(receive.receive_date) }}</span>
                            </div>
                            <div v-if="receive.received_by" class="flex justify-between items-center bg-slate-50 dark:bg-slate-900/50 p-3 rounded-2xl border border-slate-100 dark:border-slate-800/50">
                                <span class="text-[10px] font-black text-slate-400  ">{{ __('Handled By') }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] font-black text-brand-600 truncate max-w-[100px]">{{ receive.received_by.name }}</span>
                                    <div class="w-5 h-5 rounded-full bg-brand-100 dark:bg-brand-500/20 flex items-center justify-center text-brand-600 text-[8px] font-black border border-brand-200 dark:border-brand-500/30">
                                        {{ receive.received_by.name.charAt(0) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Receipt Valuation Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm relative overflow-hidden group">
                        <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-emerald-500/5 blur-[40px] rounded-full group-hover:bg-emerald-500/10 transition-colors"></div>
                        <h3 class="text-[10px] font-black   text-slate-400 mb-6 relative z-10">{{ __('Receipt Valuation') }}</h3>

                        <div class="space-y-4 relative z-10">
                            <div class="bg-slate-900 dark:bg-white p-5 rounded-2.5xl shadow-xl shadow-slate-900/10 dark:shadow-white/5 group-hover:scale-[1.02] transition-transform overflow-hidden relative">
                                <div class="absolute right-0 top-0 p-4 opacity-5">
                                    <DollarSign :size="64" class="text-white dark:text-slate-900" />
                                </div>
                                <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none relative z-10">{{ __('Goods Value Total') }}</div>
                                <div class="text-2xl font-black text-white dark:text-slate-900 tracking-tight leading-none relative z-10">{{ formatCurrency(totalValue) }}</div>
                            </div>

                            <p class="text-[9px] font-bold text-slate-400 text-center   bg-slate-50 dark:bg-slate-900/50 py-2 rounded-xl border border-slate-100 dark:border-slate-800">
                                {{ Math.round(receive.items.reduce((sum, i) => sum + parseFloat(i.quantity), 0)) }} {{ __('Total Units Received') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
