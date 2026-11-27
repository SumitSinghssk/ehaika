<?php

namespace Database\Seeders;

use App\Enums\CommonStatusEnum;
use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Privacy Policy and Terms of Service written for Ethaika.
 *
 * The pages on ethaika.com are empty, so this is the starting text. It replaces a page only
 * when the page is missing, empty, or still holds the starter-kit placeholder text, so any
 * wording edited in Admin is kept. Have it reviewed by your legal adviser before launch.
 *
 * Links are relative ("contact-us") so they work on any domain or sub-folder install.
 */
class EthaikaLegalPagesSeeder extends Seeder
{
    private const PLACEHOLDER_MARKERS = ['Laravel', 'example.com', 'my-business-master', 'laravel-starter-kit'];

    public function run(): void
    {
        foreach ($this->pages() as $slug => [$title, $content]) {
            $page = Page::where('slug', $slug)->first();

            if ($page && ! $this->isPlaceholder($page->content)) {
                $this->command?->info("{$title}: kept the existing text.");

                continue;
            }

            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => $content,
                'status' => CommonStatusEnum::ACTIVE->value,
                'published_at' => $page?->published_at ?? now(),
            ]);

            $this->command?->info("{$title}: written.");
        }
    }

    private function isPlaceholder(?string $content): bool
    {
        return blank(strip_tags((string) $content)) || str_contains((string) $content, '{{') || collect(self::PLACEHOLDER_MARKERS)->contains(fn ($m) => str_contains((string) $content, $m));
    }

    private function pages(): array
    {
        return [
            'privacy-policy' => ['Privacy Policy', <<<'HTML'
<p>This Privacy Policy explains how Ethaika (“we”, “us”) collects, uses and protects personal information when you visit ethaika.com, book a demo or contact us.</p>

<h2>Information We Collect</h2>
<p>We only collect information you choose to give us, and basic technical data needed to run the website:</p>
<ul>
<li><strong>Contact details</strong> such as your name, work email, company and phone number when you submit our <a href="contact-us">contact form</a> or request a demo.</li>
<li><strong>Enquiry details</strong> you share with us, such as your AI use case, the models and platforms you work with, and any risk or compliance questions.</li>
<li><strong>Technical data</strong> such as IP address, browser type and pages visited, collected through server logs and analytics.</li>
</ul>

<h2>How We Use Your Information</h2>
<ul>
<li>To respond to your enquiry and arrange a demo or pilot.</li>
<li>To operate, secure and improve our website.</li>
<li>To meet legal, accounting and security obligations.</li>
</ul>
<p>We do not sell your personal information, and we never add you to a marketing list without your consent.</p>

<h2>The Ethaika Platform</h2>
<p>This policy covers our website. Data that customers process through the Ethaika platform, such as simulation data, prompts, AI responses and evaluation results, is governed by the agreement with that customer. The platform can be deployed within your own security guardrails, including VPC and on-premise environments, with data encrypted at rest and in transit.</p>

<h2>Legal Basis for Processing</h2>
<p>Where data protection laws such as the GDPR apply, we process personal data on the basis of your consent, to take steps at your request before entering into a contract, to comply with legal obligations, or for our legitimate interests in running and improving our business.</p>

<h2>Sharing Your Information</h2>
<p>We share information only with trusted service providers who help us run our business, such as hosting, email and analytics providers, and only as needed for those services. We may also disclose information if required by law.</p>

<h2>Data Retention</h2>
<p>We keep enquiry information for as long as needed to respond to you and manage any resulting business relationship, and then delete or anonymise it unless we must keep it for legal reasons.</p>

<h2>Your Rights</h2>
<p>Depending on where you live, you may have the right to access, correct, delete or export your personal data, and to object to or restrict certain processing. To make a request, send us a message through our <a href="contact-us">contact form</a>.</p>

<h2>Security</h2>
<p>We use appropriate technical and organisational measures to protect your information, including encrypted connections and restricted access. No method of transmission over the internet is completely secure, but we work hard to protect your data.</p>

<h2>Changes to This Policy</h2>
<p>We may update this policy from time to time. The “Last updated” date at the top of this page shows when it was last revised.</p>

<h2>Contact Us</h2>
<p>Questions about this policy or how we handle your data? Reach us through our <a href="contact-us">contact form</a>.</p>
HTML],
            'terms-of-service' => ['Terms of Service', <<<'HTML'
<p>These Terms of Service govern your use of the Ethaika website at ethaika.com. By using this website you agree to these terms. If you do not agree, please do not use the website.</p>

<h2>Use of the Website</h2>
<p>You may browse and use this website for lawful purposes only. You must not attempt to disrupt the website, gain unauthorised access to our systems, or use the website to send spam or harmful content.</p>

<h2>Intellectual Property</h2>
<p>All content on this website, including text, graphics, logos, product screenshots and the Ethaika launch film, is owned by Ethaika or its licensors unless stated otherwise. You may share links to our content, but you may not copy or republish it for commercial purposes without our written permission.</p>

<h2>The Ethaika Platform</h2>
<p>Information on this website about the Ethaika platform, including features, metrics and screenshots, is for general guidance and may be illustrative. It does not form an offer or contract. Use of the platform, including demos and pilots, is governed by a separate written agreement between you and Ethaika, which takes precedence over these terms.</p>

<h2>Enquiries and Demo Requests</h2>
<p>When you contact us through the <a href="contact-us">contact form</a>, you confirm that the information you provide is accurate and that you are authorised to share it. How we handle that information is described in our <a href="privacy-policy">Privacy Policy</a>.</p>

<h2>Third-Party Links and Names</h2>
<p>This website may link to, or mention, third-party services such as AI model providers and evaluation frameworks. Their names and logos belong to their owners. We are not responsible for their content or practices, and a mention or link does not imply endorsement.</p>

<h2>Disclaimer</h2>
<p>This website is provided “as is”. While we work to keep it accurate and available, we make no guarantees that it will be error-free or uninterrupted.</p>

<h2>Limitation of Liability</h2>
<p>To the fullest extent permitted by law, Ethaika is not liable for any indirect or consequential loss arising from your use of this website.</p>

<h2>Changes to These Terms</h2>
<p>We may update these terms from time to time. Continued use of the website after changes are published means you accept the updated terms.</p>

<h2>Contact</h2>
<p>Questions about these terms? Reach us through our <a href="contact-us">contact form</a>.</p>
HTML],
        ];
    }
}
