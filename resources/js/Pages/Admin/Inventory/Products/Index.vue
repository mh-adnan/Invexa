<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { PropType, ref } from 'vue';
import { PlusCircle, Package, Trash2, Search, Filter, Eye, Edit } from 'lucide-vue-next';
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue';
import Pagination from '@/Components/Common/Pagination.vue';
import { Button } from '@/Components/ui/button';
import SearchableSelect from '@/Components/Common/SearchableSelect.vue';

const props = defineProps({
    products: Object as PropType<any>,
    categories: Array as PropType<any[]>,
    filters: Object as PropType<any>,
    can: Object as PropType<any>,
});

const search = ref(props.filters?.search || '');
const category_id = ref(props.filters?.category_id || '');
const status = ref(props.filters?.status || '');

const applyFilters = () => {
    router.get(route('admin.inventory.products.index'), {
        search: search.value,
        category_id: category_id.value,
        status: status.value,
    }, { preserveState: true });
};

const showDeleteModal = ref(false);
const productToDelete = ref<any>(null);
const processingDelete = ref(false);

const confirmDelete = (product: any) => {
    productToDelete.value = product;
    showDeleteModal.value = true;
};

const handleDelete = () => {
    if (!productToDelete.value) return;
    processingDelete.value = true;
    router.delete(route('admin.inventory.products.destroy', productToDelete.value.id), {
        onSuccess: () => { showDeleteModal.value = false; productToDelete.value = null; },
        onFinish: () => { processingDelete.value = false; }
    });
};
</script>

<template>
    <Head :title="__('Products')" />
    <AdminLayout>
        <div class="space-y-8 animate-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Products') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ __('Manage your product catalog.') }}</p>
                </div>
                <Button v-if="can.manage" :href="route('admin.inventory.products.create')" as="Link">
                    <PlusCircle :size="18" class="me-2" /> {{ __('Add Product') }}
                </Button>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-[300px] relative">
                    <Search :size="16" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input v-model="search" @keyup.enter="applyFilters" type="text" :placeholder="__('Search products...')" class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                </div>
                <SearchableSelect
                    v-model="category_id"
                    :options="[{ id: '', name: __('All Categories') }, ...categories]"
                    :placeholder="__('Select Category')"
                    @change="applyFilters"
                    class="w-full md:w-[180px]"
                />
                <SearchableSelect
                    v-model="status"
                    :options="[
                        { id: '', name: __('All Status') },
                        { id: '1', name: __('Active') },
                        { id: '0', name: __('Inactive') }
                    ]"
                    :placeholder="__('Select Status')"
                    @change="applyFilters"
                    class="w-full md:w-[150px]"
                />
            </div>

            <!-- Products Table -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Product') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('SKU') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Category') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Cost') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Price') }}</th>
                            <th class="text-left px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Status') }}</th>
                            <th class="text-right px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        <tr v-for="product in products.data" :key="product.id" class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center overflow-hidden">
                                        <img v-if="product.primary_image" :src="product.primary_image.url" :alt="product.name" class="w-full h-full object-cover" />
                                        <Package v-else :size="20" class="text-slate-400" />
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ product.name }}</p>
                                        <p class="text-xs text-slate-400">{{ product.barcode || '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-600 dark:text-slate-400">{{ product.sku }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">{{ product.category?.name || '-' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">${{ Number(product.cost_price).toFixed(2) }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-brand-600">${{ Number(product.selling_price).toFixed(2) }}</td>
                            <td class="px-6 py-4">
                                <span v-if="product.status" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 text-xs font-bold">{{ __('Active') }}</span>
                                <span v-else class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 text-xs font-bold">{{ __('Inactive') }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Button :href="route('admin.inventory.products.show', product.id)" variant="secondary" size="icon" class="w-8 h-8 rounded-xl" as="Link" :title="__('View')"><Eye :size="16" /></Button>
                                    <Button v-if="can.manage" :href="route('admin.inventory.products.edit', product.id)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-white" as="Link" :title="__('Edit')"><Edit :size="16" /></Button>
                                    <Button v-if="can.manage" @click="confirmDelete(product)" variant="ghost" size="icon" class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white" :title="__('Delete')"><Trash2 :size="16" /></Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!products.data?.length">
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">{{ __('No products found.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Pagination :links="products.links" />
        </div>

        <ConfirmationModal :show="showDeleteModal" :title="__('Delete Product?')" :message="__('Are you sure you want to delete this product?')" :confirmText="__('Yes, Delete')" :cancelText="__('Cancel')" type="danger" :processing="processingDelete" @close="showDeleteModal = false" @confirm="handleDelete" />
    </AdminLayout>
</template>
