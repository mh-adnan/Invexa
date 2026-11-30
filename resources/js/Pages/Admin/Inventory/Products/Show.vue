<template>
    <Head :title="product.name" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <!-- Header Section -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Link :href="route('admin.inventory.products.index')" class="p-2 text-slate-500 hover:text-brand-500 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Link>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black   text-slate-400 mb-1">
                                <span>{{ __('Products') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ product.sku }}</span>
                            </div>
                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ product.name }}</h2>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Link :href="route('admin.inventory.products.edit', product.id)" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-2xl font-bold text-sm shadow-xl shadow-slate-900/10 hover:opacity-90 transition-all">
                            <Edit :size="16" />
                            {{ __('Edit Product') }}
                        </Link>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Image Gallery -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <Package :size="16" class="me-3 text-brand-500" /> {{ __('Media Gallery') }}
                        </h3>

                        <div v-if="product.images?.length" class="flex flex-wrap gap-6">
                            <div v-for="img in product.images" :key="img.id"
                                 class="relative aspect-square w-40 rounded-3xl overflow-hidden border-4 transition-all hover:scale-[1.02] cursor-pointer"
                                 :class="img.is_primary ? 'border-brand-500 shadow-lg shadow-brand-500/20' : 'border-slate-100 dark:border-slate-700 hover:border-slate-200 dark:hover:border-slate-600'">
                                <img :src="img.url" :alt="product.name" class="w-full h-full object-cover" />
                                <div v-if="img.is_primary" class="absolute top-2 left-2 bg-brand-500 text-white text-[8px] font-black  px-2 py-1 rounded-lg">
                                    {{ __('Primary') }}
                                </div>
                            </div>
                        </div>
                        <div v-else class="flex flex-col items-center justify-center py-12 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border-2 border-dashed border-slate-100 dark:border-slate-800">
                            <div class="w-16 h-16 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center shadow-sm mb-4">
                                <Package :size="24" class="text-slate-200 dark:text-slate-700" />
                            </div>
                            <p class="text-xs font-bold text-slate-400  ">{{ __('No Images Available') }}</p>
                        </div>
                    </div>

                    <!-- Details Card -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                        <h3 class="text-sm font-black   text-slate-400 mb-8 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Basic Information') }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-y-8 gap-x-12">
                            <div>
                                <label class="text-[10px] font-black   text-slate-400 block mb-2">{{ __('SKU Identifier') }}</label>
                                <div class="text-sm font-mono font-bold text-slate-900 dark:text-white bg-slate-50 dark:bg-slate-900/50 px-3 py-1.5 rounded-xl border border-slate-100 dark:border-slate-800 inline-block">
                                    {{ product.sku }}
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-black   text-slate-400 block mb-2">{{ __('Global Barcode') }}</label>
                                <div class="text-sm font-mono font-bold text-slate-900 dark:text-white">
                                    {{ product.barcode || '---' }}
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-black   text-slate-400 block mb-2">{{ __('Categorization') }}</label>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-brand-500 shadow-[0_0_8px_rgba(249,115,22,0.5)]"></span>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ product.category?.name || __('Uncategorized') }}</span>
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-black   text-slate-400 block mb-2">{{ __('Measurement Unit') }}</label>
                                <div class="text-sm font-bold text-slate-900 dark:text-white">{{ product.unit?.name || '---' }}</div>
                            </div>
                        </div>

                        <div v-if="product.description" class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-800/50">
                            <label class="text-[10px] font-black   text-slate-400 block mb-4">{{ __('Detailed Description') }}</label>
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 font-medium whitespace-pre-wrap">
                                {{ product.description }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-3 space-y-6">
                    <!-- Status Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm relative overflow-hidden group">
                        <div class="flex items-center justify-between relative z-10">
                            <span class="text-sm font-black   text-slate-400">{{ __('Availability') }}</span>
                            <span v-if="product.status" class="px-3 py-1 bg-emerald-500/10 text-emerald-600 text-[10px] font-black  rounded-full  ring-1 ring-emerald-500/20 shadow-sm">
                                {{ __('Active') }}
                            </span>
                            <span v-else class="px-3 py-1 bg-rose-500/10 text-rose-600 text-[10px] font-black  rounded-full  ring-1 ring-rose-500/20 shadow-sm">
                                {{ __('Inactive') }}
                            </span>
                        </div>
                    </div>

                    <!-- Pricing Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <CreditCard :size="14" class="me-3 text-brand-500" /> {{ __('Commercial Info') }}
                        </h3>
                        <div class="space-y-4">
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800">
                                <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Selling Price') }}</div>
                                <div class="text-2xl font-black text-brand-600 tracking-tight">${{ Number(product.selling_price).toFixed(2) }}</div>
                            </div>
                            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2.5xl border border-slate-100 dark:border-slate-800 group transition-all hover:border-slate-200">
                                <div class="text-[10px] font-black   text-slate-400 mb-1 leading-none">{{ __('Cost Acquisition') }}</div>
                                <div class="text-lg font-black text-slate-900 dark:text-white tracking-tight">${{ Number(product.cost_price).toFixed(2) }}</div>
                            </div>
                            <div v-if="product.tax" class="flex justify-between items-center px-4 pt-2">
                                <span class="text-[10px] font-black   text-slate-400">{{ __('Taxation') }}</span>
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-lg">{{ product.tax.name }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Levels Card -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <Clock :size="14" class="me-3 text-brand-500" /> {{ __('Inventory Guard') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center px-2">
                                <span class="text-xs font-bold text-slate-500">{{ __('Safety Stock') }}</span>
                                <span class="text-xs font-black text-slate-900 dark:text-white bg-slate-100 dark:bg-slate-700 w-8 h-8 flex items-center justify-center rounded-xl">{{ product.min_stock_level }}</span>
                            </div>
                            <div class="flex justify-between items-center px-2">
                                <span class="text-xs font-bold text-slate-500">{{ __('Reorder Trigger') }}</span>
                                <span class="text-xs font-black text-slate-900 dark:text-white bg-brand-500/10 text-brand-600 w-8 h-8 flex items-center justify-center rounded-xl">{{ product.reorder_level }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Configuration -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black   text-slate-400 mb-6 flex items-center">
                            <Box :size="14" class="me-3 text-brand-500" /> {{ __('Tracking System') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3 p-2 rounded-2xl transition-colors hover:bg-slate-50 dark:hover:bg-slate-900">
                                <span class="w-1.5 h-1.5 rounded-full ring-2 ring-emerald-500/20" :class="product.track_batch ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                <span class="text-[11px] font-bold tracking-tight" :class="product.track_batch ? 'text-slate-900 dark:text-white' : 'text-slate-400'">{{ __('Batch/Lot Number') }}</span>
                            </div>
                            <div class="flex items-center gap-3 p-2 rounded-2xl transition-colors hover:bg-slate-50 dark:hover:bg-slate-900">
                                <span class="w-1.5 h-1.5 rounded-full ring-2 ring-emerald-500/20" :class="product.track_serial ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                <span class="text-[11px] font-bold tracking-tight" :class="product.track_serial ? 'text-slate-900 dark:text-white' : 'text-slate-400'">{{ __('Serial Identification') }}</span>
                            </div>
                            <div class="flex items-center gap-3 p-2 rounded-2xl transition-colors hover:bg-slate-50 dark:hover:bg-slate-900">
                                <span class="w-1.5 h-1.5 rounded-full ring-2 ring-emerald-500/20" :class="product.track_expiry ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                <span class="text-[11px] font-bold tracking-tight" :class="product.track_expiry ? 'text-slate-900 dark:text-white' : 'text-slate-400'">{{ __('Expiry Monitoring') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, Package, ArrowLeft, Edit, CreditCard, Clock, Box, FileText } from 'lucide-vue-next';

const props = defineProps({
    product: Object as PropType<any>,
});
</script>
