<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Toonga Marketplace',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Site Name',
                'description' => 'The name of your marketplace',
                'is_public' => true
            ],
            [
                'key' => 'site_description',
                'value' => 'Rwanda\'s premier marketplace for everything you need',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Site Description',
                'description' => 'Brief description of your marketplace',
                'is_public' => true
            ],
            [
                'key' => 'admin_email',
                'value' => 'admin@toonga.rw',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Admin Email',
                'description' => 'Primary admin email address',
                'is_public' => false
            ],
            [
                'key' => 'timezone',
                'value' => 'Africa/Kigali',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Timezone',
                'description' => 'Default timezone for the application',
                'is_public' => false
            ],

            // Currency Settings
            [
                'key' => 'default_currency',
                'value' => '1',
                'type' => 'integer',
                'category' => 'currency',
                'label' => 'Default Currency',
                'description' => 'Default currency for the marketplace (Currency ID from currencies table)',
                'is_public' => true
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'RWF',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Currency Symbol',
                'description' => 'Display symbol for the default currency',
                'is_public' => true
            ],
            [
                'key' => 'currency_position',
                'value' => 'before',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Currency Symbol Position',
                'description' => 'Position of currency symbol (before/after amount)',
                'is_public' => true
            ],
            [
                'key' => 'currency_decimal_places',
                'value' => '0',
                'type' => 'integer',
                'category' => 'currency',
                'label' => 'Decimal Places',
                'description' => 'Number of decimal places to show for currency amounts',
                'is_public' => true
            ],
            [
                'key' => 'currency_thousands_separator',
                'value' => ',',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Thousands Separator',
                'description' => 'Character used to separate thousands (e.g., 1,000)',
                'is_public' => true
            ],
            [
                'key' => 'currency_decimal_separator',
                'value' => '.',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Decimal Separator',
                'description' => 'Character used for decimal separation (e.g., 10.50)',
                'is_public' => true
            ],
            [
                'key' => 'multi_currency_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'currency',
                'label' => 'Enable Multi-Currency',
                'description' => 'Allow customers to view prices in different currencies',
                'is_public' => true
            ],

            // Commission Settings
            [
                'key' => 'default_commission_rate',
                'value' => '5.0',
                'type' => 'float',
                'category' => 'commission',
                'label' => 'Default Commission Rate (%)',
                'description' => 'Default commission rate for new vendors',
                'is_public' => false
            ],
            [
                'key' => 'min_commission_rate',
                'value' => '1.0',
                'type' => 'float',
                'category' => 'commission',
                'label' => 'Minimum Commission Rate (%)',
                'description' => 'Minimum allowed commission rate',
                'is_public' => false
            ],
            [
                'key' => 'max_commission_rate',
                'value' => '20.0',
                'type' => 'float',
                'category' => 'commission',
                'label' => 'Maximum Commission Rate (%)',
                'description' => 'Maximum allowed commission rate',
                'is_public' => false
            ],

            // Notification Settings
            [
                'key' => 'email_notifications',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'notifications',
                'label' => 'Email Notifications',
                'description' => 'Enable email notifications',
                'is_public' => false
            ],
            [
                'key' => 'sms_notifications',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'notifications',
                'label' => 'SMS Notifications',
                'description' => 'Enable SMS notifications',
                'is_public' => false
            ],
            [
                'key' => 'push_notifications',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'notifications',
                'label' => 'Push Notifications',
                'description' => 'Enable push notifications',
                'is_public' => false
            ],

            // Email Configuration
            [
                'key' => 'smtp_host',
                'value' => 'smtp.gmail.com',
                'type' => 'string',
                'category' => 'email',
                'label' => 'SMTP Host',
                'description' => 'SMTP server hostname',
                'is_public' => false
            ],
            [
                'key' => 'smtp_port',
                'value' => '587',
                'type' => 'integer',
                'category' => 'email',
                'label' => 'SMTP Port',
                'description' => 'SMTP server port',
                'is_public' => false
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Toonga Marketplace',
                'type' => 'string',
                'category' => 'email',
                'label' => 'Mail From Name',
                'description' => 'Default sender name for emails',
                'is_public' => false
            ],

            // Security Settings
            [
                'key' => 'require_email_verification',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'security',
                'label' => 'Require Email Verification',
                'description' => 'Require users to verify their email',
                'is_public' => false
            ],
            [
                'key' => 'session_timeout',
                'value' => '120',
                'type' => 'integer',
                'category' => 'security',
                'label' => 'Session Timeout (minutes)',
                'description' => 'User session timeout in minutes',
                'is_public' => false
            ],
            [
                'key' => 'max_login_attempts',
                'value' => '5',
                'type' => 'integer',
                'category' => 'security',
                'label' => 'Max Login Attempts',
                'description' => 'Maximum login attempts before lockout',
                'is_public' => false
            ],

            // Payment Methods Settings
            [
                'key' => 'mtn_momo_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable MTN Mobile Money',
                'description' => 'Accept payments via MTN Mobile Money',
                'is_public' => true
            ],
            [
                'key' => 'mtn_momo_merchant_code',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'MTN MoMo Merchant Code',
                'description' => 'MTN Mobile Money merchant identification code',
                'is_public' => false
            ],
            [
                'key' => 'mtn_momo_api_key',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'MTN MoMo API Key',
                'description' => 'MTN Mobile Money API key for transactions',
                'is_public' => false
            ],
            [
                'key' => 'airtel_money_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Airtel Money',
                'description' => 'Accept payments via Airtel Money',
                'is_public' => true
            ],
            [
                'key' => 'airtel_money_merchant_id',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Airtel Money Merchant ID',
                'description' => 'Airtel Money merchant identification',
                'is_public' => false
            ],
            [
                'key' => 'airtel_money_api_key',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Airtel Money API Key',
                'description' => 'Airtel Money API key for transactions',
                'is_public' => false
            ],
            [
                'key' => 'card_payments_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Card Payments',
                'description' => 'Accept Visa, MasterCard, and other card payments',
                'is_public' => true
            ],
            [
                'key' => 'flutterwave_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Flutterwave',
                'description' => 'Accept payments via Flutterwave gateway',
                'is_public' => true
            ],
            [
                'key' => 'flutterwave_public_key',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Flutterwave Public Key',
                'description' => 'Flutterwave public API key',
                'is_public' => false
            ],
            [
                'key' => 'flutterwave_secret_key',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Flutterwave Secret Key',
                'description' => 'Flutterwave secret API key',
                'is_public' => false
            ],
            [
                'key' => 'paypal_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable PayPal',
                'description' => 'Accept international payments via PayPal',
                'is_public' => true
            ],
            [
                'key' => 'paypal_client_id',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'PayPal Client ID',
                'description' => 'PayPal application client ID',
                'is_public' => false
            ],
            [
                'key' => 'paypal_client_secret',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'PayPal Client Secret',
                'description' => 'PayPal application client secret',
                'is_public' => false
            ],
            [
                'key' => 'bank_transfer_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Bank Transfer',
                'description' => 'Accept payments via bank transfer',
                'is_public' => true
            ],
            [
                'key' => 'bank_name',
                'value' => 'Bank of Kigali',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Bank Name',
                'description' => 'Primary bank name for transfers',
                'is_public' => true
            ],
            [
                'key' => 'bank_account_number',
                'value' => '',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Bank Account Number',
                'description' => 'Account number for bank transfers',
                'is_public' => true
            ],
            [
                'key' => 'bank_account_name',
                'value' => 'Toonga Marketplace',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Account Holder Name',
                'description' => 'Name on the bank account',
                'is_public' => true
            ],
            [
                'key' => 'cash_on_delivery_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Cash on Delivery',
                'description' => 'Allow customers to pay on delivery',
                'is_public' => true
            ],
            [
                'key' => 'cod_service_fee',
                'value' => '500',
                'type' => 'float',
                'category' => 'payments',
                'label' => 'COD Service Fee (RWF)',
                'description' => 'Additional fee for cash on delivery service',
                'is_public' => true
            ],
            [
                'key' => 'minimum_order_amount',
                'value' => '1000',
                'type' => 'float',
                'category' => 'payments',
                'label' => 'Minimum Order Amount (RWF)',
                'description' => 'Minimum order value for processing',
                'is_public' => true
            ],
            [
                'key' => 'payment_processing_fee',
                'value' => '2.5',
                'type' => 'float',
                'category' => 'payments',
                'label' => 'Payment Processing Fee (%)',
                'description' => 'Percentage fee for payment processing',
                'is_public' => false
            ],

            // Feature Toggles
            [
                'key' => 'enable_vendor_registration',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Enable Vendor Registration',
                'description' => 'Allow new vendor registrations',
                'is_public' => true
            ],
            [
                'key' => 'enable_reviews',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Enable Product Reviews',
                'description' => 'Allow customers to review products',
                'is_public' => true
            ],
            [
                'key' => 'enable_wishlist',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Enable Wishlist',
                'description' => 'Allow customers to save items to wishlist',
                'is_public' => true
            ],

            // Shipping & Delivery Settings
            [
                'key' => 'shipping_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'shipping',
                'label' => 'Enable Shipping',
                'description' => 'Enable shipping services for products',
                'is_public' => true
            ],
            [
                'key' => 'free_shipping_threshold',
                'value' => '50000',
                'type' => 'float',
                'category' => 'shipping',
                'label' => 'Free Shipping Threshold (RWF)',
                'description' => 'Minimum order amount for free shipping',
                'is_public' => true
            ],
            [
                'key' => 'standard_shipping_cost',
                'value' => '2000',
                'type' => 'float',
                'category' => 'shipping',
                'label' => 'Standard Shipping Cost (RWF)',
                'description' => 'Cost for standard shipping within Kigali',
                'is_public' => true
            ],
            [
                'key' => 'express_shipping_cost',
                'value' => '5000',
                'type' => 'float',
                'category' => 'shipping',
                'label' => 'Express Shipping Cost (RWF)',
                'description' => 'Cost for express shipping (same day/next day)',
                'is_public' => true
            ],
            [
                'key' => 'inter_province_shipping_cost',
                'value' => '3500',
                'type' => 'float',
                'category' => 'shipping',
                'label' => 'Inter-Province Shipping (RWF)',
                'description' => 'Shipping cost between provinces',
                'is_public' => true
            ],
            [
                'key' => 'rural_delivery_cost',
                'value' => '4000',
                'type' => 'float',
                'category' => 'shipping',
                'label' => 'Rural Delivery Cost (RWF)',
                'description' => 'Additional cost for rural area delivery',
                'is_public' => true
            ],
            [
                'key' => 'estimated_delivery_kigali',
                'value' => '1-2 business days',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Kigali Delivery Time',
                'description' => 'Estimated delivery time within Kigali',
                'is_public' => true
            ],
            [
                'key' => 'estimated_delivery_provinces',
                'value' => '2-4 business days',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Province Delivery Time',
                'description' => 'Estimated delivery time to other provinces',
                'is_public' => true
            ],
            [
                'key' => 'delivery_partner',
                'value' => 'Toonga Delivery',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Delivery Partner',
                'description' => 'Primary delivery service partner',
                'is_public' => true
            ],
            [
                'key' => 'pickup_locations_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'shipping',
                'label' => 'Enable Pickup Locations',
                'description' => 'Allow customers to pickup from designated locations',
                'is_public' => true
            ],
            [
                'key' => 'pickup_main_location',
                'value' => 'Kigali City Market, KN 4 Ave',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Main Pickup Location',
                'description' => 'Primary pickup location address',
                'is_public' => true
            ],
            [
                'key' => 'shipping_restrictions',
                'value' => 'Fragile items require special handling. No delivery to PO Boxes.',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Shipping Restrictions',
                'description' => 'Special shipping terms and restrictions',
                'is_public' => true
            ],

            // Social Media Settings
            [
                'key' => 'facebook_page_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Facebook Page URL',
                'description' => 'Official Facebook page link',
                'is_public' => true
            ],
            [
                'key' => 'facebook_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable Facebook Integration',
                'description' => 'Show Facebook social links and sharing',
                'is_public' => true
            ],
            [
                'key' => 'instagram_username',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Instagram Username',
                'description' => 'Instagram handle (without @)',
                'is_public' => true
            ],
            [
                'key' => 'instagram_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable Instagram Integration',
                'description' => 'Show Instagram social links',
                'is_public' => true
            ],
            [
                'key' => 'twitter_username',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Twitter Username',
                'description' => 'Twitter handle (without @)',
                'is_public' => true
            ],
            [
                'key' => 'twitter_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable Twitter Integration',
                'description' => 'Show Twitter social links and sharing',
                'is_public' => true
            ],
            [
                'key' => 'whatsapp_number',
                'value' => '+250788123456',
                'type' => 'string',
                'category' => 'social',
                'label' => 'WhatsApp Business Number',
                'description' => 'WhatsApp contact number with country code',
                'is_public' => true
            ],
            [
                'key' => 'whatsapp_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable WhatsApp Support',
                'description' => 'Show WhatsApp contact button',
                'is_public' => true
            ],
            [
                'key' => 'youtube_channel_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'YouTube Channel URL',
                'description' => 'Official YouTube channel link',
                'is_public' => true
            ],
            [
                'key' => 'youtube_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable YouTube Integration',
                'description' => 'Show YouTube social links',
                'is_public' => true
            ],
            [
                'key' => 'linkedin_page_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'LinkedIn Page URL',
                'description' => 'Official LinkedIn company page',
                'is_public' => true
            ],
            [
                'key' => 'linkedin_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable LinkedIn Integration',
                'description' => 'Show LinkedIn social links',
                'is_public' => true
            ],
            [
                'key' => 'social_sharing_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Enable Social Sharing',
                'description' => 'Allow customers to share products on social media',
                'is_public' => true
            ],
            [
                'key' => 'social_login_facebook',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Facebook Login',
                'description' => 'Allow login with Facebook account',
                'is_public' => true
            ],
            [
                'key' => 'social_login_google',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'social',
                'label' => 'Google Login',
                'description' => 'Allow login with Google account',
                'is_public' => true
            ],

            // Maintenance Mode
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'maintenance',
                'label' => 'Maintenance Mode',
                'description' => 'Put site in maintenance mode',
                'is_public' => true
            ],
            [
                'key' => 'maintenance_message',
                'value' => 'We are currently performing scheduled maintenance. Please check back soon.',
                'type' => 'string',
                'category' => 'maintenance',
                'label' => 'Maintenance Message',
                'description' => 'Message to show during maintenance',
                'is_public' => true
            ]
        ];

        foreach ($defaultSettings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
