<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PropType, ref } from 'vue';
import { PlusCircle, Warehouse, Trash2, Search, Star, MapPin, Eye, Edit } from 'lucide-vue-next';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import Pagination from '@/Components/Common/Pagination.vue';
import { Button } from '@/Components/ui/button';

defineProps({
    warehouses: Object as PropType<any>,
    can: Object as PropType<any>,
});

const search = ref('');
const doSearch = () => {
    router.get(route('admin.inventory.warehouses.index'), { search: search.value }, { preserveState: true });
};

const showDeleteModal = ref(false);
const warehouseToDelete = ref<any>(null);
const processingDelete = ref(false);

const confirmDelete = (warehouse: any) => {
    warehouseToDelete.value = warehouse;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (!warehouseToDelete.value) return;
    processingDelete.value = true;
    router.delete(route('admin.inventory.warehouses.destroy', warehouseToDelete.value.id), {
        onSuccess: () => { showDeleteModal.value = false; warehouseToDelete.value = null; },
        onFinish: () => { processingDelete.value = false; }
    });
};

const setDefault = (warehouse: any) => {
    router.post(route('admin.inventory.warehouses.default', warehouse.id));
};
</script>

<template>
    <Head :title="__('Warehouses')" />
    <AdminLayout>
        <div class="space-y-8 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Warehouses') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Manage warehouse locations and storage.') }}</p>
                </div>
                <Button v-if="can.manage" :href="route('admin.inventory.warehouses.create')" as="Link">
                    <PlusCircle :size="18" class="me-2" /> {{ __('Add Warehouse') }}
                </Button>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4">
                <div class="flex-1 relative">
                    <Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input v-model="search" @keyup.enter="doSearch" type="text" :placeholder="__('Search warehouses...')" class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="warehouse in warehouses.data" :key="warehouse.id" class="group bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 p-5">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 flex items-center justify-center">
                            <Warehouse :size="20" />
                        </div>
                        <div class="flex items-center gap-2">
                            <span v-if="warehouse.is_default" class="px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-600 text-[9px] font-bold uppercase flex items-center gap-1">
                                <Star :size="10" /> {{ __('Default') }}
                            </span>
                            <span v-if="warehouse.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 text-[9px] font-bold uppercase">{{ __('Active') }}</span>
                            <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-[9px] font-bold uppercase">{{ __('Inactive') }}</span>
                        </div>
                    </div>

                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">{{ warehouse.name }}</h3>
                    <p class="text-xs text-slate-400 font-mono mb-3">{{ warehouse.code }}</p>

                    <div v-if="warehouse.city || warehouse.country" class="flex items-center gap-1 text-xs text-slate-500 mb-4">
                        <MapPin :size="12" />
                        <span>{{ [warehouse.city, warehouse.country].filter(Boolean).join(', ') }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="p-2 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('Locations') }}</p>
                            <p class="text-sm font-black text-brand-600">{{ warehouse.locations_count || 0 }}</p>
                        </div>
                        <div class="p-2 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">{{ __('Manager') }}</p>
                            <p class="text-sm font-black text-slate-700 dark:text-slate-300 truncate">{{ warehouse.manager?.name || '-' }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-50 dark:border-slate-800 flex items-center justify-between">
                        <div v-if="can.manage" class="flex items-center gap-2">
                            <button v-if="!warehouse.is_default" @click="setDefault(warehouse)" class="text-xs font-bold text-amber-500 hover:underline">{{ __('Set Default') }}</button>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button :href="route('admin.inventory.warehouses.show', warehouse.id)" variant="secondary" size="icon" class="w-8 h-8 rounded-xl" as="Link" :title="__('View')"><Eye :size="16" /></Button>
                            <Button v-if="can.manage" :href="route('admin.inventory.warehouses.edit', warehouse.id)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-white" as="Link" :title="__('Edit')"><Edit :size="16" /></Button>
                            <Button v-if="can.manage" @click="confirmDelete(warehouse)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white" :title="__('Delete')"><Trash2 :size="16" /></Button>
                        </div>
                    </div>
                </div>

                <Link v-if="can.manage" :href="route('admin.inventory.warehouses.create')" class="rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-700 p-5 flex flex-col items-center justify-center hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-all group min-h-[280px]">
                    <div class="w-14 h-14 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <PlusCircle :size="20" />
                    </div>
                    <p class="mt-4 text-sm font-bold text-slate-400 group-hover:text-brand-500 transition-colors">{{ __('Add Warehouse') }}</p>
                </Link>
            </div>

            <Pagination :links="warehouses.links" />
        </div>

        <ConfirmationModal :show="showDeleteModal" :title="__('Delete Warehouse?')" :message="__('Are you sure you want to delete this warehouse?')" :confirmText="__('Yes, Delete')" :cancelText="__('Cancel')" type="danger" :processing="processingDelete" @close="showDeleteModal = false" @confirm="handleDelete" />
    </AdminLayout>
</template>
