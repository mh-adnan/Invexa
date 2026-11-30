<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, Percent } from 'lucide-vue-next';

const props = defineProps({
    taxConfig: Object as PropType<any>,
});

const form = useForm({
    name: props.taxConfig?.name || '',
    rate: props.taxConfig?.rate || 0,
    is_inclusive: props.taxConfig?.is_inclusive ?? false,
    status: props.taxConfig?.status ?? true,
});

const submit = () => {
    form.put(route('admin.inventory.tax-configs.update', props.taxConfig.id));
};
</script>

<template>
    <Head :title="__('Edit Tax')" />
    <AdminLayout>
        <div class="space-y-6 animate-fade-in max-w-3xl mx-auto">
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.inventory.tax-configs.index')" class="hover:text-brand-500">{{ __('Tax Configs') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('Edit') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Edit Tax Configuration') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Link :href="route('admin.inventory.tax-configs.index')" class="flex-1 sm:flex-none px-4 py-2 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold text-sm text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all text-center">{{ __('Cancel') }}</Link>
                        <button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none bg-brand-600 text-white px-4 py-2 rounded-2xl font-bold text-sm shadow-xl shadow-brand-600/20 hover:bg-brand-700 transition-all disabled:opacity-50">{{ form.processing ? __('Saving...') : __('Update Tax') }}</button>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                    <Percent :size="16" class="me-3 text-brand-500" /> {{ __('Tax Details') }}
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Tax Name') }} *</label>
                            <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Tax Rate (%)') }} *</label>
                            <input v-model="form.rate" type="number" step="0.01" min="0" max="100" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.rate" class="text-red-500 text-xs mt-1">{{ form.errors.rate }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.is_inclusive" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </label>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Tax Inclusive') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.status" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </label>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Active') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
