<script setup lang="ts">
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { usePage, Link, Head } from '@inertiajs/vue3';
import {
    TrendingUp,
    TrendingDown,
    Users,
    Activity,
    ArrowUpRight,
    Clock,
    CheckCircle2,
    AlertCircle,
    Settings,
    Plus,
    Zap,
    Calendar,
    Package,
    ShoppingCart,
    DollarSign,
    Box,
    ArrowRightLeft,
    AlertTriangle
} from 'lucide-vue-next';
import { computed, markRaw } from 'vue';
import admin from '@/routes/admin';

const page = usePage();

// Props from backend
const props = defineProps<{
    stats: {
        users: number;
        products: number;
        customers: number;
        low_stock: number;
        inventory_value: number;
        pending_purchase_orders: number;
    };
    recentActivity: Array<{
        id: number;
        user: string;
        description: string;
        event: string;
        subject_type: string;
        subject_id: number;
        created_at: string;
    }>;
    recentMovements: Array<{
        id: number;
        product: string;
        warehouse: string;
        quantity: number;
        type: string;
        created_at: string;
    }>;
}>();

// Get user info
const user = computed(() => (page.props as any).auth?.user);
const greeting = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) return 'Good Morning';
    if (hour < 17) return 'Good Afternoon';
    return 'Good Evening';
});

// Stats cards with real data
const statsCards = computed(() => [
    {
        title: 'Inventory Value',
        value: `$${Number(props.stats?.inventory_value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`,
        change: 'Total assets',
        trend: 'up',
        icon: markRaw(DollarSign),
        bgGradient: 'from-emerald-500 to-teal-600',
    },
    {
        title: 'Low Stock Alert',
        value: props.stats?.low_stock?.toString() || '0',
        change: 'Needs attention',
        trend: props.stats?.low_stock > 0 ? 'down' : 'up',
        icon: markRaw(AlertTriangle),
        bgGradient: 'from-rose-500 to-orange-600',
    },
    {
        title: 'Total Products',
        value: props.stats?.products?.toLocaleString() || '0',
        change: 'Active SKUs',
        trend: 'up',
        icon: markRaw(Package),
        bgGradient: 'from-indigo-500 to-indigo-600',
    },
    {
        title: 'Pending Orders',
        value: props.stats?.pending_purchase_orders?.toString() || '0',
        change: 'Purchase orders',
        trend: 'up',
        icon: markRaw(ShoppingCart),
        bgGradient: 'from-amber-500 to-orange-600',
    },
]);

// Quick actions
const quickActions = [
    {
        title: 'Add Product',
        description: 'Register new inventory item',
        icon: markRaw(Plus),
        href: admin.inventory.products.create.url(),
        color: 'emerald',
    },
    {
        title: 'Inbound Shipment',
        description: 'Receive goods from supplier',
        icon: markRaw(Box),
        href: admin.purchase.receives.index.url(),
        color: 'indigo',
    },
    {
        title: 'Transfer Stock',
        description: 'Move items between warehouses',
        icon: markRaw(ArrowRightLeft),
        href: admin.inventory.transfers.create.url(),
        color: 'amber',
    },
];

// Icon and color mapping for activity events
const getActivityMeta = (event: string) => {
    switch (event) {
        case 'created':
            return { icon: markRaw(Plus), color: 'emerald' };
        case 'updated':
            return { icon: markRaw(Settings), color: 'amber' };
        case 'deleted':
            return { icon: markRaw(AlertCircle), color: 'rose' };
        case 'login':
            return { icon: markRaw(Users), color: 'indigo' };
        default:
            return { icon: markRaw(Activity), color: 'sky' };
    }
};

// Process recent activity from backend
const activityList = computed(() => {
    return (props.recentActivity || []).map(item => ({
        ...item,
        ...getActivityMeta(item.event),
    }));
});
const generateReport = () => {
    window.location.href = route('admin.dashboard.report');
};
</script>

<template>
    <Head title="Dashboard" />
    <AdminLayout>
        <div class="p-6 space-y-8 animate-fade-in relative z-0">
            <!-- Background Glows -->
            <div class="absolute top-0 right-0 -z-10 w-96 h-96 bg-brand-500/5 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-0 left-0 -z-10 w-96 h-96 bg-indigo-500/5 blur-[120px] rounded-full"></div>

            <!-- Header Section -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-1">
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        {{ greeting }}, <span class="text-brand-600 dark:text-brand-400 font-black">{{ user?.name?.split(' ')[0] || 'Admin' }}</span>! 📦
                    </h1>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">
                        Your inventory ecosystem is operating <span class="text-emerald-600 dark:text-emerald-400 font-bold italic underline decoration-emerald-200 dark:decoration-emerald-800">optimally</span> today.
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 px-5 py-2.5 bg-white dark:bg-slate-800/50 backdrop-blur-xl rounded-2xl border border-slate-200/60 dark:border-slate-700/50 shadow-sm transition-all hover:shadow-md">
                        <div class="p-2 rounded-lg bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400">
                            <Calendar class="w-4 h-4" />
                        </div>
                        <div class="text-sm">
                            <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest leading-none">Status Date</p>
                            <p class="text-slate-700 dark:text-slate-200 font-bold mt-0.5">
                                {{ new Date().toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div
                    v-for="(stat, index) in statsCards"
                    :key="index"
                    class="group relative bg-white/70 dark:bg-slate-800/40 backdrop-blur-xl rounded-[2rem] border border-slate-200/60 dark:border-slate-700/50 p-5 hover:border-brand-500/30 transition-all duration-500 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-brand-500/10 hover:-translate-y-1"
                >
                    <!-- Glossy Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-white/10 dark:via-white/2 dark:to-white/5 pointer-events-none"></div>

                    <div class="relative flex flex-col h-full gap-4">
                        <div class="flex items-start justify-between">
                            <div :class="`p-3 rounded-2xl bg-gradient-to-br ${stat.bgGradient} text-white shadow-xl group-hover:scale-110 transition-transform duration-500 shrink-0`">
                                <component :is="stat.icon" class="w-5 h-5" />
                            </div>
                            <div
                                class="flex items-center gap-1 px-2 py-1 rounded-full text-[10px] font-black uppercase tracking-wider max-w-[60%] text-right"
                                :class="stat.trend === 'up'
                                    ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400'
                                    : 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400'"
                            >
                                <component :is="stat.trend === 'up' ? TrendingUp : TrendingDown" class="w-3 h-3 shrink-0" />
                                <span class="truncate">{{ stat.change }}</span>
                            </div>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-[0.15em] mb-1 leading-none truncate">{{ stat.title }}</p>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white transition-all group-hover:tracking-tight leading-tight break-all">{{ stat.value }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">

                <!-- Center Column: Movements & Activity -->
                <div class="xl:col-span-8 space-y-8">

                    <!-- Recent Movements -->
                    <div class="bg-white/50 dark:bg-slate-800/30 backdrop-blur-xl rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700/50 p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-4">
                                <div class="p-3 rounded-2xl bg-brand-500 text-white">
                                    <ArrowRightLeft class="w-5 h-5" />
                                </div>
                                <div>
                                    <h2 class="text-xl font-black text-slate-900 dark:text-white">Stock Movements</h2>
                                    <p class="text-xs text-slate-500 font-medium">Real-time inventory flow tracking</p>
                                </div>
                            </div>
                            <Link :href="admin.inventory.stock.movements.url()" class="text-xs font-bold text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300 uppercase tracking-widest py-2 px-4 rounded-xl hover:bg-brand-50 dark:hover:bg-brand-900/40 transition-all">
                                History
                            </Link>
                        </div>

                        <div class="space-y-2">
                            <div v-for="movement in recentMovements" :key="movement.id"
                                class="group flex items-center justify-between p-5 rounded-[1.5rem] bg-white dark:bg-slate-900/40 border border-transparent hover:border-slate-200 dark:hover:border-slate-700/50 hover:shadow-lg transition-all duration-300"
                            >
                                <div class="flex items-center gap-5">
                                    <div :class="`p-3 rounded-2xl ${movement.type === 'in' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400'}`">
                                        <TrendingUp v-if="movement.type === 'in'" class="w-5 h-5" />
                                        <TrendingDown v-else class="w-5 h-5" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-slate-900 dark:text-white truncate">{{ movement.product }}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ movement.warehouse }}</span>
                                            <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                                            <span class="text-[11px] font-bold italic text-slate-400">{{ movement.created_at }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p :class="`text-lg font-black ${movement.type === 'in' ? 'text-emerald-600' : 'text-amber-600'}`">
                                        {{ movement.type === 'in' ? '+' : '-' }}{{ Math.abs(movement.quantity) }}
                                    </p>
                                    <p class="text-[10px] font-black uppercase text-slate-400 tracking-tighter">{{ movement.type === 'in' ? 'Restocked' : 'Dispatched' }}</p>
                                </div>
                            </div>
                        </div>

                        <div v-if="recentMovements.length === 0" class="text-center py-16">
                            <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white dark:border-slate-700">
                                <ArrowRightLeft class="w-8 h-8 text-slate-300" />
                            </div>
                            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No Recent Traffic</p>
                        </div>
                    </div>

                    <!-- System Activity Log (Condensed) -->
                    <div class="bg-white/50 dark:bg-slate-800/30 backdrop-blur-xl rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700/50 p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-8">
                            <h2 class="text-xl font-black text-slate-900 dark:text-white">Admin Activity</h2>
                            <Link :href="admin.activity_logs.index.url()" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 hover:text-brand-500 transition-colors">
                                Detailed Audit
                            </Link>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div v-for="activity in activityList" :key="activity.id"
                                class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/20 border border-slate-100 dark:border-slate-800/50 transition-all hover:bg-white dark:hover:bg-slate-800"
                            >
                                <div :class="`w-8 h-8 rounded-full flex items-center justify-center bg-${activity.color}-100 dark:bg-${activity.color}-900/30 text-${activity.color}-600 dark:text-${activity.color}-400 text-[10px]`">
                                    <component :is="activity.icon" class="w-4 h-4" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] leading-tight text-slate-600 dark:text-slate-400">
                                        <b class="text-slate-900 dark:text-white">{{ activity.user }}</b> {{ activity.description }}
                                    </p>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 tracking-tighter">{{ activity.created_at }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Quick Actions & Status -->
                <div class="xl:col-span-4 space-y-8">

                    <!-- Quick Actions -->
                    <div class="bg-slate-900 dark:bg-brand-600 rounded-[2.5rem] p-8 text-white shadow-2xl relative overflow-hidden group">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 opacity-10 group-hover:scale-110 transition-transform duration-1000">
                            <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                <path d="M0 0 L100 0 L100 100 L0 100 Z" fill="none" stroke="white" stroke-width="0.1" stroke-dasharray="1,1" />
                            </svg>
                        </div>

                        <div class="relative">
                            <div class="flex items-center justify-between mb-8">
                                <h2 class="text-xl font-black">Quick Ops</h2>
                                <Zap class="w-6 h-6 text-amber-400 fill-amber-400 animate-pulse" />
                            </div>

                            <div class="space-y-4">
                                <Link
                                    v-for="(action, index) in quickActions"
                                    :key="index"
                                    :href="action.href"
                                    class="flex items-center gap-4 p-5 rounded-2xl bg-white/10 hover:bg-white/20 transition-all group/btn border border-white/5"
                                >
                                    <div class="p-3 rounded-xl bg-white/10 text-white group-hover/btn:scale-110 transition-transform">
                                        <component :is="action.icon" class="w-5 h-5" />
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-sm leading-none">{{ action.title }}</p>
                                        <p class="text-[10px] text-white/50 mt-1.5 font-medium">{{ action.description }}</p>
                                    </div>
                                    <ArrowUpRight class="w-4 h-4 text-white/30 group-hover/btn:text-white transition-all transform group-hover/btn:translate-x-1 group-hover/btn:-translate-y-1" />
                                </Link>
                            </div>

                            <button
                                @click="generateReport"
                                class="w-full mt-6 py-4 rounded-2xl bg-brand-500 hover:bg-brand-400 dark:bg-slate-900 dark:hover:bg-slate-800 text-white font-black text-sm transition-all shadow-xl active:scale-95"
                            >
                                Generate Daily Report
                            </button>
                        </div>
                    </div>

                    <!-- System Pulse -->
                    <div class="bg-white/50 dark:bg-slate-800/30 backdrop-blur-xl rounded-[2.5rem] border border-slate-200/60 dark:border-slate-700/50 p-8 shadow-sm">
                        <div class="flex items-center justify-between mb-8">
                            <h2 class="text-lg font-black text-slate-900 dark:text-white">Pulse</h2>
                            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-900/30">
                                <div class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </div>
                                <span class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 uppercase tracking-widest">Active</span>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="relative">
                                <div class="flex justify-between mb-2">
                                    <span class="text-[11px] font-black text-slate-400 uppercase tracking-widest leading-none">Healthy Stock</span>
                                    <span class="text-[11px] font-black text-slate-900 dark:text-white">{{ stats.products - stats.low_stock }}/{{ stats.products }}</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div
                                        class="h-full bg-brand-500 rounded-full transition-all duration-1000"
                                        :style="{ width: `${((stats.products - stats.low_stock) / (stats.products || 1)) * 100}%` }"
                                    ></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-4 rounded-3xl bg-slate-50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800/50">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Users</p>
                                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.users }}</p>
                                </div>
                                <div class="p-4 rounded-3xl bg-slate-50 dark:bg-slate-900/30 border border-slate-100 dark:border-slate-800/50">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Customers</p>
                                    <p class="text-xl font-black text-slate-900 dark:text-white">{{ stats.customers }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Custom shadow for premium feel */
.shadow-premium {
    shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}
</style>
