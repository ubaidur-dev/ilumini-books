<?php

namespace App\View\Composers;

use App\Models\Setting;
use Illuminate\View\View;









class SiteBrandingComposer
{
    public function compose(View $view): void
    {
        $logo = Setting::where('key', 'website_logo')->first();
        $logoUrl = $logo?->getFirstMediaUrl('logos');

        $view->with([
            'siteLogoUrl' => $logoUrl ?: null,
            'promoBarText' => Setting::getValue(
                'promo_bar_text',
                'Buy one kids\' book, get one 15% off with code <b>READ15</b>'
            ),
            'footerCopyright' => Setting::getValue(
                'website_copyright',
                'Copyright © ' . date('Y') . ', Ilumini Books LLC, All Rights Reserved'
            ),
            'siteInstagramUrl' => Setting::getValue('instagram_url', 'https://www.instagram.com/iluminibooks'),
            'siteInstagramHandle' => Setting::getValue('instagram_handle', '@iluminibooks'),
        ]);
    }
}
