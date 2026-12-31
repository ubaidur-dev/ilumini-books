<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use App\Models\Setting;
use App\Observers\OrderObserver;
use App\Observers\ProductFeaturesObserver;
use App\Observers\ProductRibbonTextObserver;
use App\Observers\UserObserver;
use App\View\Composers\SiteBrandingComposer;
use CmsBuilder\Ecommerce\Models\Product;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    


    public function register(): void
    {
        
    }

    


    public function boot(): void
    {
        Paginator::useBootstrapFive();

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('developer')) {
                return true;
            }
        });

        $this->configureMailgunIfEnabled();

        Order::observe(OrderObserver::class);
        User::observe(UserObserver::class);
        Product::observe(ProductFeaturesObserver::class);
        Product::observe(ProductRibbonTextObserver::class);

        View::composer(['front.include.header', 'front.include.footer'], SiteBrandingComposer::class);
    }

    private function configureMailgunIfEnabled(): void
    {
        try {
            $enabled   = Setting::getValue('mailgun_enabled') === 'on';
            $apiKey    = Setting::getValue('mailgun_api_key');
            $domain    = Setting::getValue('mailgun_domain');
            $endpoint  = Setting::getValue('mailgun_endpoint', 'api.mailgun.net');
            $fromEmail = Setting::getValue('mailgun_from_email');
            $fromName  = Setting::getValue('mailgun_from_name') ?: config('app.name');

            if ($enabled && $apiKey && $domain && $fromEmail) {
                config([
                    'mail.default'                       => 'mailgun',
                    'mail.from.address'                  => $fromEmail,
                    'mail.from.name'                     => $fromName,
                    'services.mailgun.domain'            => $domain,
                    'services.mailgun.secret'            => $apiKey,
                    'services.mailgun.endpoint'          => $endpoint,
                ]);
            }
        } catch (\Exception $e) {
            
        }
    }
}
