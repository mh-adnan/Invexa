<?php

namespace Database\Seeders;

use App\Models\BusinessSetting;
use Illuminate\Database\Seeder;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'privacy_policy',
                'value' => '
                    <div class="prose dark:prose-invert max-w-none">
                        <h1>Privacy Policy</h1>
                        <p class="lead">Your privacy is critically important to us. At Inventory Mastery, we have a few fundamental principles:</p>
                        <ul>
                            <li>We don\'t ask you for personal information unless we truly need it.</li>
                            <li>We don\'t share your personal information with anyone except to comply with the law, develop our products, or protect our rights.</li>
                            <li>We don\'t store personal information on our servers unless required for the on-going operation of one of our services.</li>
                        </ul>

                        <h2>1. Information We Collect</h2>
                        <p>We only collect information that is necessary for the operation of our service. This includes:</p>
                        <ul>
                            <li><strong>Account Information:</strong> Name, email address, and business details provided during registration.</li>
                            <li><strong>Usage Data:</strong> Information about how you use our platform, including log data and device information.</li>
                        </ul>

                        <h2>2. How We Use Your Information</h2>
                        <p>We use the information we collect to operate and improve our services, communicate with you, and ensure security. We do not sell your personal data to third parties.</p>

                        <h2>3. Data Security</h2>
                        <p>We take all reasonable measures to protect against the unauthorized access, use, alteration, or destruction of potentially personally-identifying and personally-identifying information.</p>

                        <h2>4. Changes to This Policy</h2>
                        <p>Inventory Mastery may change its Privacy Policy from time to time, and in Inventory Mastery\'s sole discretion. We encourage visitors to frequently check this page for any changes to its Privacy Policy.</p>
                    </div>',
                'type' => 'text',
            ],
            [
                'key' => 'terms_and_conditions',
                'value' => '
                    <div class="prose dark:prose-invert max-w-none">
                        <h1>Terms of Service</h1>
                        <p class="lead">Please read these Terms of Service ("Terms", "Terms of Service") carefully before using the Inventory Mastery website and service operated by us.</p>

                        <h2>1. Acceptance of Terms</h2>
                        <p>By accessing or using the Service you agree to be bound by these Terms. If you disagree with any part of the terms then you may not access the Service.</p>

                        <h2>2. Accounts</h2>
                        <p>When you create an account with us, you must provide us information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account on our Service.</p>

                        <h2>3. Intellectual Property</h2>
                        <p>The Service and its original content, features, and functionality are and will remain the exclusive property of Inventory Mastery and its licensors. The Service is protected by copyright, trademark, and other laws of both the specific country and foreign countries.</p>

                        <h2>4. Termination</h2>
                        <p>We may terminate or suspend access to our Service immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.</p>

                        <h2>5. Limitation of Liability</h2>
                        <p>In no event shall Inventory Mastery, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses.</p>
                    </div>',
                'type' => 'text',
            ],
            [
                'key' => 'about_us',
                'value' => '
                    <div class="prose dark:prose-invert max-w-none">
                        <h1>About Inventory Mastery</h1>
                        <p class="lead">We are building the operating system for modern commerce.</p>

                        <h2>Our Mission</h2>
                        <p>Our mission is to empower businesses of all sizes to manage their inventory with the same precision and efficiency as the world\'s largest enterprises. We believe that better inventory management leads to less waste, higher profitability, and happier customers.</p>

                        <h2>Who We Are</h2>
                        <p>Founded in 2024, Inventory Mastery is a team of engineers, designers, and supply chain experts passionate about solving complex logistical problems with elegant software solutions.</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 my-12 not-prose">
                            <div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
                                <h3 class="text-xl font-bold mb-2">Innovation</h3>
                                <p class="text-slate-600 dark:text-slate-400">We constantly push the boundaries of what\'s possible in inventory tech.</p>
                            </div>
                            <div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
                                <h3 class="text-xl font-bold mb-2">Reliability</h3>
                                <p class="text-slate-600 dark:text-slate-400">Our platform is built for 99.99% uptime and data integrity.</p>
                            </div>
                            <div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700">
                                <h3 class="text-xl font-bold mb-2">Simplicity</h3>
                                <p class="text-slate-600 dark:text-slate-400">We turn complex workflows into intuitive, easy-to-use interfaces.</p>
                            </div>
                        </div>

                        <h2>Contact Us</h2>
                        <p>We love hearing from our users. Whether you have a question about features, trials, pricing, or need a demo, our team is ready to answer all your questions.</p>
                    </div>',
                'type' => 'text',
            ],
        ];

        foreach ($settings as $setting) {
            BusinessSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                ]
            );
        }
    }
}
