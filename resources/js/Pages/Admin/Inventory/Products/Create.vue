<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { PropType, ref, watch } from 'vue';
import { ChevronRight, Package, Upload, X } from 'lucide-vue-next';
import { kebabCase } from 'lodash';
import { Button } from '@/Components/ui/button';
import SearchableSelect from '@/Components/Common/SearchableSelect.vue';

const props = defineProps({
    categories: Array as PropType<any[]>,
    units: Array as PropType<any[]>,
    taxConfigs: Array as PropType<any[]>,
});

const form = useForm({
    name: '',
    slug: '',
    sku: '',
    barcode: '',
    description: '',
    notes: '',
    category_id: '',
    unit_id: '',
    tax_id: '',
    cost_price: 0,
    selling_price: 0,
    is_tax_inclusive: false,
    min_stock_level: 0,
    reorder_level: 0,
    track_batch: false,
    track_serial: false,
    track_expiry: false,
    status: true,
    images: [] as File[],
});

const imagePreview = ref<string[]>([]);

const handleImageUpload = (e: Event) => {
    const files = (e.target as HTMLInputElement).files;
    if (files) {
        Array.from(files).forEach(file => {
            form.images.push(file);
            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.value.push(e.target?.result as string);
            };
            reader.readAsDataURL(file);
        });
    }
};

const removeImage = (index: number) => {
    form.images.splice(index, 1);
    imagePreview.value.splice(index, 1);
};

const isSlugDirty = ref(false);

// Auto-generate slug
watch(() => form.name, (val) => {
    if (!isSlugDirty.value) {
        form.slug = kebabCase(val);
    }
});

watch(() => form.slug, (val) => {
    if (val && val !== kebabCase(form.name)) {
        isSlugDirty.value = true;
    } else if (!val) {
        isSlugDirty.value = false;
        form.slug = kebabCase(form.name);
    }
});

const submit = () => {
    form.post(route('admin.inventory.products.store'), {
        onSuccess: () => form.reset(),
    });
};


const generateSku = () => {
    form.sku = 'SKU-' + Math.random().toString(36).substr(2, 9).toUpperCase();
};

const generateBarcode = () => {
    form.barcode = Math.floor(10000000 + Math.random() * 90000000).toString(); // Simple 8-digit number
};
</script>

<template>
    <Head :title="__('Create Product')" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.inventory.products.index')" class="hover:text-brand-500">{{ __('Products') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('New') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Create Product') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button :href="route('admin.inventory.products.index')" variant="outline" as="Link" class="flex-1 sm:flex-none">{{ __('Cancel') }}</Button>
                        <Button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none" :class="{ 'opacity-50': form.processing }">
                             {{ form.processing ? __('Saving...') : __('Save Product') }}
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Form -->
                <div class="lg:col-span-9 space-y-6">
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <Package :size="16" class="me-3 text-brand-500" /> {{ __('Basic Information') }}
                        </h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div class="md:col-span-2">
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Product Name') }} *</label>
                                    <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Slug') }}</label>
                                    <input v-model="form.slug" type="text" :placeholder="__('Auto-generated')" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                                </div>
                                <div class="md:col-span-1">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 block">{{ __('SKU') }}</label>
                                        <button type="button" @click="generateSku" class="text-[10px] font-bold text-brand-600 hover:underline">{{ __('Generate') }}</button>
                                    </div>
                                    <input v-model="form.sku" type="text" :placeholder="__('Auto-generated')" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                                </div>
                                <div class="md:col-span-1">
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 block">{{ __('Barcode') }}</label>
                                        <button type="button" @click="generateBarcode" class="text-[10px] font-bold text-brand-600 hover:underline">{{ __('Generate') }}</button>
                                    </div>
                                    <input v-model="form.barcode" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Category') }}</label>
                                    <SearchableSelect
                                        v-model="form.category_id"
                                        :options="categories"
                                        :placeholder="__('Select Category')"
                                        :error="form.errors.category_id"
                                    />
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Description') }}</label>
                                <textarea v-model="form.description" rows="3" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 resize-none text-slate-900 dark:text-white"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Pricing & Stock') }}</h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Cost Price') }} *</label>
                                    <input v-model="form.cost_price" type="number" step="0.01" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                    <p v-if="form.errors.cost_price" class="text-red-500 text-xs mt-1">{{ form.errors.cost_price }}</p>
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Selling Price') }} *</label>
                                    <input v-model="form.selling_price" type="number" step="0.01" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                    <p v-if="form.errors.selling_price" class="text-red-500 text-xs mt-1">{{ form.errors.selling_price }}</p>
                                </div>
                                <div class="md:col-span-1">
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Tax') }}</label>
                                    <SearchableSelect
                                        v-model="form.tax_id"
                                        :options="taxConfigs"
                                        :placeholder="__('No Tax')"
                                        :error="form.errors.tax_id"
                                    />
                                </div>
                                <div class="md:col-span-1">
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Unit') }}</label>
                                    <SearchableSelect
                                        v-model="form.unit_id"
                                        :options="units"
                                        :placeholder="__('Select Unit')"
                                        :error="form.errors.unit_id"
                                    />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Min Stock Level') }}</label>
                                    <input v-model="form.min_stock_level" type="number" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Reorder Level') }}</label>
                                    <input v-model="form.reorder_level" type="number" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-3 space-y-6">
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Status') }}</h3>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative inline-flex items-center">
                                <input type="checkbox" v-model="form.status" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </div>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Active') }}</span>
                        </label>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Product Images') }}</h3>
                        <div class="space-y-4">
                            <div class="flex flex-wrap gap-4">
                                <div v-for="(img, idx) in imagePreview" :key="idx" class="relative w-24 h-24 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700">
                                    <img :src="img" class="w-full h-full object-cover" />
                                    <button @click="removeImage(idx)" class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center">
                                        <X :size="12" />
                                    </button>
                                </div>
                                <label class="w-24 h-24 rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700 flex items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                    <Upload :size="20" class="text-slate-400" />
                                    <input type="file" multiple accept="image/*" @change="handleImageUpload" class="hidden" />
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Tracking') }}</h3>
                        <div class="space-y-4">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" v-model="form.track_batch" class="w-5 h-5 rounded text-brand-600">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Track Batches') }}</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" v-model="form.track_serial" class="w-5 h-5 rounded text-brand-600">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Track Serial Numbers') }}</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" v-model="form.track_expiry" class="w-5 h-5 rounded text-brand-600">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ __('Track Expiry Dates') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
