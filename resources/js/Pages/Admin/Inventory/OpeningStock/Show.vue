<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { index as openingStockIndex } from '@/actions/App/Http/Controllers/Admin/Inventory/OpeningStockController'
import { ArrowLeft, Package, Warehouse, User, Clock, Calendar, DollarSign } from 'lucide-vue-next'

interface OpeningStock {
    id: number
    quantity: string
    cost_price: string | null
    date: string
    notes: string | null
    created_at: string
    product: { id: number; name: string; sku: string }
    warehouse: { id: number; name: string }
    created_by: { name: string } | null
}

const props = defineProps<{
    openingStock: OpeningStock
}>()

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
const formatDateTime = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })
const formatCurrency = (amount: string | null) => amount ? parseFloat(amount).toLocaleString('en-US', { style: 'currency', currency: 'USD' }) : '-'
</script>

<template>
    <AdminLayout>
        <Head title="Opening Stock Details" />

        <div class="max-w-2xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex items-center gap-4">
                <Link :href="openingStockIndex()" class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Opening Stock Details</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">View initial inventory entry</p>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-sm p-6 text-white">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                        <Package class="w-8 h-8" />
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">{{ openingStock.product.sku }}</p>
                        <p class="text-2xl font-bold">{{ openingStock.product.name }}</p>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-blue-100 text-sm">Quantity</p>
                        <p class="text-2xl font-bold">{{ parseFloat(openingStock.quantity).toLocaleString() }}</p>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">Cost Price</p>
                        <p class="text-2xl font-bold">{{ formatCurrency(openingStock.cost_price) }}</p>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">Total Value</p>
                        <p class="text-2xl font-bold">
                            {{ openingStock.cost_price ? formatCurrency(String(parseFloat(openingStock.quantity) * parseFloat(openingStock.cost_price))) : '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm divide-y divide-gray-200 dark:divide-gray-700">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Entry Details</h2>
                    <dl class="space-y-4">
                        <div class="flex justify-between">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <Warehouse class="w-4 h-4" /> Warehouse
                            </dt>
                            <dd class="text-gray-900 dark:text-white font-medium">{{ openingStock.warehouse.name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <Calendar class="w-4 h-4" /> Opening Date
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ formatDate(openingStock.date) }}</dd>
                        </div>
                    </dl>
                </div>

                <div v-if="openingStock.notes" class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</h3>
                    <p class="text-gray-900 dark:text-white">{{ openingStock.notes }}</p>
                </div>

                <div class="p-6">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Audit Info</h3>
                    <dl class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <User class="w-4 h-4" /> Created by
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ openingStock.created_by?.name || 'System' }}</dd>
                        </div>
                        <div class="flex justify-between text-sm">
                            <dt class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                <Clock class="w-4 h-4" /> Created at
                            </dt>
                            <dd class="text-gray-900 dark:text-white">{{ formatDateTime(openingStock.created_at) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
