<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import {
  Search,
  Plus,
  Eye,
  Edit,
  Trash2,
  MapPin
} from 'lucide-vue-next'
import Pagination from '@/Components/Common/Pagination.vue'
import { ref, watch } from 'vue'
import { debounce } from 'lodash'
import ConfirmationModal from '@/Components/Common/ConfirmationModal.vue'
import {
    index,
    create,
    show as showTransfer,
    edit,
    destroy
} from '@/actions/App/Http/Controllers/Admin/Inventory/StockTransferController'

const props = defineProps<{
  transfers: {
    data: any[]
    links: any[]
    meta: any
  }
  warehouses: any[]
  statuses: Record<string, string>
  filters: {
    search?: string
    status?: string
    source_warehouse_id?: string
    destination_warehouse_id?: string
  }
}>()

const search = ref(props.filters.search || '')
const status = ref(props.filters.status || '')
const sourceWarehouse = ref(props.filters.source_warehouse_id || '')
const destinationWarehouse = ref(props.filters.destination_warehouse_id || '')

const handleSearch = debounce(() => {
  router.get(
    index({
      search: search.value || undefined,
      status: status.value || undefined,
      source_warehouse_id: sourceWarehouse.value || undefined,
      destination_warehouse_id: destinationWarehouse.value || undefined,
    }),
    {},
    { preserveState: true, replace: true }
  )
}, 300)

watch([status, sourceWarehouse, destinationWarehouse], handleSearch)
watch(search, handleSearch)

const getStatusColor = (status: string) => {
    const colors: Record<string, string> = {
        draft: 'bg-gray-100 text-gray-700',
        pending: 'bg-yellow-100 text-yellow-700',
        in_transit: 'bg-blue-100 text-blue-700',
        completed: 'bg-green-100 text-green-700',
        cancelled: 'bg-red-100 text-red-700',
    }
    return colors[status] || 'bg-gray-100 text-gray-700'
}

const form = useForm({})
const showDeleteModal = ref(false)
const transferToDelete = ref<any>(null)

const confirmDelete = (transfer: any) => {
    transferToDelete.value = transfer
    showDeleteModal.value = true
}

const deleteTransfer = () => {
  if (transferToDelete.value) {
    form.delete(destroy(transferToDelete.value.id), {
        onSuccess: () => showDeleteModal.value = false
    })
  }
}

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
</script>

<template>
  <Head title="Stock Transfers" />

  <AdminLayout>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Stock Transfers</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage stock movements between warehouses</p>
            </div>
            <Link :href="create()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                <Plus class="w-5 h-5" />
                New Transfer
            </Link>
        </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[300px] relative">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
            <input v-model="search" type="text" placeholder="Search transfer #..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
        </div>
        <SearchableSelect
            v-model="status"
            :options="[{ id: '', name: 'All Statuses' }, ...Object.entries(statuses).map(([key, label]) => ({ id: key, name: label }))]"
            :placeholder="__('Select Status')"
            class="w-full md:w-[150px]"
        />
        <SearchableSelect
            v-model="sourceWarehouse"
            :options="[{ id: '', name: 'All Source' }, ...warehouses]"
            :placeholder="__('Select Source')"
            class="w-full md:w-[180px]"
        />
        <SearchableSelect
            v-model="destinationWarehouse"
            :options="[{ id: '', name: 'All Destination' }, ...warehouses]"
            :placeholder="__('Select Destination')"
            class="w-full md:w-[180px]"
        />
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transfer #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">From</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">To</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="transfer in transfers.data" :key="transfer.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4">
                    <span class="font-mono text-sm font-medium text-gray-900 dark:text-white">{{ transfer.transfer_number }}</span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                    <MapPin class="w-4 h-4 text-gray-400" />
                    {{ transfer.source_warehouse?.name }}
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                    <MapPin class="w-4 h-4 text-gray-400" />
                    {{ transfer.destination_warehouse?.name }}
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                    {{ formatDate(transfer.transfer_date) }}
                </td>
                <td class="px-6 py-4 text-center">
                    <span :class="getStatusColor(transfer.status)" class="px-2 py-1 text-xs font-medium rounded-full capitalize">
                    {{ statuses[transfer.status] || transfer.status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                    {{ transfer.creator?.name }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                    <Link :href="showTransfer(transfer.id)" class="p-2 text-gray-500 hover:text-blue-600">
                        <Eye class="w-4 h-4" />
                    </Link>
                    <template v-if="transfer.status === 'draft'">
                        <Link v-if="transfer.can_edit" :href="edit(transfer.id)" class="p-2 text-gray-500 hover:text-blue-600">
                        <Edit class="w-4 h-4" />
                        </Link>
                        <button v-if="transfer.can_delete" @click="confirmDelete(transfer)" class="p-2 text-gray-500 hover:text-red-600">
                        <Trash2 class="w-4 h-4" />
                        </button>
                    </template>
                    </div>
                </td>
                </tr>
                <tr v-if="transfers.data.length === 0">
                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                    No stock transfers found.
                </td>
                </tr>
            </tbody>
            </table>
        </div>
      </div>

      <Pagination :links="transfers.links" />

      <ConfirmationModal :show="showDeleteModal" title="Delete Transfer" @close="showDeleteModal = false" @confirm="deleteTransfer">
            <p>Are you sure you want to delete transfer <strong class="font-mono">{{ transferToDelete?.transfer_number }}</strong>?</p>
      </ConfirmationModal>
    </div>
  </AdminLayout>
</template>
