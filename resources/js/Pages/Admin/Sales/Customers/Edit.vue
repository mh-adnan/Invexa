<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as customersIndex, update as updateCustomer } from '@/actions/App/Http/Controllers/Admin/Sales/CustomerController'
import {
    ArrowLeft, Save, Wand2, Upload, User, Mail, Phone, MapPin,
    CreditCard, Tag, FileText, ChevronRight, LayoutGrid, Image as ImageIcon,
    Activity, Building2
} from 'lucide-vue-next'
import { ref } from 'vue'
import { Button } from '@/Components/ui/button'
import SearchableSelect from '@/Components/Common/SearchableSelect.vue'

const props = defineProps<{
    customer: any
}>()

const form = useForm({
    name: props.customer.name,
    code: props.customer.code || '',
    email: props.customer.email || '',
    phone: props.customer.phone || '',
    address: props.customer.billing_address || '',
    city: props.customer.city || '',
    country: props.customer.country || '',
    tax_number: props.customer.tax_number || '',
    contact_person: props.customer.contact_person || '',
    contact_phone: props.customer.contact_phone || '',
    contact_email: props.customer.contact_email || '',
    payment_terms: props.customer.payment_terms,
    credit_limit: props.customer.credit_limit || '',
    customer_type: props.customer.customer_type,
    notes: props.customer.notes || '',
    status: props.customer.status,
    image: null as File | null,
})

const imagePreview = ref<string | null>(props.customer.image ? `/storage/${props.customer.image}` : null)

const handleImageChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (file) {
        form.image = file
        imagePreview.value = URL.createObjectURL(file)
    }
}

const generateCode = () => {
    form.code = 'CUS-' + Math.floor(1000 + Math.random() * 9000);
}

const submit = () => {
    form.post(updateCustomer({ customer: props.customer.id }), {
        forceFormData: true,
        headers: { 'X-HTTP-Method-Override': 'PUT' },
    })
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Edit ${customer.name}`" />

        <div class="w-full space-y-6 animate-fade-in">
            <!-- Glassmorphic Header -->
            <div class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 -mx-4 px-4 lg:-mx-6 lg:px-6 py-4 mb-6 transition-all duration-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex items-center gap-4">
                        <Link :href="customersIndex()" class="p-2 text-slate-500 hover:text-brand-500 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-105">
                            <ArrowLeft :size="20" />
                        </Link>
                        <div>
                            <div class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">
                                <span>{{ __('Relationship Management') }}</span>
                                <ChevronRight :size="8" class="opacity-40" />
                                <span class="text-brand-500">{{ customer.code }}</span>
                            </div>
                            <h2 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('Modify Client Portfolio') }}</h2>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Button :href="customersIndex()" variant="ghost" as="Link" class="text-slate-500 hover:text-slate-700">
                            {{ __('Cancel') }}
                        </Button>
                        <Button @click="submit" :disabled="form.processing" class="shadow-lg shadow-brand-500/20">
                            <Save :size="18" class="mr-2" />
                            <span class="font-bold">{{ __('Apply Changes') }}</span>
                        </Button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Portfolio Info -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Core Identity -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm p-8 anim-fade-in-up">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                            <User :size="16" class="me-3 text-brand-500" /> {{ __('Client Identity') }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Full Legal Name') }} <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <input v-model="form.name" type="text" required
                                        class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                                </div>
                                <p v-if="form.errors.name" class="mt-2 text-xs font-bold text-rose-500 flex items-center gap-1">
                                    <span class="w-1 h-1 rounded-full bg-rose-500"></span> {{ form.errors.name }}
                                </p>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Customer Code') }} <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <input v-model="form.code" type="text" required
                                        class="w-full pl-5 pr-14 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-mono font-bold text-slate-900 dark:text-white uppercase" />
                                    <button type="button" @click="generateCode"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 p-2 text-slate-400 hover:text-brand-500 transition-colors bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-100 dark:border-slate-700"
                                        title="Generate Unique Code">
                                        <Wand2 :size="14" />
                                    </button>
                                </div>
                                <p v-if="form.errors.code" class="mt-2 text-xs font-bold text-rose-500">{{ form.errors.code }}</p>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Market Segment') }} <span class="text-rose-500">*</span></label>
                                <select v-model="form.customer_type" required
                                    class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white">
                                    <option value="retail">Retail</option>
                                    <option value="wholesale">Wholesale</option>
                                    <option value="distributor">Distributor</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Communication & Logistics -->
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm p-8 anim-fade-in-up delay-100">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center">
                            <Mail :size="16" class="me-3 text-brand-500" /> {{ __('Communication & Logistics') }}
                        </h3>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Business Email') }}</label>
                                    <div class="relative">
                                        <Mail class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" :size="16" />
                                        <input v-model="form.email" type="email"
                                            class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Mobile Connection') }}</label>
                                    <div class="relative">
                                        <Phone class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" :size="16" />
                                        <input v-model="form.phone" type="text"
                                            class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Billing Headquarters') }}</label>
                                <div class="relative">
                                    <MapPin class="absolute left-4 top-4 text-slate-400" :size="16" />
                                    <textarea v-model="form.address" rows="3"
                                        class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white resize-none"></textarea>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="space-y-1">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('City') }}</label>
                                    <input v-model="form.city" type="text"
                                        class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Country') }}</label>
                                    <input v-model="form.country" type="text"
                                        class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white" />
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Tax Reference') }}</label>
                                    <div class="relative">
                                        <Tag class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" :size="16" />
                                        <input v-model="form.tax_number" type="text"
                                            class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white uppercase" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Strategic Observations -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm anim-fade-in-up delay-200">
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <FileText :size="16" class="me-3 text-brand-500" /> {{ __('Strategic Observations') }}
                        </h3>
                        <textarea v-model="form.notes" rows="4"
                            class="w-full px-6 py-4 bg-slate-50 dark:bg-slate-900/50 rounded-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-800 font-medium transition-all focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 h-32"></textarea>
                    </div>
                </div>

                <!-- Strategic Sidebar -->
                <div class="lg:col-span-4 space-y-6">
                    <!-- Image Card -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm group">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <ImageIcon :size="12" class="me-2 text-brand-500" /> {{ __('Identity Image') }}
                        </h3>

                        <div class="flex flex-col items-center gap-6">
                            <div class="relative group/avatar">
                                <div class="w-32 h-32 rounded-3xl overflow-hidden bg-slate-100 dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 group-hover/avatar:border-brand-500 transition-all duration-300 shadow-inner">
                                    <img v-if="imagePreview" :src="imagePreview" alt="Preview" class="w-full h-full object-cover" />
                                    <div v-else class="w-full h-full flex items-center justify-center text-slate-300">
                                        <Building2 :size="48" stroke-width="1.5" />
                                    </div>
                                </div>
                                <label class="absolute -bottom-2 -right-2 w-10 h-10 bg-brand-600 text-white rounded-2xl flex items-center justify-center shadow-lg cursor-pointer hover:bg-brand-700 hover:scale-110 transition-all border-4 border-white dark:border-slate-800">
                                    <Upload :size="16" />
                                    <input type="file" accept="image/*" class="hidden" @change="handleImageChange" />
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Lifecyle Status -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <Activity :size="12" class="me-2 text-brand-500" /> {{ __('Lifecycle Status') }}
                        </h3>
                        <select v-model="form.status" required
                            class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 focus:border-brand-500 transition-all font-bold text-slate-900 dark:text-white capitalize">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- Financial Guardrails -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <CreditCard :size="12" class="me-2 text-emerald-500" /> {{ __('Financial Guardrails') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Payment Terms (Days)') }}</label>
                                <input v-model="form.payment_terms" type="number" min="0" required
                                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 transition-all font-bold text-slate-900 dark:text-white" />
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Maximum Credit Exposure') }}</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                                    <input v-model="form.credit_limit" type="number" min="0" step="0.01"
                                        class="w-full pl-8 pr-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 transition-all font-bold text-slate-900 dark:text-white" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Liaison -->
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700 shadow-sm">
                        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center">
                            <LayoutGrid :size="12" class="me-2 text-brand-500" /> {{ __('Primary Liaison') }}
                        </h3>

                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Full Name') }}</label>
                                <input v-model="form.contact_person" type="text"
                                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 transition-all font-bold text-slate-900 dark:text-white" />
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Direct Extension') }}</label>
                                <input v-model="form.contact_phone" type="text"
                                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 transition-all font-bold text-slate-900 dark:text-white" />
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">{{ __('Personal Business Email') }}</label>
                                <input v-model="form.contact_email" type="email"
                                    class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-4 focus:ring-brand-500/10 transition-all font-bold text-slate-900 dark:text-white" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
