<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PropType, ref } from 'vue';
import { PlusCircle, FolderTree, MoreVertical, Trash2, ArrowRight, Plus, Search, Edit } from 'lucide-vue-next';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import Pagination from '@/Components/Common/Pagination.vue';
import { Button } from '@/Components/ui/button';

defineProps({
    categories: Object as PropType<any>,
    filters: Object as PropType<any>,
    can: Object as PropType<any>,
});

const search = ref('');

const doSearch = () => {
    router.get(route('admin.inventory.categories.index'), { search: search.value }, { preserveState: true });
};

const showDeleteModal = ref(false);
const categoryToDelete = ref<any>(null);
const processingDelete = ref(false);

const confirmDelete = (category: any) => {
    categoryToDelete.value = category;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (!categoryToDelete.value) return;

    processingDelete.value = true;
    router.delete(route('admin.inventory.categories.destroy', categoryToDelete.value.id), {
        onSuccess: () => {
            showDeleteModal.value = false;
            categoryToDelete.value = null;
        },
        onFinish: () => {
            processingDelete.value = false;
        }
    });
};
</script>

<template>
    <Head :title="__('Categories')" />

    <AdminLayout>
        <div class="space-y-8 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Product Categories') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Organize products into categories and sub-categories.') }}</p>
                </div>
                <Button v-if="can.manage" :href="route('admin.inventory.categories.create')" as="Link">
                    <PlusCircle :size="18" class="me-2" /> {{ __('Add Category') }}
                </Button>
            </div>

            <!-- Search -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4">
                <div class="flex gap-4">
                    <div class="flex-1 relative">
                        <Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                        <input v-model="search" @keyup.enter="doSearch" type="text" :placeholder="__('Search categories...')" class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                    </div>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">#</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Name') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Parent') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Products') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Status') }}</th>
                            <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="(category, index) in categories.data" :key="category.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500">{{ index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-brand-50 dark:bg-brand-500/10 text-brand-600 flex items-center justify-center">
                                        <FolderTree :size="18" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ category.name }}</p>
                                        <p class="text-xs text-slate-400">{{ category.slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ category.parent?.name || '-' }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-brand-600">{{ category.products_count || 0 }}</td>
                            <td class="px-6 py-4">
                                <span v-if="category.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold">{{ __('Active') }}</span>
                                <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Inactive') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Button v-if="can.manage" :href="route('admin.inventory.categories.edit', category.id)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-white" as="Link" :title="__('Edit')"><Edit :size="16" /></Button>
                                    <Button v-if="can.manage" @click="confirmDelete(category)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white" :title="__('Delete')"><Trash2 :size="16" /></Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!categories.data?.length">
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">{{ __('No categories found.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <Pagination :links="categories.links" />
        </div>

        <ConfirmationModal
            :show="showDeleteModal"
            :title="__('Delete Category?')"
            :message="__('Are you sure you want to delete this category? This action cannot be undone.')"
            :confirmText="__('Yes, Delete')"
            :cancelText="__('Cancel')"
            type="danger"
            :processing="processingDelete"
            @close="showDeleteModal = false"
            @confirm="handleDelete"
        />
    </AdminLayout>
</template>
