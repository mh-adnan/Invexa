<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Package,
    Zap,
    ArrowRight,
    Box,
    ShoppingCart,
    BarChart3,
    CheckCircle2,
    Lock,
    Globe
} from 'lucide-vue-next';
import ThemeToggle from '@/Components/ThemeToggle.vue';

import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const businessSettings = computed(() => (page.props.branding as any)?.business_settings || {});
const logoUrl = computed(() => {
    const logo = businessSettings.value.business_logo || businessSettings.value.logo_url;
    if (!logo) return null;
    return logo.startsWith('http') ? logo : '/storage/' + logo;
});

const user = computed(() => (page.props as any).auth?.user);
const dashboardUrl = computed(() => {
    if (!user.value) return '#';
    return user.value.type === 'admin' || user.value.type === 'super-admin'
        ? '/admin/dashboard'
        : '/dashboard';
});

import { login as adminLogin } from '@/routes/admin';
import { privacy, terms, about } from '@/routes/legal';
import { contact } from '@/routes';

</script>

<template>
    <Head title="Inventory Mastery - Smart Inventory Management" />

    <div class="min-h-screen bg-slate-50 dark:bg-slate-950 font-sans selection:bg-brand-500 selection:text-white">
        <!-- Header -->
        <header class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-b border-slate-200/60 dark:border-slate-800/60">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3 group">
                    <img v-if="logoUrl" :src="logoUrl" class="h-10 w-auto object-contain" :alt="businessSettings.business_name || 'Logo'" />
                    <div v-else class="p-2 rounded-xl bg-brand-500 text-white shadow-lg shadow-brand-500/20 group-hover:scale-110 transition-transform duration-300">
                        <Package class="w-6 h-6" />
                    </div>
                    <span class="text-xl font-black tracking-tight text-slate-900 dark:text-white">
                        {{ businessSettings.business_name || 'LBA Inventory' }}
                    </span>
                </div>

                <div class="flex items-center gap-8">
                    <nav class="hidden md:flex items-center gap-8 text-sm font-bold text-slate-600 dark:text-slate-400">
                        <Link href="/" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">Home</Link>
                        <Link :href="about.url()" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">About Us</Link>
                        <Link :href="contact.url()" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">Contact Us</Link>
                    </nav>

                    <div class="flex items-center gap-4">
                        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-2 hidden sm:block"></div>
                        <ThemeToggle />

                        <template v-if="user">

                        </template>
                    </div>
                </div>
            </div>
        </header>

        <main class="pt-20">
            <!-- Hero -->
            <section class="relative px-6 py-24 lg:py-40 overflow-hidden">
                <div class="absolute top-0 right-0 -z-10 w-[600px] h-[600px] bg-brand-500/10 blur-[150px] rounded-full translate-x-1/2 -translate-y-1/2 opacity-50"></div>
                <div class="absolute bottom-0 left-0 -z-10 w-[600px] h-[600px] bg-indigo-500/10 blur-[150px] rounded-full -translate-x-1/2 translate-y-1/2 opacity-50"></div>

                <div class="max-w-7xl mx-auto text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400 text-[10px] font-black uppercase tracking-[0.2em] mb-8 border border-brand-100 dark:border-brand-800 animate-fade-in-down">
                        <Zap class="w-3 h-3 fill-brand-600 dark:fill-brand-400" />
                        Next Gen Asset Tracking
                    </div>
                    <h1 class="text-5xl lg:text-[5.5rem] font-black tracking-tighter text-slate-900 dark:text-white mb-8 leading-[0.9] animate-fade-in">
                        Inventory Intelligence <br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 via-indigo-500 to-purple-600">Reimagined.</span>
                    </h1>
                    <p class="max-w-2xl mx-auto text-lg lg:text-xl text-slate-500 dark:text-slate-400 font-medium leading-relaxed mb-12 animate-fade-in delay-100">
                        Master your stock flow with real-time analytics, automated purchase workflows, and a premium interface designed for high-performance teams.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-6 animate-fade-in delay-200">
                        <a :href="user ? dashboardUrl : adminLogin.url()" class="w-full sm:w-auto px-10 py-5 bg-brand-500 hover:bg-brand-400 text-white font-black rounded-2xl shadow-2xl shadow-brand-500/30 transition-all flex items-center justify-center gap-3 group">
                            {{ user ? 'Go to Dashboard' : 'Explore Dashboard' }}
                            <ArrowRight class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                        </a>

                    </div>
                </div>
            </section>

            <!-- Mock Dashboard Frame -->
            <section id="dashboard" class="px-6 pb-24 lg:pb-40 animate-fade-in delay-300">
                <div class="max-w-6xl mx-auto">
                    <div class="relative rounded-[3rem] p-4 bg-slate-200/50 dark:bg-slate-800/30 backdrop-blur-3xl border border-white dark:border-slate-700/50 shadow-2xl">
                        <div class="rounded-[2rem] bg-white dark:bg-slate-950 overflow-hidden shadow-inner border border-slate-200/50 dark:border-slate-800/50">
                            <!-- Visual placeholder of the redesigned dashboard -->
                            <div class="aspect-video bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-950 p-8">
                                <div class="grid grid-cols-4 gap-4 mb-8">
                                    <div v-for="i in 4" :key="i" class="h-24 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 p-4 shadow-sm">
                                        <div class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 mb-3"></div>
                                        <div class="w-1/2 h-2 rounded-full bg-slate-100 dark:bg-slate-800 mb-2"></div>
                                        <div class="w-3/4 h-3 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-12 gap-6 h-[400px]">
                                    <div class="col-span-8 rounded-[2rem] bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 p-6 shadow-sm">
                                        <div class="flex items-center justify-between mb-8 text-slate-300">
                                            <div class="w-32 h-4 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                            <div class="w-16 h-4 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                        </div>
                                        <div class="space-y-4">
                                            <div v-for="i in 5" :key="i" class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-800/50 text-slate-400 p-2">
                                                    <Box class="w-full h-full" />
                                                </div>
                                                <div class="flex-1 space-y-2">
                                                    <div class="w-1/3 h-2.5 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                                                    <div class="w-1/4 h-2 rounded-full bg-slate-50 dark:bg-slate-800/30"></div>
                                                </div>
                                                <div class="w-12 h-6 rounded-lg bg-emerald-50 dark:bg-emerald-900/20"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-4 space-y-6">
                                        <div class="h-1/2 rounded-[2rem] bg-brand-500 p-6 flex flex-col">
                                             <div class="w-10 h-10 rounded-2xl bg-white/20 mb-4 flex items-center justify-center">
                                                 <ShoppingCart class="w-6 h-6 text-white" />
                                             </div>
                                             <div class="w-3/4 h-4 rounded-full bg-white/20 mb-6"></div>
                                             <div class="mt-auto space-y-3">
                                                 <div v-for="i in 2" :key="i" class="w-full h-10 rounded-xl bg-white/10 border border-white/10"></div>
                                             </div>
                                        </div>
                                        <div class="h-[calc(50%-24px)] rounded-[2rem] bg-white dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 p-6 shadow-sm">
                                            <div class="w-1/2 h-3 bg-slate-100 dark:bg-slate-800 rounded-full mb-6"></div>
                                            <div class="w-full h-2 bg-slate-100 dark:bg-slate-800 rounded-full mb-2">
                                                <div class="w-3/4 h-full bg-indigo-500 rounded-full shadow-[0_0_15px_rgba(99,102,241,0.5)]"></div>
                                            </div>
                                            <div class="w-full h-12 bg-slate-50 dark:bg-slate-800/50 rounded-2xl mt-4"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Grid -->
            <section id="features" class="px-6 py-32 bg-white dark:bg-slate-900/50 border-y border-slate-200/50 dark:border-slate-800/40">
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-24">
                        <div class="max-w-xl">
                            <h2 class="text-3xl lg:text-5xl font-black text-slate-900 dark:text-white mb-6 uppercase tracking-tight">Powerful <span class="text-brand-500 italic">Core</span> Modules</h2>
                            <p class="text-slate-500 dark:text-slate-400 font-medium text-lg leading-relaxed">
                                Built for complex warehouse environments. Our modular architecture ensures precision at every step of your supply chain.
                            </p>
                        </div>
                        <div class="flex shrink-0">
                            <Link href="/login" class="text-brand-500 font-black flex items-center gap-2 group text-sm uppercase tracking-widest">
                                View Full Feature List
                                <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                            </Link>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
                        <div class="group">
                            <div class="w-20 h-20 rounded-3xl bg-brand-500 flex items-center justify-center text-white shadow-2xl shadow-brand-500/40 mb-10 group-hover:-translate-y-2 transition-transform duration-500">
                                <Box class="w-10 h-10" />
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-6 uppercase tracking-tighter">Inventory Control</h3>
                            <p class="text-slate-500 dark:text-slate-400 leading-normal font-medium text-[15px]">
                                Multi-warehouse management with sub-location support. Track everything via Batch, Serial, or QR codes with millimeter precision.
                            </p>
                        </div>
                        <div class="group">
                            <div class="w-20 h-20 rounded-3xl bg-indigo-500 flex items-center justify-center text-white shadow-2xl shadow-indigo-500/40 mb-10 group-hover:-translate-y-2 transition-transform duration-500">
                                <ShoppingCart class="w-10 h-10" />
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-6 uppercase tracking-tighter">Supply Chain</h3>
                            <p class="text-slate-500 dark:text-slate-400 leading-normal font-medium text-[15px]">
                                Automated Purchase Orders with status workflows. Manage suppliers, inbound receipts, and quality control in a single flow.
                            </p>
                        </div>
                        <div class="group">
                            <div class="w-20 h-20 rounded-3xl bg-rose-500 flex items-center justify-center text-white shadow-2xl shadow-rose-500/40 mb-10 group-hover:-translate-y-2 transition-transform duration-500">
                                <BarChart3 class="w-10 h-10" />
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-6 uppercase tracking-tighter">Real-time Data</h3>
                            <p class="text-slate-500 dark:text-slate-400 leading-normal font-medium text-[15px]">
                                Dynamic valuation reports and predictive low-stock alerts. Leverage data to optimize your working capital and eliminate waste.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Trust Section -->
            <section class="py-24 px-6">
                <div class="max-w-7xl mx-auto">
                    <div class="rounded-[4rem] bg-indigo-600 p-12 lg:p-24 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
                        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12 text-center lg:text-left">
                            <div class="max-w-2xl">
                                <h2 class="text-4xl lg:text-6xl font-black text-white mb-8 tracking-tighter leading-tight">Scale your operation with confidence.</h2>
                                <div class="grid grid-cols-2 gap-8">
                                    <div class="flex items-center gap-4 text-white/80 font-bold">
                                        <CheckCircle2 class="w-6 h-6 text-brand-400" />
                                        <span>Enterprise Security</span>
                                    </div>
                                    <div class="flex items-center gap-4 text-white/80 font-bold">
                                        <Globe class="w-6 h-6 text-brand-400" />
                                        <span>Cloud Sync</span>
                                    </div>
                                    <div class="flex items-center gap-4 text-white/80 font-bold">
                                        <Lock class="w-6 h-6 text-brand-400" />
                                        <span>Role Based Access</span>
                                    </div>
                                    <div class="flex items-center gap-4 text-white/80 font-bold">
                                        <Package class="w-6 h-6 text-brand-400" />
                                        <span>Unlimited Assets</span>
                                    </div>
                                </div>
                            </div>
                            <a :href="adminLogin.url()" class="px-12 py-6 bg-white text-indigo-600 font-black rounded-3xl shadow-xl hover:scale-105 active:scale-95 transition-all text-xl">
                                Join Now
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-slate-950 text-white pt-32 pb-12 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col lg:flex-row justify-between items-start gap-12 mb-32">
                    <div class="max-w-sm space-y-8">
                        <div class="flex items-center gap-3">
                            <img v-if="logoUrl" :src="logoUrl" class="h-10 w-auto object-contain brightness-0 invert" :alt="businessSettings.business_name || 'Logo'" />
                            <Package v-else class="w-10 h-10 text-brand-500" />
                            <span class="text-3xl font-black tracking-tight uppercase">
                                {{ businessSettings.business_name || 'Mastery' }}
                            </span>
                        </div>
                        <p class="text-slate-400 font-medium text-lg">
                            Elevating inventory management standards for modern businesses worldwide. Precision, automated.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-12 lg:gap-24">
                        <div class="space-y-6 text-sm">
                            <p class="font-black uppercase tracking-[0.2em] text-slate-600">Company</p>
                            <ul class="space-y-4 font-bold text-slate-300">
                                <li><Link :href="about.url()" class="hover:text-brand-500 transition-colors">About Us</Link></li>
                                <li><Link :href="contact.url()" class="hover:text-brand-500 transition-colors">Contact Us</Link></li>
                            </ul>
                        </div>
                        <div class="space-y-6 text-sm">
                            <p class="font-black uppercase tracking-[0.2em] text-slate-600">Legal</p>
                            <ul class="space-y-4 font-bold text-slate-300">
                                <li><Link :href="privacy.url()" class="hover:text-brand-500 transition-colors">Privacy Policy</Link></li>
                                <li><Link :href="terms.url()" class="hover:text-brand-500 transition-colors">Terms & Conditions</Link></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="pt-8 border-t border-slate-900 flex flex-col sm:flex-row justify-between items-center gap-8 text-[10px] font-black uppercase tracking-[0.3em] text-slate-600">
                    <p>&copy; {{ new Date().getFullYear() }} {{ businessSettings.business_name || 'Inventory Mastery System' }}. All rights reserved.</p>
                    <div class="flex gap-8">
                        <a href="#" class="hover:text-brand-500 transition-colors">Dribbble</a>
                        <a href="#" class="hover:text-white transition-colors">Github</a>
                        <a href="#" class="hover:text-indigo-400 transition-colors">Twitter</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 1.2s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.animate-fade-in-down {
    animation: fadeInDown 1s cubic-bezier(0.16, 1, 0.3, 1) both;
}

.delay-100 { animation-delay: 0.1s; }
.delay-200 { animation-delay: 0.2s; }
.delay-300 { animation-delay: 0.3s; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

html {
    scroll-behavior: smooth;
}
</style>
