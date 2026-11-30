<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as suppliersIndex, update as updateSupplier } from '@/actions/App/Http/Controllers/Admin/Purchase/SupplierController'
import { ArrowLeft, Save, Wand2, Upload, Building2, MapPin, UserSquare, CreditCard, ChevronRight } from 'lucide-vue-next'
import { ref } from 'vue'
import { Button } from '@/Components/ui/button'

interface Supplier {
    id: number
    name: string
    code: string
    email: string | null
    phone: string | null
    address: string | null
    city: string | null
    country: string | null
    tax_number: string | null
    contact_person: string | null
    contact_phone: string | null
    contact_email: string | null
    payment_terms: number
    credit_limit: string | null
    notes: string | null
    image: string | null
    status: string
}

const props = defineProps<{
    supplier: Supplier
}>()

const form = useForm({
    name: props.supplier.name,
    code: props.supplier.code,
    email: props.supplier.email || '',
    phone: props.supplier.phone || '',
    address: props.supplier.address || '',
    city: props.supplier.city || '',
    country: props.supplier.country || '',
    tax_number: props.supplier.tax_number || '',
    contact_person: props.supplier.contact_person || '',
    contact_phone: props.supplier.contact_phone || '',
    contact_email: props.supplier.contact_email || '',
    payment_terms: props.supplier.payment_terms,
    credit_limit: props.supplier.credit_limit || '',
    notes: props.supplier.notes || '',
    status: props.supplier.status,
    image: null as File | null,
})

const imagePreview = ref<string | null>(props.supplier.image ? `/storage/${props.supplier.image}` : null)

const handleImageChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (file) {
        form.image = file
        imagePreview.value = URL.createObjectURL(file)
    }
}

const generateCode = () => {
    form.code = 'SUP-' + Math.floor(1000 + Math.random() * 9000);
}

const submit = () => {
    form.post(updateSupplier({ supplier: props.supplier.id }), {
        forceFormData: true,
        headers: { 'X-HTTP-Method-Override': 'PUT' },
    })
}
</script>

<template>
    <Head :title="`Edit ${supplier.name}`" />
    <AdminLayout>
        <div class="w-full space-y-6 animate-fade-in">
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                            <Link :href="route('admin.purchase.suppliers.index')" class="hover:text-brand-500">{{ __('Suppliers') }}</Link>
                            <ChevronRight :size="8" class="opacity-40 rtl:rotate-180" />
                            <span class="text-brand-500">{{ __('Edit') }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Edit Supplier') }}</h2>
                    </div>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <Button :href="route('admin.purchase.suppliers.index')" variant="outline" as="Link" class="flex-1 sm:flex-none">
                            {{ __('Cancel') }}
                        </Button>
                        <Button @click="submit" :disabled="form.processing" class="flex-1 sm:flex-none shadow-xl shadow-brand-600/20">
                            {{ form.processing ? __('Saving...') : __('Update Supplier') }}
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Form -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <Building2 :size="16" class="me-3 text-brand-500" /> {{ __('Basic Information') }}
                        </h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Company Name') }} *</label>
                                    <input v-model="form.name" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="text-xs font-bold text-slate-600 dark:text-slate-400 block">{{ __('Supplier Code') }}</label>
                                        <button type="button" @click="generateCode" class="text-[10px] font-bold text-brand-600 hover:underline">{{ __('Generate') }}</button>
                                    </div>
                                    <input v-model="form.code" type="text" :placeholder="__('Auto-generated')" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white placeholder:text-slate-400">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Email') }}</label>
                                    <input v-model="form.email" type="email" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Phone') }}</label>
                                    <input v-model="form.phone" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Tax Number') }}</label>
                                    <input v-model="form.tax_number" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <MapPin :size="16" class="me-3 text-brand-500" /> {{ __('Location Details') }}
                        </h3>
                        <div class="space-y-6">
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
                        </div>
                    </div>

                    <!-- Contact Person -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <UserSquare :size="16" class="me-3 text-brand-500" /> {{ __('Contact Person') }}
                        </h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Name') }}</label>
                                    <input v-model="form.contact_person" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Phone') }}</label>
                                    <input v-model="form.contact_phone" type="text" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Email') }}</label>
                                    <input v-model="form.contact_email" type="email" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Details -->
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <CreditCard :size="16" class="me-3 text-brand-500" /> {{ __('Financial Details') }}
                        </h3>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Payment Terms (days)') }}</label>
                                    <input v-model="form.payment_terms" type="number" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Credit Limit') }}</label>
                                    <input v-model="form.credit_limit" type="number" step="0.01" min="0" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 text-slate-900 dark:text-white">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-2 block">{{ __('Notes') }}</label>
                                <textarea v-model="form.notes" rows="3" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl font-medium outline-none transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 resize-none text-slate-900 dark:text-white"></textarea>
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
                                <input type="checkbox" v-model="form.status" true-value="active" false-value="inactive" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </div>
                            <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ form.status === 'active' ? __('Active') : __('Inactive') }}</span>
                        </label>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">{{ __('Logo / Image') }}</h3>
                        <div class="space-y-4">
                            <div class="flex flex-col items-center gap-4">
                                <div class="relative w-40 h-40 rounded-full overflow-hidden border-4 border-slate-100 dark:border-slate-700 shadow-inner group">
                                    <div v-if="imagePreview" class="w-full h-full">
                                        <img :src="imagePreview" class="w-full h-full object-cover" />
                                    </div>
                                    <div v-else class="w-full h-full bg-slate-50 dark:bg-slate-900 flex items-center justify-center text-slate-300">
                                        <Building2 :size="48" />
                                    </div>

                                    <label class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                        <Upload :size="24" class="text-white" />
                                        <input type="file" accept="image/jpeg,image/png,image/webp" @change="handleImageChange" class="hidden" />
                                    </label>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Click image to upload') }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1">{{ __('JPG, PNG or WebP') }}</p>
                                </div>
                            </div>
                            <p v-if="form.errors.image" class="text-center text-red-500 text-xs mt-1">{{ form.errors.image }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
