<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { PropType } from 'vue';
import { ChevronRight, FolderTree } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button';
import SearchableSelect from '@/Components/Common/SearchableSelect.vue';

const props = defineProps({
    category: Object as PropType<any>,
    parentCategories: Array as PropType<any[]>,
});

const form = useForm({
    name: props.category?.name || '',
    slug: props.category?.slug || '',
    parent_id: props.category?.parent_id || '',
    description: props.category?.description || '',
    status: props.category?.status ?? true,
    sort_order: props.category?.sort_order || 0,
});

const submit = () => {
    form.put(route('admin.inventory.categories.update', props.category.id));
};

import { watch } from 'vue';
import { kebabCase } from 'lodash';

// Auto-generate slug from name
watch(() => form.name, (val) => {
    // In edit mode, we only auto-update if the slug is empty
    if (!form.slug) {
         form.slug = kebabCase(val);
    }
});
</script>

<template>
    <Head :title="__('Edit Category')" />

    <AdminLayout>
        <div class="space-y-6 animate-fade-in max-w-3xl mx-auto">
            <!-- Header -->
            <!-- Header -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.inventory.categories.index')" class="hover:text-brand-500">{{ __('Categories') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('Edit') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Edit Category') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button :href="route('admin.inventory.categories.index')" variant="outline" as="Link" class="flex-1 sm:flex-none">{{ __('Cancel') }}</Button>
                        <Button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none" :class="{ 'opacity-50': form.processing }">
                             {{ form.processing ? __('Saving...') : __('Update Category') }}
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                    <FolderTree :size="16" class="me-3 text-brand-500" /> {{ __('Category Details') }}
                </h3>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Category Name') }} *</label>
                            <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Slug') }}</label>
                            <input v-model="form.slug" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                            <p v-if="form.errors.slug" class="text-red-500 text-xs mt-1">{{ form.errors.slug }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Parent Category') }}</label>
                            <SearchableSelect
                                v-model="form.parent_id"
                                :options="parentCategories"
                                :placeholder="__('No Parent (Root Category)')"
                                :error="form.errors.parent_id"
                            />
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Sort Order') }}</label>
                            <input v-model="form.sort_order" type="number" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Description') }}</label>
                        <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 resize-none text-slate-900 dark:text-white"></textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" v-model="form.status" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-brand-300 dark:peer-focus:ring-brand-800 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-brand-600"></div>
                        </label>
                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Active') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
