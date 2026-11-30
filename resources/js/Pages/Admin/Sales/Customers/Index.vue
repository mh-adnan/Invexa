<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as customersIndex, create as createCustomer, show as showCustomer, edit as editCustomer, destroy as destroyCustomer } from '@/actions/App/Http/Controllers/Admin/Sales/CustomerController'
import { Plus, Search, Building2, Phone, Mail, MapPin, Eye, Edit, Trash2 } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import { Button } from '@/Components/ui/button'

interface Customer {
    id: number
    name: string
    code: string
    email: string | null
    phone: string | null
    city: string | null
    country: string | null
    customer_type: string
    status: string
    current_balance: string
    image: string | null
}

const props = defineProps<{
    customers: { data: Customer[]; links: any[] }
    filters: { search?: string; status?: string; type?: string }
}>()

const search = ref(props.filters.search || '')
const status = ref(props.filters.status || '')
const type = ref(props.filters.type || '')

const showDeleteModal = ref(false)
const customerToDelete = ref<Customer | null>(null)

const applyFilters = () => {
    router.get(customersIndex(), {
        search: search.value || undefined,
        status: status.value || undefined,
        type: type.value || undefined,
    }, { preserveState: true })
}

watch([search, status, type], applyFilters, { debounce: 300 } as any)

const confirmDelete = (customer: Customer) => {
    customerToDelete.value = customer
    showDeleteModal.value = true
}

const deleteCustomer = () => {
    if (customerToDelete.value) {
        router.delete(destroyCustomer({ customer: customerToDelete.value.id }))
        showDeleteModal.value = false
    }
}

const formatCurrency = (amount: string) => parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' })
</script>

<template>
    <AdminLayout>
        <Head title="Customers" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Customers</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your customer base</p>
                </div>
                <Button :href="createCustomer()" as="Link">
                    <Plus class="w-5 h-5 mr-2" />
                    Add Customer
                </Button>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
                <div class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px] relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                        <input v-model="search" type="text" placeholder="Search customers..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <select v-model="type"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All Types</option>
                        <option value="retail">Retail</option>
                        <option value="wholesale">Wholesale</option>
                        <option value="distributor">Distributor</option>
                    </select>
                    <select v-model="status"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="customer in customers.data" :key="customer.id"
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 hover:shadow-md transition group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div v-if="customer.image" class="w-12 h-12 rounded-full overflow-hidden">
                                <img :src="`/storage/${customer.image}`" :alt="customer.name" class="w-full h-full object-cover" />
                            </div>
                            <div v-else class="w-12 h-12 bg-blue-50 dark:bg-blue-900/50 rounded-full flex items-center justify-center text-blue-600 dark:text-blue-400 font-bold text-lg">
                                {{ customer.name.charAt(0) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 transition">{{ customer.name }}</h3>
                                <p class="text-sm text-gray-500 font-mono">{{ customer.code }}</p>
                            </div>
                        </div>
                        <span :class="customer.status === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-gray-100 text-gray-700'"
                            class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                            {{ customer.status }}
                        </span>
                    </div>

                    <div class="space-y-2 mb-4 text-sm">
                        <div v-if="customer.email" class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <Mail class="w-4 h-4" /> {{ customer.email }}
                        </div>
                        <div v-if="customer.phone" class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <Phone class="w-4 h-4" /> {{ customer.phone }}
                        </div>
                        <div v-if="customer.city" class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <MapPin class="w-4 h-4" /> {{ customer.city }}{{ customer.country ? `, ${customer.country}` : '' }}
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-gray-500 block">Balance</span>
                            <span class="font-medium text-gray-900 dark:text-white" :class="{'text-red-600': parseFloat(customer.current_balance) > 0}">
                                {{ formatCurrency(customer.current_balance) }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                             <Button :href="showCustomer({ customer: customer.id })" variant="ghost" size="icon" as="Link">
                                <Eye class="w-4 h-4" />
                            </Button>
                            <Button :href="editCustomer({ customer: customer.id })" variant="ghost" size="icon" as="Link">
                                <Edit class="w-4 h-4" />
                            </Button>
                            <Button @click="confirmDelete(customer)" variant="ghost" size="icon" class="text-red-600 hover:text-red-700 hover:bg-red-50">
                                <Trash2 class="w-4 h-4" />
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

             <div v-if="customers.data.length === 0" class="text-center py-12">
                <Building2 class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">No customers found</h3>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Get started by creating a new customer.</p>
            </div>

            <div v-if="customers.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in customers.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <ConfirmationModal :show="showDeleteModal" title="Delete Customer" @close="showDeleteModal = false" @confirm="deleteCustomer">
            <p>Are you sure you want to delete <strong>{{ customerToDelete?.name }}</strong>?</p>
            <p class="text-sm text-gray-500 mt-2">This action cannot be undone. Customers with existing orders cannot be deleted.</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
