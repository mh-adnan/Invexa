<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { login as adminLogin } from '@/routes/admin'; // Fixed import to use admin routes
import { privacy, terms, about } from '@/routes/legal';
import { contact } from '@/routes'; // Keep contact route
import ThemeToggle from '@/Components/ThemeToggle.vue';

import Toast from '@/Components/Common/Toast.vue';
import { computed, onMounted } from 'vue';
import { Package, Facebook, Twitter, Instagram } from 'lucide-vue-next'; // Icons matching Welcome.vue + Socials

const props = defineProps<{
    fluid?: boolean;
}>();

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

onMounted(() => {
    const locale = (page.props as any).locale || 'en';
    const direction = locale === 'ar' ? 'rtl' : 'ltr';
    document.documentElement.setAttribute('dir', direction);
    localStorage.setItem('direction', direction);
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-950 font-sans selection:bg-brand-500 selection:text-white flex flex-col transition-colors duration-300">
        <Toast />

        <!-- Header (Matches Welcome.vue) -->
        <header class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border-b border-slate-200/60 dark:border-slate-800/60">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <!-- Branding -->
                <Link href="/" class="flex items-center gap-3 group">
                    <img v-if="logoUrl" :src="logoUrl" class="h-10 w-auto object-contain" :alt="businessSettings.business_name || 'Logo'" />
                    <div v-else class="p-2 rounded-xl bg-brand-500 text-white shadow-lg shadow-brand-500/20 group-hover:scale-110 transition-transform duration-300">
                        <Package class="w-6 h-6" />
                    </div>
                    <span class="text-xl font-black tracking-tight text-slate-900 dark:text-white">
                        {{ businessSettings.business_name || 'LBA Inventory' }}
                    </span>
                </Link>

                <div class="flex items-center gap-8">
                    <!-- Nav -->
                    <nav class="hidden md:flex items-center gap-8 text-sm font-bold text-slate-600 dark:text-slate-400">
                        <Link href="/" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">Home</Link>
                        <Link :href="about.url()" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">About Us</Link>
                        <Link :href="contact.url()" class="hover:text-brand-500 transition-colors underline-offset-8 decoration-2 hover:underline">Contact Us</Link>
                    </nav>

                    <!-- Actions -->
                    <div class="flex items-center gap-4">
                        <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 mx-2 hidden sm:block"></div>
                        <ThemeToggle />

                        <template v-if="user">

                        </template>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-grow pt-24 pb-12">
            <div :class="[fluid ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8']">
                <slot />
            </div>
        </main>

        <!-- Footer (Matches Welcome.vue) -->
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
                        <a v-if="businessSettings.social_facebook" :href="businessSettings.social_facebook" target="_blank" class="hover:text-brand-500 transition-colors"><Facebook class="w-5 h-5"/></a>
                        <a v-if="businessSettings.social_twitter" :href="businessSettings.social_twitter" target="_blank" class="hover:text-white transition-colors"><Twitter class="w-5 h-5"/></a>
                        <a v-if="businessSettings.social_instagram" :href="businessSettings.social_instagram" target="_blank" class="hover:text-pink-500 transition-colors"><Instagram class="w-5 h-5"/></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
