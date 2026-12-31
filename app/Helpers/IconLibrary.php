<?php

namespace App\Helpers;

class IconLibrary
{
    










    public static function icons(): array
    {
        return [
            'Book' => '<path d="M4 5.5C6.5 4.3 9.3 4.3 12 6c2.7-1.7 5.5-1.7 8-.5v13c-2.5-1.2-5.3-1.2-8 .5-2.7-1.7-5.5-1.7-8-.5Z" /><path d="M12 6v13" />',
            'Clock' => '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />',
            'Shield' => '<path d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6Z" /><path d="m9 12 2 2 4-4" />',
            'Globe' => '<circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z" />',
            'Truck' => '<path d="M3 7h11v9H3Z" /><path d="M14 11h4l3 3v2h-7Z" /><circle cx="7.5" cy="18" r="1.8" /><circle cx="17.5" cy="18" r="1.8" />',
            'Heart' => '<path d="M12 20.5s-7.5-4.6-7.5-10A4.5 4.5 0 0 1 12 7.5a4.5 4.5 0 0 1 7.5 3c0 5.4-7.5 10-7.5 10Z" />',
            'Star' => '<path d="m12 3 2.6 5.9 6.4.6-4.8 4.3 1.4 6.2L12 16.9 6.4 20l1.4-6.2L3 9.5l6.4-.6Z" />',
            'Check' => '<circle cx="12" cy="12" r="9" /><path d="m8 12 3 3 5-6" />',
            'Pencil' => '<path d="M4 20l1-4L16 5l3 3L8 19l-4 1Z" /><path d="M13 7l3 3" />',
            'Gift' => '<path d="M4 9h16v4H4Z" /><path d="M5 13h14v7H5Z" /><path d="M12 9v11" /><path d="M12 9c-1-2.5-4-2.5-3.5-.5.3 1 2 1 3.5.5Zm0 0c1-2.5 4-2.5 3.5-.5-.3 1-2 1-3.5.5Z" />',
            'Package' => '<path d="M3 8l9-4 9 4v9l-9 4-9-4Z" /><path d="M3 8l9 4 9-4M12 12v9" />',
            'Leaf' => '<path d="M20 4C10 4 4 10 4 18c8 0 14-6 14-14Z" /><path d="M6 18c3-5 7-8 12-10" />',
            'Sun' => '<circle cx="12" cy="12" r="4" /><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" />',
            'Moon' => '<path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a7 7 0 0 0 10.5 10.5Z" />',
            'Smile' => '<circle cx="12" cy="12" r="9" /><path d="M8.5 10.5h.01M15.5 10.5h.01M8 14.5c1.3 1.5 2.6 2 4 2s2.7-.5 4-2" />',
            'Mail' => '<path d="M4 6h16v12H4Z" /><path d="m4 7 8 6 8-6" />',
            'Phone' => '<path d="M6 3h3l2 5-2.5 2a11 11 0 0 0 5.5 5.5l2-2.5 5 2v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 6.2 2 2 0 0 1 6 3Z" />',
            'Map' => '<path d="M9 4 4 6v14l5-2 6 2 5-2V4l-5 2-6-2Z" /><path d="M9 4v14M15 6v14" />',
            'Lock' => '<rect x="5" y="11" width="14" height="9" rx="1.5" /><path d="M8 11V7a4 4 0 0 1 8 0v4" />',
            'Bell' => '<path d="M6 10a6 6 0 0 1 12 0v4l2 4H4l2-4Z" /><path d="M10 20a2 2 0 0 0 4 0" />',
            'Camera' => '<path d="M4 8h3l2-3h6l2 3h3v11H4Z" /><circle cx="12" cy="13" r="3.5" />',
            'Music' => '<circle cx="7" cy="18" r="2.2" /><circle cx="17" cy="16" r="2.2" /><path d="M9.2 18V5l9.8-2v13" />',
            'Rocket' => '<path d="M12 2c3 2 5 6 5 10-1 1-2 2-5 3-3-1-4-2-5-3 0-4 2-8 5-10Z" /><path d="M9 13l-3 3 1 4 4-1M15 13l3 3-1 4-4-1" /><circle cx="12" cy="9" r="1.5" />',
            'Trophy' => '<path d="M7 4h10v5a5 5 0 0 1-10 0Z" /><path d="M7 5H4v2a3 3 0 0 0 3 3M17 5h3v2a3 3 0 0 1-3 3M10 17h4M12 14v3M9 20h6" />',
            'Home' => '<path d="M4 11 12 4l8 7" /><path d="M6 10v10h12V10" /><path d="M10 20v-6h4v6" />',
            'Car' => '<path d="M4 16V12l2-5h12l2 5v4" /><path d="M4 16h16M7 16v2M17 16v2" /><circle cx="7.5" cy="16" r="1.5" /><circle cx="16.5" cy="16" r="1.5" />',
        ];
    }
}
