<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as suppliersIndex, show as showSupplier, edit as editSupplier, destroy as destroySupplier, create as createSupplier } from '@/actions/App/Http/Controllers/Admin/Purchase/SupplierController'
import { Plus, Building2, Search, Phone, Mail, Trash2, Eye, Edit } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import { Button } from '@/Components/ui/button'

interface Supplier {
    id: number
    name: string
    code: string
    email: string | null
    phone: string | null
    city: string | null
    country: string | null
    contact_person: string | null
    status: 'active' | 'inactive'
    image: string | null
    purchase_orders_count: number
}

const props = defineProps<{
    suppliers: { data: Supplier[]; links: any[] }
    filters: { search?: string; status?: string }
}>()

const search = ref(props.filters.search || '')
const status = ref(props.filters.status || '')

const showDeleteModal = ref(false)
const supplierToDelete = ref<Supplier | null>(null)

const applyFilters = () => {
    router.get(suppliersIndex(), {
        search: search.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true })
}

watch([search, status], applyFilters, { debounce: 300 } as any)

const confirmDelete = (supplier: Supplier) => {
    supplierToDelete.value = supplier
    showDeleteModal.value = true
}

const deleteSupplier = () => {
    if (supplierToDelete.value) {
        router.delete(destroySupplier({ supplier: supplierToDelete.value.id }))
        showDeleteModal.value = false
    }
}
</script>

<template>
    <AdminLayout>
        <Head title="Suppliers" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Suppliers</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your vendor relationships</p>
                </div>
                <Button :href="createSupplier()" as="Link">
                    <Plus class="w-5 h-5 mr-2" />
                    Add Supplier
                </Button>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4">
                <div class="flex gap-4">
                    <div class="flex-1 relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
                        <input v-model="search" type="text" placeholder="Search suppliers..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
                    </div>
                    <select v-model="status"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="supplier in suppliers.data" :key="supplier.id"
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div v-if="supplier.image" class="w-12 h-12 rounded-lg overflow-hidden">
                                <img :src="`/storage/${supplier.image}`" :alt="supplier.name" class="w-full h-full object-cover" />
                            </div>
                            <div v-else class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                <Building2 class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ supplier.name }}</h3>
                                <p class="text-sm text-gray-500 font-mono">{{ supplier.code }}</p>
                            </div>
                        </div>
                        <span :class="supplier.status === 'active' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'"
                            class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                            {{ supplier.status }}
                        </span>
                    </div>

                    <div class="space-y-2 mb-4 text-sm">
                        <div v-if="supplier.email" class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <Mail class="w-4 h-4" />
                            {{ supplier.email }}
                        </div>
                        <div v-if="supplier.phone" class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                            <Phone class="w-4 h-4" />
                            {{ supplier.phone }}
                        </div>
                        <div v-if="supplier.city" class="text-gray-500 dark:text-gray-400">
                            {{ supplier.city }}{{ supplier.country ? `, ${supplier.country}` : '' }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            {{ supplier.purchase_orders_count }} orders
                        </span>
                        <div class="flex items-center gap-2">
                            <Button :href="showSupplier({ supplier: supplier.id })" variant="ghost" size="icon" as="Link" class="text-gray-500 hover:text-blue-600">
                                <Eye class="w-4 h-4" />
                            </Button>
                            <Button :href="editSupplier({ supplier: supplier.id })" variant="ghost" size="icon" as="Link" class="text-gray-500 hover:text-green-600">
                                <Edit class="w-4 h-4" />
                            </Button>
                            <Button v-if="supplier.purchase_orders_count === 0" @click="confirmDelete(supplier)" variant="ghost" size="icon" class="text-gray-500 hover:text-red-600">
                                <Trash2 class="w-4 h-4" />
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="suppliers.data.length === 0"
                class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-12 text-center">
                <Building2 class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No suppliers found</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">Get started by adding your first supplier.</p>
                <Link :href="createSupplier()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg">
                    <Plus class="w-5 h-5" /> Add Supplier
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="suppliers.links?.length > 3" class="flex justify-center gap-2">
                <Link v-for="link in suppliers.links" :key="link.label" :href="link.url || '#'"
                    class="px-3 py-2 text-sm border rounded-lg"
                    :class="link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600'"
                    v-html="link.label" />
            </div>
        </div>

        <ConfirmationModal :show="showDeleteModal" title="Delete Supplier" @close="showDeleteModal = false" @confirm="deleteSupplier">
            <p>Are you sure you want to delete <strong>{{ supplierToDelete?.name }}</strong>?</p>
        </ConfirmationModal>
    </AdminLayout>
</template>
