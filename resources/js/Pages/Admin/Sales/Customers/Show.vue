<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as customersIndex, edit as editCustomer } from '@/actions/App/Http/Controllers/Admin/Sales/CustomerController'
import {
    ArrowLeft, Edit3, User, Mail, Phone, MapPin,
    CreditCard, Tag, FileText, ChevronRight, LayoutGrid,
    Calendar, ShoppingCart, TrendingUp, DollarSign, Clock,
    BadgeCheck, Globe, Building2, ExternalLink
} from 'lucide-vue-next'

const props = defineProps<{
    customer: any
}>()

const formatCurrency = (amount: string | number) => {
    const numericAmount = typeof amount === 'string' ? parseFloat(amount) : amount
    return numericAmount.toLocaleString('en-US', { style: 'currency', currency: 'USD' })
}

const formatDate = (date: string) => {
    if (!date) return 'N/A'
    return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
}

const getStatusColor = (status: string) => {
    switch (status?.toLowerCase()) {
        case 'active': return 'bg-emerald-50 text-emerald-600 ring-emerald-600/20'
        case 'inactive': return 'bg-slate-50 text-slate-600 ring-slate-600/20'
        default: return 'bg-slate-50 text-slate-600 ring-slate-600/20'
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="customer.name" />

        <div class="w-full space-y-6 animate-fade-in">
            <!-- Glassmorphic Header -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Link :href="customersIndex()" class="p-2 text-slate-500 hover:text-brand-500 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Link>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 shadow-sm">
                                <img v-if="customer.image" :src="`/storage/${customer.image}`" class="w-full h-full object-cover" />
                                <div v-else class="w-full h-full flex items-center justify-center text-slate-400">
                                    <Building2 :size="24" stroke-width="1.5" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                                    <span>{{ __('Client Directory') }}</span>
                                    <ChevronRight :size="8" class="opacity-40" />
                                    <span class="text-brand-500">{{ customer.code }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ customer.name }}</h2>
                                    <span :class="getStatusColor(customer.status)" class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest ring-1 ring-inset shadow-sm border border-transparent">
                                        {{ customer.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Link :href="editCustomer({ customer: customer.id })"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl transition-all shadow-lg shadow-brand-500/20 active:scale-95 group">
                            <Edit3 :size="18" class="group-hover:rotate-12 transition-transform" />
                            <span class="text-sm font-bold">{{ __('Modify Portfolio') }}</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-brand-50 dark:bg-brand-500/10 rounded-2xl text-brand-600">
                            <ShoppingCart :size="24" />
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Total Engagements') }}</p>
                            <h4 class="text-2xl font-black text-slate-900 dark:text-white">{{ customer.orders_count || 0 }}</h4>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex -space-x-2">
                            <div v-for="i in 3" :key="i" class="w-6 h-6 rounded-full border-2 border-white dark:border-slate-800 bg-slate-100 dark:bg-slate-700"></div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400">Lifetime History</span>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-75">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl text-emerald-600">
                            <TrendingUp :size="24" />
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Revenue Contribution') }}</p>
                            <h4 class="text-2xl font-black text-slate-900 dark:text-white">{{ formatCurrency(customer.total_spent || 0) }}</h4>
                        </div>
                    </div>
                    <div class="h-1.5 w-full bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: 65%"></div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-150">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-amber-50 dark:bg-amber-500/10 rounded-2xl text-amber-600">
                            <Clock :size="24" />
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Outstanding Debt') }}</p>
                            <h4 class="text-2xl font-black text-slate-900 dark:text-white">{{ formatCurrency(customer.balance || 0) }}</h4>
                        </div>
                    </div>
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest flex items-center gap-1">
                        <Activity :size="10" /> At Risk Exposure
                    </p>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-200">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 bg-slate-50 dark:bg-slate-500/10 rounded-2xl text-slate-600">
                            <BadgeCheck :size="24" />
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Credit Ranking') }}</p>
                            <h4 class="text-2xl font-black text-slate-900 dark:text-white">{{ customer.payment_terms }} Days</h4>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div v-for="i in 5" :key="i" class="w-2 H-2 rounded-full" :class="i <= 4 ? 'bg-brand-500' : 'bg-slate-200'"></div>
                        <span class="text-[10px] font-bold text-slate-400">Tier A Supplier</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Activity -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Recent Transactions -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden anim-fade-in-up">
                        <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 flex items-center">
                                <DollarSign :size="16" class="me-3 text-brand-500" /> {{ __('Revenue History') }}
                            </h3>
                            <button class="text-[10px] font-black uppercase tracking-widest text-brand-600 hover:text-brand-700 transition-colors flex items-center gap-1 group">
                                {{ __('Explore All') }} <ChevronRight :size="12" class="group-hover:translate-x-1 transition-transform" />
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Reference') }}</th>
                                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Timeline') }}</th>
                                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Status') }}</th>
                                        <th class="px-8 py-4 text-right text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Contract Value') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                                    <tr v-if="!customer.recent_orders?.length">
                                        <td colspan="4" class="px-8 py-10 text-center">
                                            <div class="flex flex-col items-center gap-3">
                                                <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-full text-slate-300">
                                                    <ShoppingCart :size="32" stroke-width="1.5" />
                                                </div>
                                                <p class="text-sm font-bold text-slate-400">No transaction records found in the current cycle</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-for="order in customer.recent_orders" :key="order.id" class="group hover:bg-slate-50/80 dark:hover:bg-slate-900/50 transition-all duration-200">
                                        <td class="px-8 py-5">
                                            <div class="font-mono font-bold text-slate-900 dark:text-white group-hover:text-brand-600 transition-colors">{{ order.order_number }}</div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="text-xs font-bold text-slate-500 dark:text-slate-400 flex items-center gap-2">
                                                <Calendar :size="12" /> {{ formatDate(order.order_date) }}
                                            </div>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-lg text-[9px] font-black uppercase tracking-widest border border-slate-200 dark:border-slate-700">
                                                {{ order.status }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-right font-black text-slate-900 dark:text-white">
                                            {{ formatCurrency(order.total) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Internal Intelligence -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-100">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Internal Intelligence') }}
                        </h3>
                        <div class="bg-slate-50 dark:bg-slate-900/50 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 italic text-slate-600 dark:text-slate-400 text-sm leading-relaxed font-medium">
                            {{ customer.notes || 'No strategic observations documented for this client.' }}
                        </div>
                    </div>
                </div>

                <!-- Strategic Sidebar -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Contact Matrix -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <Phone :size="12" class="me-2 text-brand-500" /> {{ __('Communication Matrix') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 group hover:border-brand-500/30 transition-all">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-2">{{ __('Mailbox') }}</p>
                                <div class="flex items-center gap-3">
                                    <Mail :size="14" class="text-slate-400 group-hover:text-brand-500 transition-colors" />
                                    <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ customer.email || 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 group hover:border-brand-500/30 transition-all">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-2">{{ __('Direct Line') }}</p>
                                <div class="flex items-center gap-3">
                                    <Phone :size="14" class="text-slate-400 group-hover:text-brand-500 transition-colors" />
                                    <span class="text-xs font-bold text-slate-900 dark:text-white">{{ customer.phone || 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-800 group hover:border-brand-500/30 transition-all">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-2">{{ __('Business Nexus') }}</p>
                                <div class="flex items-start gap-3">
                                    <MapPin :size="14" class="mt-0.5 text-slate-400 group-hover:text-brand-500 transition-colors" />
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white leading-tight mb-1">{{ customer.billing_address || 'Unspecified location' }}</span>
                                        <span v-if="customer.city" class="text-[9px] font-black uppercase text-slate-400 flex items-center gap-1">
                                            <Globe :size="8" /> {{ customer.city }}, {{ customer.country }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Liaison -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-75">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <LayoutGrid :size="12" class="me-2 text-brand-500" /> {{ __('Primary Liaison') }}
                        </h3>
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-600 font-black text-xs">
                                {{ customer.contact_person?.[0] || '?' }}
                            </div>
                            <div>
                                <h5 class="text-xs font-black text-slate-900 dark:text-white">{{ customer.contact_person || 'No Lead Contact' }}</h5>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Client Success Lead</p>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-bold text-slate-400 uppercase tracking-tighter">Line</span>
                                <span class="font-black text-slate-900 dark:text-white">{{ customer.contact_phone || 'N/A' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-bold text-slate-400 uppercase tracking-tighter">E-Address</span>
                                <span class="font-black text-slate-900 dark:text-white truncate max-w-[120px]">{{ customer.contact_email || 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Portfolio -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-150">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <CreditCard :size="12" class="me-2 text-emerald-500" /> {{ __('Financial Portfolio') }}
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Exposure Threshold</span>
                                <span class="text-xs font-black text-slate-900 dark:text-white">{{ formatCurrency(customer.credit_limit || 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Settlement Window</span>
                                <span class="text-xs font-black text-slate-900 dark:text-white">{{ customer.payment_terms }} Days</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Tax Identity</span>
                                <span class="text-xs font-mono font-black text-slate-900 dark:text-white">{{ customer.tax_number || 'UNREG' }}</span>
                            </div>
                        </div>
                        <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                            <div class="flex items-center justify-between group cursor-pointer">
                                <div class="flex items-center gap-2">
                                    <Tag :size="12" class="text-slate-400" />
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-hover:text-brand-500 transition-colors">Client Segment</span>
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-brand-600 bg-brand-50 dark:bg-brand-500/10 px-2 py-0.5 rounded-md">{{ customer.customer_type }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
