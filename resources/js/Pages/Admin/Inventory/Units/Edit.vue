<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, Ruler } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button';

const props = defineProps({
    unit: Object as PropType<any>,
});

const form = useForm({
    name: props.unit?.name || '',
    short_name: props.unit?.short_name || '',
    is_base_unit: props.unit?.is_base_unit ?? false,
    status: props.unit?.status ?? true,
});

const submit = () => {
    form.put(route('admin.inventory.units.update', props.unit.id));
};
</script>

<template>
    <Head :title="__('Edit Unit')" />
    <AdminLayout>
        <div class="space-y-6 animate-fade-in max-w-3xl mx-auto">
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.inventory.units.index')" class="hover:text-brand-500">{{ __('Units') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('Edit') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Edit Unit') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button :href="route('admin.inventory.units.index')" variant="outline" as="Link" class="flex-1 sm:flex-none">{{ __('Cancel') }}</Button>
                        <Button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none" :class="{ 'opacity-50': form.processing }">
                             {{ form.processing ? __('Saving...') : __('Update Unit') }}
                        </Button>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                    <Ruler :size="16" class="me-3 text-brand-500" /> {{ __('Unit Details') }}
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Unit Name') }} *</label>
                            <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Short Name') }} *</label>
                            <input v-model="form.short_name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.short_name" class="text-red-500 text-xs mt-1">{{ form.errors.short_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.is_base_unit" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </label>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Base Unit') }}</span>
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
