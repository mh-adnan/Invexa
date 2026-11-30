<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PropType, ref } from 'vue';
import { PlusCircle, Percent, Trash2, Search, Edit } from 'lucide-vue-next';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import Pagination from '@/Components/Common/Pagination.vue';

defineProps({
    taxConfigs: Object as PropType<any>,
    can: Object as PropType<any>,
});

const search = ref('');
const doSearch = () => {
    router.get(route('admin.inventory.tax-configs.index'), { search: search.value }, { preserveState: true });
};

const showDeleteModal = ref(false);
const taxToDelete = ref<any>(null);
const processingDelete = ref(false);

const confirmDelete = (tax: any) => {
    taxToDelete.value = tax;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (!taxToDelete.value) return;
    processingDelete.value = true;
    router.delete(route('admin.inventory.tax-configs.destroy', taxToDelete.value.id), {
        onSuccess: () => { showDeleteModal.value = false; taxToDelete.value = null; },
        onFinish: () => { processingDelete.value = false; }
    });
};
</script>

<template>
    <Head :title="__('Tax Configurations')" />
    <AdminLayout>
        <div class="space-y-8 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Tax Configurations') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Configure tax rates for products.') }}</p>
                </div>
                <Link v-if="can.manage" :href="route('admin.inventory.tax-configs.create')" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-2xl font-bold text-sm shadow-xl shadow-brand-600/20 flex items-center transition-all active:scale-95">
                    <PlusCircle :size="18" class="me-2" /> {{ __('Add Tax') }}
                </Link>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4">
                <div class="flex-1 relative">
                    <Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input v-model="search" @keyup.enter="doSearch" type="text" :placeholder="__('Search taxes...')" class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">#</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Name') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Rate') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Type') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Products') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Status') }}</th>
                            <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="(tax, index) in taxConfigs.data" :key="tax.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-slate-500">{{ index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-600 flex items-center justify-center">
                                        <Percent :size="18" />
                                    </div>
                                    <span class="text-sm font-bold text-slate-900 dark:text-white">{{ tax.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-brand-600">{{ tax.rate }}%</td>
                            <td class="px-6 py-4">
                                <span v-if="tax.is_inclusive" class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 text-xs font-bold">{{ __('Inclusive') }}</span>
                                <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Exclusive') }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-brand-600">{{ tax.products_count || 0 }}</td>
                            <td class="px-6 py-4">
                                <span v-if="tax.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 text-xs font-bold">{{ __('Active') }}</span>
                                <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Inactive') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link v-if="can.manage" :href="route('admin.inventory.tax-configs.edit', tax.id)" class="w-8 h-8 rounded-xl flex items-center justify-center bg-brand-50 dark:bg-brand-500/10 text-brand-600 hover:bg-brand-600 hover:text-white transition-all" :title="__('Edit')"><Edit :size="16" /></Link>
                                    <button v-if="can.manage" @click="confirmDelete(tax)" class="w-8 h-8 rounded-xl flex items-center justify-center bg-red-50 dark:bg-red-500/10 text-red-600 hover:bg-red-600 hover:text-white transition-all" :title="__('Delete')"><Trash2 :size="16" /></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!taxConfigs.data?.length">
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">{{ __('No tax configurations found.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="taxConfigs.links" />
        </div>

        <ConfirmationModal :show="showDeleteModal" :title="__('Delete Tax?')" :message="__('Are you sure you want to delete this tax configuration?')" :confirmText="__('Yes, Delete')" :cancelText="__('Cancel')" type="danger" :processing="processingDelete" @close="showDeleteModal = false" @confirm="handleDelete" />
    </AdminLayout>
</template>
