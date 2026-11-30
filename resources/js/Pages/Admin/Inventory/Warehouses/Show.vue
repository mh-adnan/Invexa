<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, Warehouse, ArrowLeft, Edit, MapPin, Phone, Mail, User, Star } from 'lucide-vue-next';

const props = defineProps({
    warehouse: Object as PropType<any>,
});
</script>

<template>
    <Head :title="warehouse.name" />
    <AdminLayout>
        <div class="space-y-6 animate-fade-in max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 border-b border-slate-200 dark:border-slate-800 pb-6">
                <div>
                    <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">
                        <Link :href="route('admin.inventory.warehouses.index')" class="hover:text-brand-500">{{ __('Warehouses') }}</Link>
                        <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                        <span class="text-brand-500">{{ warehouse.name }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ warehouse.name }}</h2>
                        <span v-if="warehouse.is_default" class="px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 text-xs font-bold flex items-center gap-1">
                            <Star :size="12" /> {{ __('Default') }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <Link :href="route('admin.inventory.warehouses.index')" class="flex-1 sm:flex-none px-4 py-2 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold text-sm text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all text-center flex items-center gap-2">
                        <ArrowLeft :size="16" /> {{ __('Back') }}
                    </Link>
                    <Link :href="route('admin.inventory.warehouses.edit', warehouse.id)" class="flex-1 sm:flex-none bg-brand-600 text-white px-4 py-2 rounded-2xl font-bold text-sm shadow-xl shadow-brand-600/20 hover:bg-brand-700 transition-all flex items-center gap-2">
                        <Edit :size="16" /> {{ __('Edit') }}
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                        <Warehouse :size="16" class="me-3 text-brand-500" /> {{ __('Warehouse Info') }}
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">{{ __('Code') }}</span>
                            <span class="text-sm font-mono font-bold text-slate-900 dark:text-white">{{ warehouse.code }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">{{ __('Status') }}</span>
                            <span v-if="warehouse.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 text-xs font-bold">{{ __('Active') }}</span>
                            <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Inactive') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-500">{{ __('Locations') }}</span>
                            <span class="text-sm font-bold text-brand-600">{{ warehouse.locations_count || 0 }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                        <MapPin :size="16" class="me-3 text-brand-500" /> {{ __('Location & Contact') }}
                    </h3>
                    <div class="space-y-4">
                        <div v-if="warehouse.address">
                            <p class="text-xs font-bold text-slate-400 uppercase mb-1">{{ __('Address') }}</p>
                            <p class="text-sm text-slate-900 dark:text-white">{{ warehouse.address }}</p>
                        </div>
                        <div class="flex gap-4">
                            <div v-if="warehouse.city">
                                <p class="text-xs font-bold text-slate-400 uppercase mb-1">{{ __('City') }}</p>
                                <p class="text-sm text-slate-900 dark:text-white">{{ warehouse.city }}</p>
                            </div>
                            <div v-if="warehouse.country">
                                <p class="text-xs font-bold text-slate-400 uppercase mb-1">{{ __('Country') }}</p>
                                <p class="text-sm text-slate-900 dark:text-white">{{ warehouse.country }}</p>
                            </div>
                        </div>
                        <div v-if="warehouse.phone" class="flex items-center gap-2">
                            <Phone :size="14" class="text-slate-400" />
                            <span class="text-sm text-slate-900 dark:text-white">{{ warehouse.phone }}</span>
                        </div>
                        <div v-if="warehouse.email" class="flex items-center gap-2">
                            <Mail :size="14" class="text-slate-400" />
                            <span class="text-sm text-slate-900 dark:text-white">{{ warehouse.email }}</span>
                        </div>
                    </div>
                </div>

                <div v-if="warehouse.manager" class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                        <User :size="16" class="me-3 text-brand-500" /> {{ __('Manager') }}
                    </h3>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-brand-100 dark:bg-brand-500/20 text-brand-600 flex items-center justify-center font-bold text-lg">
                            {{ warehouse.manager.name?.charAt(0) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ warehouse.manager.name }}</p>
                            <p class="text-xs text-slate-400">{{ warehouse.manager.email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Locations -->
                <div v-if="warehouse.locations?.length" class="lg:col-span-2 bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Storage Locations') }}</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div v-for="loc in warehouse.locations" :key="loc.id" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800">
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ loc.name }}</p>
                            <p class="text-xs text-slate-400">{{ loc.full_location }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
