<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PropType, ref } from 'vue';
import { PlusCircle, Ruler, Trash2, Search, Edit } from 'lucide-vue-next';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import Pagination from '@/Components/Common/Pagination.vue';
import { Button } from '@/Components/ui/button';

defineProps({
    units: Object as PropType<any>,
    filters: Object as PropType<any>,
    can: Object as PropType<any>,
});

const search = ref('');
const doSearch = () => {
    router.get(route('admin.inventory.units.index'), { search: search.value }, { preserveState: true });
};

const showDeleteModal = ref(false);
const unitToDelete = ref<any>(null);
const processingDelete = ref(false);

const confirmDelete = (unit: any) => {
    unitToDelete.value = unit;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (!unitToDelete.value) return;
    processingDelete.value = true;
    router.delete(route('admin.inventory.units.destroy', unitToDelete.value.id), {
        onSuccess: () => { showDeleteModal.value = false; unitToDelete.value = null; },
        onFinish: () => { processingDelete.value = false; }
    });
};
</script>

<template>
    <Head :title="__('Units of Measurement')" />
    <AdminLayout>
        <div class="space-y-8 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Units of Measurement') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Define units for product quantities.') }}</p>
                </div>
                <Button v-if="can.manage" :href="route('admin.inventory.units.create')" as="Link">
                    <PlusCircle :size="18" class="me-2" /> {{ __('Add Unit') }}
                </Button>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4">
                <div class="flex gap-4">
                    <div class="flex-1 relative">
                        <Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                        <input v-model="search" @keyup.enter="doSearch" type="text" :placeholder="__('Search units...')" class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">#</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Name') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Short Name') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Products') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Status') }}</th>
                            <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="(unit, index) in units.data" :key="unit.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500">{{ index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 flex items-center justify-center">
                                        <Ruler :size="18" />
                                    </div>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ unit.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-600 dark:text-slate-400">{{ unit.short_name }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-brand-600">{{ unit.products_count || 0 }}</td>
                            <td class="px-6 py-4">
                                <span v-if="unit.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold">{{ __('Active') }}</span>
                                <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Inactive') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Button v-if="can.manage" :href="route('admin.inventory.units.edit', unit.id)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-white" as="Link" :title="__('Edit')"><Edit :size="16" /></Button>
                                    <Button v-if="can.manage" @click="confirmDelete(unit)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white" :title="__('Delete')"><Trash2 :size="16" /></Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!units.data?.length">
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">{{ __('No units found.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="units.links" />
        </div>

        <ConfirmationModal :show="showDeleteModal" :title="__('Delete Unit?')" :message="__('Are you sure you want to delete this unit?')" :confirmText="__('Yes, Delete')" :cancelText="__('Cancel')" type="danger" :processing="processingDelete" @close="showDeleteModal = false" @confirm="handleDelete" />
    </AdminLayout>
</template>
