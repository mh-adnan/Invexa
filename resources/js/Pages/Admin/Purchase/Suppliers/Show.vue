<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as suppliersIndex, edit as editSupplier } from '@/actions/App/Http/Controllers/Admin/Purchase/SupplierController'
import { index as ordersIndex, show as showOrder } from '@/actions/App/Http/Controllers/Admin/Purchase/PurchaseOrderController'
import { ArrowLeft, Building2, Phone, Mail, MapPin, CreditCard, Clock, Edit, FileText, ChevronRight, UserSquare } from 'lucide-vue-next'
import { Button } from '@/Components/ui/button'

interface Order {
    id: number
    order_number: string
    status: string
    order_date: string
    total: string
    warehouse: { id: number; name: string }
}

interface Supplier {
    id: number
    name: string
    code: string
    email: string | null
    phone: string | null
    address: string | null
    city: string | null
    country: string | null
    tax_number: string | null
    contact_person: string | null
    contact_phone: string | null
    contact_email: string | null
    payment_terms: number
    credit_limit: string | null
    current_balance: string
    status: string
    notes: string | null
    image: string | null
    purchase_orders_count: number
}

const props = defineProps<{
    supplier: Supplier
    recentOrders: Order[]
}>()

const formatCurrency = (amount: string | null) => amount ? parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '-'
const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-700',
        pending: 'bg-yellow-100 text-yellow-700',
        approved: 'bg-blue-100 text-blue-700',
        partial: 'bg-purple-100 text-purple-700',
        completed: 'bg-green-100 text-green-700',
        cancelled: 'bg-red-100 text-red-700',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}
</script>

<template>
    <Head :title="supplier.name" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <!-- Header Section -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Button :href="suppliersIndex()" variant="outline" size="icon" as="Link" class="rounded-2xl border-slate-200 dark:border-slate-800 shadow-sm hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Button>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                                <span>{{ __('Suppliers') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ supplier.code }}</span>
                            </div>
                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ supplier.name }}</h2>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button :href="editSupplier({ supplier: supplier.id })" as="Link" class="flex-1 sm:flex-none">
                            <Edit :size="16" class="mr-2" />
                            {{ __('Edit Supplier') }}
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Content Row -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Stats Overview -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white dark:bg-slate-800 p-5 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between group hover:border-brand-500/30 transition-all duration-300">
                            <div class="flex justify-between items-start mb-4">
                                <div class="p-2.5 bg-brand-50 dark:bg-brand-500/10 rounded-2xl text-brand-600 dark:text-brand-400">
                                    <FileText :size="20" />
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Orders') }}</span>
                            </div>
                            <div>
                                <div class="text-2xl font-black text-slate-900 dark:text-white mb-1 tracking-tight">{{ supplier.purchase_orders_count }}</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ __('Lifetime Orders') }}</div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-800 p-5 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between group hover:border-blue-500/30 transition-all duration-300">
                            <div class="flex justify-between items-start mb-4">
                                <div class="p-2.5 bg-blue-50 dark:bg-blue-500/10 rounded-2xl text-blue-600 dark:text-blue-400">
                                    <Clock :size="20" />
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Terms') }}</span>
                            </div>
                            <div>
                                <div class="text-2xl font-black text-slate-900 dark:text-white mb-1 tracking-tight">{{ supplier.payment_terms }} {{ __('Days') }}</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ __('Standard Credit Cycle') }}</div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-800 p-5 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between group hover:border-emerald-500/30 transition-all duration-300">
                            <div class="flex justify-between items-start mb-4">
                                <div class="p-2.5 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl text-emerald-600 dark:text-emerald-400">
                                    <CreditCard :size="20" />
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Credit') }}</span>
                            </div>
                            <div>
                                <div class="text-2xl font-black text-slate-900 dark:text-white mb-1 tracking-tight">{{ formatCurrency(supplier.credit_limit) }}</div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ __('Credit Limit Cap') }}</div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-800 p-5 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm flex flex-col justify-between group hover:border-rose-500/30 transition-all duration-300">
                            <div class="flex justify-between items-start mb-4">
                                <div class="p-2.5 bg-rose-50 dark:bg-rose-500/10 rounded-2xl text-rose-600 dark:text-rose-400">
                                    <Building2 :size="20" />
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Balance') }}</span>
                            </div>
                            <div>
                                <div class="text-2xl font-black mb-1 tracking-tight" :class="parseFloat(supplier.current_balance) > 0 ? 'text-rose-600' : 'text-emerald-600'">
                                    {{ formatCurrency(supplier.current_balance) }}
                                </div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ __('Outstanding Balance') }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-slate-200/60 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50">
                            <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 flex items-center">
                                <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Recent Purchase Orders') }}
                            </h3>
                            <Link :href="ordersIndex() + '?supplier_id=' + supplier.id" class="text-[10px] font-bold bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:text-brand-500 transition-all">
                                {{ __('View All Activity') }}
                            </Link>
                        </div>

                        <div class="divide-y divide-slate-100 dark:divide-slate-800/50">
                            <div v-if="recentOrders.length > 0">
                                <Link v-for="order in recentOrders" :key="order.id" :href="showOrder({ order: order.id })" class="flex items-center justify-between px-8 py-5 hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors group">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 group-hover:bg-brand-50 dark:group-hover:bg-brand-500/10 group-hover:text-brand-500 transition-colors">
                                            <FileText :size="16" />
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors tracking-tight">{{ order.order_number }}</div>
                                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ formatDate(order.order_date) }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-6">
                                        <div class="text-right">
                                            <div class="text-sm font-black text-slate-900 dark:text-white">{{ formatCurrency(order.total) }}</div>
                                            <div :class="getStatusColor(order.status)" class="mt-1 text-[10px] font-black uppercase px-2 py-0.5 rounded-lg inline-block tracking-tighter">
                                                {{ order.status }}
                                            </div>
                                        </div>
                                        <ChevronRight :size="14" class="text-slate-300 dark:text-slate-600 group-hover:translate-x-1 transition-transform rtl:rotate-180" />
                                    </div>
                                </Link>
                            </div>
                            <div v-else class="px-8 py-12 text-center">
                                <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-200 dark:text-slate-800 border-2 border-dashed border-slate-100 dark:border-slate-800">
                                    <FileText :size="24" />
                                </div>
                                <p class="text-sm font-bold text-slate-400 capitalize">{{ __('No orders recorded yet') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div v-if="supplier.notes" class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Notes & Remarks') }}
                        </h3>
                        <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium italic">
                            {{ supplier.notes }}
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Profile Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm relative overflow-hidden group">
                        <!-- Background Glow -->
                        <div class="absolute -top-20 -right-20 w-40 h-40 bg-brand-500/5 blur-[60px] rounded-full group-hover:bg-brand-500/10 transition-colors"></div>

                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Overview') }}</h3>

                        <div class="flex flex-col items-center mb-6">
                            <div class="w-32 h-32 rounded-full border-4 border-slate-100 dark:border-slate-700 shadow-xl overflow-hidden mb-4 p-1 bg-white dark:bg-slate-900">
                                <img v-if="supplier.image" :src="`/storage/${supplier.image}`" class="w-full h-full object-cover rounded-full" />
                                <div v-else class="w-full h-full bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center text-slate-300 dark:text-slate-700 leading-none">
                                    <Building2 :size="48" />
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="mb-2">
                                    <span :class="supplier.status === 'active' ? 'bg-emerald-500/10 text-emerald-600' : 'bg-rose-500/10 text-rose-600'"
                                          class="px-3 py-1 text-[10px] font-black uppercase rounded-full tracking-widest">
                                        {{ supplier.status }}
                                    </span>
                                </div>
                                <h4 class="text-lg font-black text-slate-900 dark:text-white tracking-tight leading-tight px-4">{{ supplier.name }}</h4>
                            </div>
                        </div>

                        <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                            <div v-if="supplier.tax_number" class="flex justify-between items-center text-[11px] font-bold">
                                <span class="text-slate-400 uppercase">{{ __('Tax ID') }}</span>
                                <span class="text-slate-900 dark:text-white">{{ supplier.tax_number }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <MapPin :size="14" class="me-3 text-brand-500" /> {{ __('Location') }}
                        </h3>

                        <div class="space-y-6">
                            <div v-if="supplier.address" class="flex gap-4">
                                <div class="mt-px flex-shrink-0">
                                    <MapPin :size="16" class="text-slate-400" />
                                </div>
                                <div>
                                    <div class="text-xs font-black text-slate-900 dark:text-white leading-tight mb-0.5 tracking-tight">{{ supplier.address }}</div>
                                    <div class="text-[10px] font-bold text-slate-500">{{ supplier.city }}{{ supplier.country ? `, ${supplier.country}` : '' }}</div>
                                </div>
                            </div>

                            <div v-if="supplier.email" class="flex items-center gap-4">
                                <Mail :size="16" class="text-slate-400" />
                                <span class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ supplier.email }}</span>
                            </div>

                            <div v-if="supplier.phone" class="flex items-center gap-4">
                                <Phone :size="16" class="text-slate-400" />
                                <span class="text-xs font-bold text-slate-900 dark:text-white">{{ supplier.phone }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Person Card -->
                    <div v-if="supplier.contact_person" class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <UserSquare :size="14" class="me-3 text-brand-500" /> {{ __('Primary Contact') }}
                        </h3>

                        <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-2.5xl border border-slate-100 dark:border-slate-800">
                            <div class="mb-4">
                                <div class="text-sm font-black text-slate-900 dark:text-white tracking-tight leading-tight">{{ supplier.contact_person }}</div>
                                <div class="text-[9px] font-black uppercase text-slate-400 tracking-wider shadow-inner">{{ __('Relationship Manager') }}</div>
                            </div>

                            <div class="space-y-3">
                                <div v-if="supplier.contact_phone" class="flex items-center gap-3">
                                    <Phone :size="12" class="text-slate-400" />
                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">{{ supplier.contact_phone }}</span>
                                </div>
                                <div v-if="supplier.contact_email" class="flex items-center gap-3">
                                    <Mail :size="12" class="text-slate-400" />
                                    <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 truncate">{{ supplier.contact_email }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
