<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, Warehouse } from 'lucide-vue-next';

const props = defineProps({
    warehouse: Object as PropType<any>,
    managers: Array as PropType<any[]>,
});

const form = useForm({
    name: props.warehouse?.name || '',
    code: props.warehouse?.code || '',
    address: props.warehouse?.address || '',
    city: props.warehouse?.city || '',
    country: props.warehouse?.country || '',
    phone: props.warehouse?.phone || '',
    email: props.warehouse?.email || '',
    manager_id: props.warehouse?.manager_id || '',
    is_default: props.warehouse?.is_default ?? false,
    status: props.warehouse?.status ?? true,
});

const submit = () => {
    form.put(route('admin.inventory.warehouses.update', props.warehouse.id));
};

const generateCode = () => {
    form.code = 'WH-' + Math.floor(1000 + Math.random() * 9000);
};
</script>

<template>
    <Head :title="__('Edit Warehouse')" />
    <AdminLayout>
        <div class="space-y-6 animate-fade-in max-w-3xl mx-auto">
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.inventory.warehouses.index')" class="hover:text-brand-500">{{ __('Warehouses') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('Edit') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Edit Warehouse') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Link :href="route('admin.inventory.warehouses.index')" class="flex-1 sm:flex-none px-4 py-2 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold text-sm text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800 transition-all text-center">{{ __('Cancel') }}</Link>
                        <button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none bg-brand-600 text-white px-4 py-2 rounded-2xl font-bold text-sm shadow-xl shadow-brand-600/20 hover:bg-brand-700 transition-all disabled:opacity-50">{{ form.processing ? __('Saving...') : __('Update Warehouse') }}</button>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                    <Warehouse :size="16" class="me-3 text-brand-500" /> {{ __('Warehouse Details') }}
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Warehouse Name') }} *</label>
                            <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Code') }}</label>
                            <div class="relative">
                                <input v-model="form.code" type="text" :placeholder="__('Auto-generated')" class="w-full pl-4 pr-20 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                                <button type="button" @click="generateCode" class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] font-bold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 bg-brand-50 dark:bg-brand-900/30 px-2 py-1 rounded-lg transition-colors">
                                    {{ __('Generate') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Address') }}</label>
                        <textarea v-model="form.address" rows="2" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 resize-none text-slate-900 dark:text-white"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('City') }}</label>
                            <input v-model="form.city" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Country') }}</label>
                            <input v-model="form.country" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Phone') }}</label>
                            <input v-model="form.phone" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Email') }}</label>
                            <input v-model="form.email" type="email" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Manager') }}</label>
                        <SearchableSelect
                            v-model="form.manager_id"
                            :options="managers"
                            :placeholder="__('No Manager')"
                            :error="form.errors.manager_id"
                        />
                    </div>

                    <div class="flex items-center gap-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" v-model="form.is_default" class="w-5 h-5 rounded text-brand-600">
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Default Warehouse') }}</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative inline-flex items-center">
                                <input type="checkbox" v-model="form.status" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </div>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Active') }}</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
