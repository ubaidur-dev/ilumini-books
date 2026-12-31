<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        
        
        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        try {
            $this->updateOrCreateSetting('dashboard_title', $request->dashboard_title, 'dashboard');
            $this->updateOrCreateSetting('dashboard_copyright', $request->dashboard_copyright, 'dashboard');
            $this->updateOrCreateSetting('sidebar_bg_color', $request->sidebar_bg_color, 'dashboard');

            $this->updateOrCreateSetting('website_title', $request->website_title, 'website');
            $this->updateOrCreateSetting('website_copyright', $request->website_copyright, 'website');

            $this->updateOrCreateSetting('stripe_enabled', $request->stripe_enabled ?? 'off', 'stripe');
            $this->updateOrCreateSetting('stripe_sandbox_mode', $request->stripe_sandbox_mode ?? 'off', 'stripe');
            $this->updateOrCreateSetting('stripe_test_key', $request->stripe_test_key, 'stripe');
            $this->updateOrCreateSetting('stripe_private_test_key', $request->stripe_private_test_key, 'stripe');
            $this->updateOrCreateSetting('stripe_live_secret_key', $request->stripe_live_secret_key, 'stripe');
            $this->updateOrCreateSetting('stripe_private_live_key', $request->stripe_private_live_key, 'stripe');
            $this->updateOrCreateSetting('stripe_webhook_secret', $request->stripe_webhook_secret, 'stripe');

            $this->updateOrCreateSetting('paypal_enabled', $request->paypal_enabled ?? 'off', 'paypal');
            $this->updateOrCreateSetting('paypal_sandbox_mode', $request->paypal_sandbox_mode ?? 'off', 'paypal');
            $this->updateOrCreateSetting('paypal_sandbox_client_id', $request->paypal_sandbox_client_id, 'paypal');
            $this->updateOrCreateSetting('paypal_sandbox_client_secret', $request->paypal_sandbox_client_secret, 'paypal');
            $this->updateOrCreateSetting('paypal_client_id', $request->paypal_client_id, 'paypal');
            $this->updateOrCreateSetting('paypal_client_secret', $request->paypal_client_secret, 'paypal');
            $this->updateOrCreateSetting('paypal_webhook_id', $request->paypal_webhook_id, 'paypal');

            $this->updateOrCreateSetting('promo_bar_text', $request->promo_bar_text, 'website');
            $this->updateOrCreateSetting('instagram_url', $request->instagram_url, 'social');
            $this->updateOrCreateSetting('instagram_handle', $request->instagram_handle, 'social');

            $this->updateOrCreateSetting('login_title', $request->login_title, 'website');

            $this->updateOrCreateSetting('fbt_enabled', $request->fbt_enabled ?? 'off', 'features');

            $this->updateOrCreateSetting('subscription_book_count', $request->subscription_book_count, 'features');
            $this->updateOrCreateSetting('subscription_hardcover_price', $request->subscription_hardcover_price, 'features');
            $this->updateOrCreateSetting('subscription_softcover_price', $request->subscription_softcover_price, 'features');

            
            
            
            
            $this->updateOrCreateSetting('multi_vendor_mode', $request->multi_vendor_mode ?? 'off', 'multi-vendor');
            $this->updateOrCreateSetting('vendor_monetization_model', $request->vendor_monetization_model ?? 'package', 'multi-vendor');
            $this->updateOrCreateSetting('commission_type', $request->commission_type ?? 'percentage', 'multi-vendor');
            $this->updateOrCreateSetting('commission_rate', $request->commission_rate, 'multi-vendor');
            $this->updateOrCreateSetting('payout_stripe_enabled', $request->payout_stripe_enabled ?? 'off', 'multi-vendor');
            $this->updateOrCreateSetting('payout_paypal_enabled', $request->payout_paypal_enabled ?? 'off', 'multi-vendor');

            $this->updateOrCreateSetting('shipping_flat_rate', $request->shipping_flat_rate, 'shipping');
            $this->updateOrCreateSetting('tax_flat_rate', $request->tax_flat_rate, 'shipping');

            $mailgunEnabled = $request->mailgun_enabled ?? 'off';
            if ($mailgunEnabled === 'on') {
                $request->validate([
                    'mailgun_api_key'    => 'required|string',
                    'mailgun_domain'     => 'required|string',
                    'mailgun_from_email' => 'required|email',
                ], [
                    'mailgun_api_key.required'    => 'Mailgun API Key is required when Mailgun is enabled.',
                    'mailgun_domain.required'     => 'Mailgun Domain is required when Mailgun is enabled.',
                    'mailgun_from_email.required' => 'Mailgun From Email is required when Mailgun is enabled.',
                    'mailgun_from_email.email'    => 'Mailgun From Email must be a valid email address.',
                ]);
            }
            $this->updateOrCreateSetting('mailgun_enabled',    $mailgunEnabled, 'mailgun');
            $this->updateOrCreateSetting('mailgun_api_key',    $request->mailgun_api_key,    'mailgun');
            $this->updateOrCreateSetting('mailgun_domain',     $request->mailgun_domain,     'mailgun');
            $this->updateOrCreateSetting('mailgun_endpoint',   $request->mailgun_endpoint ?? 'api.mailgun.net', 'mailgun');
            $this->updateOrCreateSetting('mailgun_from_email', $request->mailgun_from_email, 'mailgun');
            $this->updateOrCreateSetting('mailgun_from_name',  $request->mailgun_from_name,  'mailgun');

            if ($request->hasFile('dashboard_logo')) {
                $setting = Setting::where('key', 'dashboard_logo')->first();
                if (!$setting) {
                    $setting = Setting::create(['key' => 'dashboard_logo', 'group' => 'dashboard']);
                }
                $setting->clearMediaCollection('logos');
                $setting->addMediaFromRequest('dashboard_logo')->toMediaCollection('logos');
            }

            if ($request->hasFile('website_logo')) {
                $setting = Setting::where('key', 'website_logo')->first();
                if (!$setting) {
                    $setting = Setting::create(['key' => 'website_logo', 'group' => 'website']);
                }
                $setting->clearMediaCollection('logos');
                $setting->addMediaFromRequest('website_logo')->toMediaCollection('logos');
            }

            if ($request->hasFile('footer_logo')) {
                $setting = Setting::where('key', 'footer_logo')->first();
                if (!$setting) {
                    $setting = Setting::create(['key' => 'footer_logo', 'group' => 'website']);
                }
                $setting->clearMediaCollection('logos');
                $setting->addMediaFromRequest('footer_logo')->toMediaCollection('logos');
            }

            if ($request->hasFile('login_image')) {
                $setting = Setting::where('key', 'login_image')->first();
                if (!$setting) {
                    $setting = Setting::create(['key' => 'login_image', 'group' => 'website']);
                }
                $setting->clearMediaCollection('logos');
                $setting->addMediaFromRequest('login_image')->toMediaCollection('logos');
            }

            if ($request->hasFile('favicon')) {
                $setting = Setting::where('key', 'favicon')->first();
                if (!$setting) {
                    $setting = Setting::create(['key' => 'favicon', 'group' => 'website']);
                }
                $setting->clearMediaCollection('logos');
                $setting->addMediaFromRequest('favicon')->toMediaCollection('logos');
            }

            return back()->with('success', 'Settings updated successfully!');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error updating settings: ' . $e->getMessage());
        }
    }

    public function regenerateRecommendations()
    {
        try {
            Artisan::call('recommendations:generate');
            return back()->with('success', 'Recommendations regenerated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to regenerate: ' . $e->getMessage());
        }
    }

    private function updateOrCreateSetting($key, $value, $group)
    {
        Setting::setValue($key, $value, $group);
    }
}
