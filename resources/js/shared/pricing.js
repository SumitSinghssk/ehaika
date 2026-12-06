export function setupPricing(root = document) {
    root.querySelectorAll('.ps-content .ps-pricing:not(.ps-pricing--ready)').forEach((block) => {
        const options = Array.from(block.querySelectorAll('[data-billing-opt]'));

        options.forEach((option) => {
            option.addEventListener('click', () => {
                block.dataset.billing = option.dataset.billingOpt;
                options.forEach((other) => other.setAttribute('aria-pressed', String(other === option)));
            });
        });

        block.classList.add('ps-pricing--ready');
    });
}
