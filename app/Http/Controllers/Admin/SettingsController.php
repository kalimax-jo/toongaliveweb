<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        return view('admin.settings');
    }

    /**
     * Get all settings organized by category
     */
    public function getSettings()
    {
        $this->ensureDefaultSettings();
        $settings = Setting::all()->groupBy('category');
        $currencies = Currency::where('is_active', true)->get();

        // Include active social media platforms from DB so frontend can read them
        $socialMedia = [];
        try {
            $socialMedia = \App\Models\SocialMedia::where('is_active', true)->orderBy('name')->get();
        } catch (\Throwable $e) {
            // ignore if table doesn't exist yet or other DB issues
            $socialMedia = [];
        }

        return response()->json([
            'settings' => $settings,
            'social_media' => $socialMedia,
            'currencies' => $currencies,
            'categories' => [
                'general' => 'General Settings',
                'landing' => 'Landing Page',
                'currency' => 'Currency & Pricing',
                'commission' => 'Commission Settings',
                'payments' => 'Payment Methods',
                'shipping' => 'Shipping & Delivery',
                'notifications' => 'Notifications',
                'email' => 'Email Configuration',
                'security' => 'Security Settings',
                'features' => 'Feature Toggles',
                'social' => 'Social Media',
                'maintenance' => 'Maintenance Mode'
            ]
        ]);
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        try {
            // Handle JSON settings data
            $settingsData = [];
            if ($request->has('settings')) {
                $settingsJson = $request->input('settings');
                $settingsData = is_string($settingsJson) ? json_decode($settingsJson, true) : $settingsJson;
            }

            // Validate settings data
            if (!empty($settingsData)) {
                $validator = Validator::make(['settings' => $settingsData], [
                    'settings' => 'required|array'
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'errors' => $validator->errors()
                    ], 422);
                }

                // Update regular settings
                foreach ($settingsData as $key => $value) {
                    $setting = Setting::where('key', $key)->first();

                    if (!$setting) {
                        $setting = Setting::create([
                            'key' => $key,
                            'value' => '',
                            'type' => 'string',
                            'category' => 'landing',
                            'label' => Str::title(str_replace('_', ' ', $key)),
                            'description' => 'Landing page setting',
                            'is_public' => true
                        ]);
                    }

                    if ($setting->type !== 'file') {
                        Setting::set($key, $value, $setting->type);
                    }
                }
            }

            // Handle file uploads
            $flameDimensions = [
                'landing_flame_beverage' => [800, 1000],
                'landing_flame_travel' => [800, 1000],
                'landing_flame_cars' => [800, 1000],
                'landing_flame_housing' => [800, 1000],
                'landing_flame_nightlife' => [800, 1000],
                'landing_flame_electronics' => [800, 1000],
            ];

            foreach ($request->allFiles() as $key => $file) {
                if (str_ends_with($key, '_file')) {
                    $settingKey = str_replace('_file', '', $key);
                    $setting = Setting::where('key', $settingKey)->first();
                    
                    if (!$setting) {
                        $setting = Setting::create([
                            'key' => $settingKey,
                            'value' => '',
                            'type' => 'file',
                            'category' => 'landing',
                            'label' => Str::title(str_replace('_', ' ', $settingKey)),
                            'description' => 'Landing page image',
                            'is_public' => true
                        ]);
                    }

                    if ($setting->type === 'file') {
                        $isFlame = array_key_exists($settingKey, $flameDimensions);
                        $mimeRule = $isFlame ? 'mimes:jpeg,jpg,png' : 'mimes:jpeg,jpg,png,svg';
                        // Validate file
                        $validator = Validator::make(['file' => $file], [
                            'file' => 'required|image|' . $mimeRule . '|max:2048'
                        ]);
                        
                        if ($validator->fails()) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Invalid file for ' . $setting->label . ': ' . implode(', ', $validator->errors()->all())
                            ], 422);
                        }

                        if ($isFlame) {
                            $size = @getimagesize($file->getRealPath());
                            if (!$size || count($size) < 2) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Unable to read image dimensions for ' . $setting->label . '.'
                                ], 422);
                            }
                            [$width, $height] = $size;
                            [$minWidth, $minHeight] = $flameDimensions[$settingKey];
                            if ($width < $minWidth || $height < $minHeight) {
                                return response()->json([
                                    'success' => false,
                                    'message' => $setting->label . ' must be at least ' . $minWidth . 'px wide and at least ' . $minHeight . 'px tall. Uploaded image is ' . $width . 'x' . $height . 'px.'
                                ], 422);
                            }
                        }
                        
                        // Store file with a meaningful name
                        $filename = $settingKey . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $path = $file->storeAs('settings', $filename, 'public');
                        
                        // Delete old file if exists
                        $oldPath = Setting::get($settingKey);
                        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                        
                        Setting::set($settingKey, $path, 'file');
                    }
                }
            }

            // Clear settings cache
            Setting::clearCache();

            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset settings to default
     */
    public function resetSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Reset settings for specific category to defaults
            $this->seedDefaultSettings($request->category);
            
            Setting::clearCache();

            return response()->json([
                'success' => true,
                'message' => 'Settings reset to default successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error resetting settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Seed default settings for a category
     */
    private function seedDefaultSettings($category = null)
    {
        $defaultSettings = $this->getDefaultSettings();

        foreach ($defaultSettings as $setting) {
            if ($category && $setting['category'] !== $category) {
                continue;
            }

            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    /**
     * Ensure default settings exist without overwriting current values.
     */
    private function ensureDefaultSettings()
    {
        $defaultSettings = $this->getDefaultSettings();

        foreach ($defaultSettings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    /**
     * Get default settings configuration
     */
    private function getDefaultSettings()
    {
        return [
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
                'key' => 'site_logo',
                'value' => '',
                'type' => 'file',
                'category' => 'general',
                'label' => 'Site Logo',
                'description' => 'Upload your marketplace logo (PNG, JPG, SVG)',
                'is_public' => true
            ],
            [
                'key' => 'site_favicon',
                'value' => '',
                'type' => 'file',
                'category' => 'general',
                'label' => 'Site Favicon',
                'description' => 'Upload favicon for browser tabs (ICO, PNG)',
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
                'key' => 'contact_phone',
                'value' => '+250 788 123 456',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Contact Phone',
                'description' => 'Primary contact phone number',
                'is_public' => true
            ],
            [
                'key' => 'contact_address',
                'value' => 'Kigali, Rwanda',
                'type' => 'string',
                'category' => 'general',
                'label' => 'Business Address',
                'description' => 'Physical business address',
                'is_public' => true
            ],
            // Landing Page Visuals
            [
                'key' => 'landing_hero_bg',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Hero Background Image',
                'description' => 'Background image used in the desktop landing hero section',
                'is_public' => true
            ],
            [
                'key' => 'landing_hero_orbit_enabled',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'landing',
                'label' => 'Hero Orbit Animation',
                'description' => 'Enable orbiting bubbles on the landing hero background',
                'is_public' => true
            ],
            [
                'key' => 'landing_hero_orbit_color',
                'value' => '#2cff5c',
                'type' => 'string',
                'category' => 'landing',
                'label' => 'Hero Orbit Color',
                'description' => 'Color used for landing hero ring and bubbles',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_beverage',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Beverage Category Flame',
                'description' => 'Image used for beverage category in landing visuals',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_travel',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Travel Category Flame',
                'description' => 'Image used for travel category in landing visuals',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_cars',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Cars Category Flame',
                'description' => 'Image used for cars category in landing visuals',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_housing',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Housing Category Flame',
                'description' => 'Image used for housing category in landing visuals',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_nightlife',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Nightlife Category Flame',
                'description' => 'Image used for nightlife category in landing visuals',
                'is_public' => true
            ],
            [
                'key' => 'landing_flame_electronics',
                'value' => '',
                'type' => 'file',
                'category' => 'landing',
                'label' => 'Electronics Category Flame',
                'description' => 'Image used for electronics category in landing visuals',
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
                'description' => 'Default currency for the marketplace',
                'is_public' => true
            ],
            [
                'key' => 'currency_symbol',
                'value' => 'RWF',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Currency Symbol',
                'description' => 'Display symbol for currency (RWF, FRw, etc.)',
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
                'description' => 'Number of decimal places to show (0 for RWF)',
                'is_public' => true
            ],
            [
                'key' => 'currency_thousands_separator',
                'value' => ',',
                'type' => 'string',
                'category' => 'currency',
                'label' => 'Thousands Separator',
                'description' => 'Character to separate thousands (comma or space)',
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
            [
                'key' => 'enable_guest_checkout',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Enable Guest Checkout',
                'description' => 'Allow customers to checkout without registration',
                'is_public' => true
            ],
            [
                'key' => 'enable_multi_vendor',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Multi-Vendor Mode',
                'description' => 'Enable multiple vendor marketplace',
                'is_public' => false
            ],
            [
                'key' => 'auto_approve_products',
                'value' => '0',
                'type' => 'boolean',
                'category' => 'features',
                'label' => 'Auto-Approve Products',
                'description' => 'Automatically approve new product listings',
                'is_public' => false
            ],

            // Payment Settings
            [
                'key' => 'payment_momo_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Mobile Money',
                'description' => 'Accept MTN/Airtel mobile money payments',
                'is_public' => true
            ],
            [
                'key' => 'payment_bank_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Bank Transfer',
                'description' => 'Accept bank transfer payments',
                'is_public' => true
            ],
            [
                'key' => 'payment_cod_enabled',
                'value' => '1',
                'type' => 'boolean',
                'category' => 'payments',
                'label' => 'Enable Cash on Delivery',
                'description' => 'Accept cash on delivery payments',
                'is_public' => true
            ],
            // Which payment methods are enabled by default for users (array of types)
            [
                'key' => 'enabled_payment_methods',
                'value' => json_encode(['momo','bank','card']),
                'type' => 'json',
                'category' => 'payments',
                'label' => 'Enabled Payment Methods',
                'description' => 'List of payment method types enabled by default for users',
                'is_public' => true
            ],
            // Default payment method type for new users (optional)
            [
                'key' => 'default_user_payment_method',
                'value' => 'momo',
                'type' => 'string',
                'category' => 'payments',
                'label' => 'Default User Payment Method',
                'description' => 'Payment method type assigned by default to new users',
                'is_public' => false
            ],
            [
                'key' => 'minimum_order_amount',
                'value' => '1000',
                'type' => 'integer',
                'category' => 'payments',
                'label' => 'Minimum Order Amount (RWF)',
                'description' => 'Minimum amount required to place an order',
                'is_public' => true
            ],

            // Shipping Settings
            [
                'key' => 'free_shipping_threshold',
                'value' => '50000',
                'type' => 'integer',
                'category' => 'shipping',
                'label' => 'Free Shipping Threshold (RWF)',
                'description' => 'Order amount for free shipping',
                'is_public' => true
            ],
            [
                'key' => 'default_shipping_cost',
                'value' => '3000',
                'type' => 'integer',
                'category' => 'shipping',
                'label' => 'Default Shipping Cost (RWF)',
                'description' => 'Standard shipping cost within Kigali',
                'is_public' => true
            ],
            [
                'key' => 'shipping_zones',
                'value' => 'Kigali,Eastern,Western,Northern,Southern',
                'type' => 'string',
                'category' => 'shipping',
                'label' => 'Shipping Zones',
                'description' => 'Available shipping zones (comma separated)',
                'is_public' => false
            ],

            // Social Media Settings
            [
                'key' => 'facebook_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Facebook URL',
                'description' => 'Your Facebook page URL',
                'is_public' => true
            ],
            [
                'key' => 'twitter_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Twitter URL',
                'description' => 'Your Twitter profile URL',
                'is_public' => true
            ],
            [
                'key' => 'instagram_url',
                'value' => '',
                'type' => 'string',
                'category' => 'social',
                'label' => 'Instagram URL',
                'description' => 'Your Instagram profile URL',
                'is_public' => true
            ],
            [
                'key' => 'whatsapp_number',
                'value' => '+250788123456',
                'type' => 'string',
                'category' => 'social',
                'label' => 'WhatsApp Number',
                'description' => 'WhatsApp contact number',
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
    }
}
