<?php

return [
    /*
    |--------------------------------------------------------------------------
    | LedgerGenie Pricing Configuration
    |--------------------------------------------------------------------------
    |
    | Centralized configuration for CPA Partner and Business pricing plans,
    | trial offers, discounts, and billing terms.
    |
    */

    'cpa_starter' => [
        'badge' => 'For CPA Firms',
        'title' => 'CPA Starter Plan',
        'card_title' => 'Get Started with LedgerGenie',
        'card_subtitle' => 'Experience full platform access with no commitment',
        'features' => [
            'Up to 3 Clients',
            '1,000 transactions Max',
            'Additional clients during trial: $20/client',
        ],
        'cta_label' => 'Start Free Trial',
    ],

    'cpa_partner' => [
        'monthly' => [
            'id' => 'cpa-monthly',
            'name' => 'CPA Partner (Monthly)',
            'price' => '15',
            'currency' => '$',
            'period' => '/ client / month',
            'tagline' => 'Best For: CPA firms starting automation',
            'transaction_fee' => 'Transaction Fee: $0.25 per transaction',
            'features' => [
                'No setup fee (waived)',
                'Cancel anytime',
                'Full platform access',
                'Review & approval before posting to QBO',
            ],
            'highlighted' => false,
            'cta_label' => 'Get Started',
        ],
        'annual' => [
            'id' => 'cpa-annual',
            'name' => 'CPA Partner (Annual)',
            'price' => '150',
            'currency' => '$',
            'period' => '/ client / year',
            'effective' => 'Effective Monthly: $12.50 / month',
            'tagline' => 'Best For: Growing CPA firms requiring annual savings',
            'transaction_fee' => 'Transaction Fee: $0.25 per transaction',
            'savings_badge' => 'Save 16.7%',
            'features' => [
                'No setup fee (waived)',
                'Transaction fees billed based on actual usage',
                'Pay for 10 months, get 12',
                'Save 16.7% annually (Monthly Plan you pay $15/month = $180/year, in Annual plan you pay $150/year, save $30)',
                'Priority onboarding support',
                'Ideal for growing CPA firms',
            ],
            'highlighted' => true,
            'cta_label' => 'Get Started',
        ],
    ],

    'volume_discount' => [
        'title' => 'Volume Discounts: Managing 25+ clients?',
        'description' => 'We offer custom pricing, annual commitments, and white-label options.',
        'cta_label' => 'Contact Sales',
        'cta_route' => 'contact',
    ],

    'business_plans' => [
        'badge' => 'For End Clients',
        'title' => 'End Client Pricing',
        'setup_fee' => [
            'original' => '$100',
            'status' => 'Waived Off',
            'label' => 'One time setup Cost:',
        ],
        'limited_offer' => [
            'badge' => '🎉 Limited Time Offer',
            'text' => 'Start now and get Any 1 Quarter of Transactions FREE as part of our special offer.',
        ],
        'plans' => [
            [
                'id' => 'starter',
                'name' => 'Starter',
                'price' => '64',
                'currency' => '$',
                'period' => '/month',
                'subtitle' => 'Monthly Fixed Fee',
                'fixed_fee' => '$15',
                'transactions' => '1-100',
                'trx_price' => '$49',
                'features' => [
                    "Fixed Platform Fee:\n\$15 /entity/month",
                    'Monthly Transactions Up to 100',
                    'Transaction Based Price: $0.49 /transaction',
                ],
                'highlighted' => false,
                'cta_label' => 'Get Started',
            ],
            [
                'id' => 'standard',
                'name' => 'Standard',
                'price' => '265',
                'currency' => '$',
                'period' => '/month',
                'subtitle' => 'Monthly Fixed Fee',
                'fixed_fee' => '$20',
                'transactions' => '100-500',
                'trx_price' => '$245',
                'features' => [
                    "Fixed Platform Fee:\n\$20 /entity/month",
                    'Monthly Transactions 100-500',
                    'Transaction Based Price: $0.49 /transaction',
                ],
                'highlighted' => false,
                'cta_label' => 'Get Started',
            ],
            [
                'id' => 'growth',
                'name' => 'Growth',
                'price' => '540',
                'currency' => '$',
                'period' => '/month',
                'subtitle' => 'Monthly Fixed Fee',
                'fixed_fee' => '$50',
                'transactions' => '500-1,000',
                'trx_price' => '$490',
                'features' => [
                    "Fixed Platform Fee:\n\$50 /entity/month",
                    'Monthly Transactions 500-1,000',
                    'Transaction Based Price: $0.49 /transaction',
                ],
                'highlighted' => true,
                'cta_label' => 'Get Started',
            ],
            [
                'id' => 'enterprise',
                'name' => 'Enterprise',
                'price' => 'Custom',
                'currency' => '',
                'period' => '',
                'subtitle' => '+ $0.30 per transaction',
                'fixed_fee' => '$75',
                'transactions' => '1,000+',
                'trx_price' => 'Discounted rate $0.30 per transaction',
                'features' => [
                    "Fixed Platform Fee:\n\$75 /entity/month",
                    'Monthly Transactions 1,000+',
                    'Transaction Based Price Discounted rate $0.30 /transaction',
                ],
                'highlighted' => false,
                'cta_label' => 'Get Started',
            ],
        ],
    ],

    'billing_terms' => [
        'title' => 'Billing Terms',
        'subtitle' => 'Important information about payments and billing',
        'items' => [
            [
                'title' => 'Payment Method',
                'description' => 'All monthly fees will be collected via automatic debit (auto-debit) from the authorized payment method on file.',
                'icon' => 'card',
            ],
            [
                'title' => 'Credit Card Payments',
                'description' => 'Payments made via credit card will incur an additional 2.5% processing fee (Payment processing fees will apply based on payment method).',
                'icon' => 'credit-card',
            ],
            [
                'title' => 'Billing Cycle',
                'description' => 'Invoices are issued on the 1st of each month (or applicable billing date), with auto-debit processed within 7 business days.',
                'icon' => 'refresh',
            ],
            [
                'title' => 'Disputes & Escalations',
                'description' => 'Any concerns or disputes related to an invoice must be submitted in writing within 5 calendar days of receipt of the invoice. Failure to raise an issue within this period will be deemed acceptance of the charges.',
                'icon' => 'document',
            ],
            [
                'title' => 'Late Payment',
                'description' => 'Failure to maintain an active payment method may result in service suspension until the account is brought current.',
                'icon' => 'clock',
            ],
        ],
    ],
];
