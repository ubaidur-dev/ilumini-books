<?php

use App\Helpers\SocialIconLibrary;
use App\Models\Page;
use Illuminate\Database\Migrations\Migration;










return new class extends Migration
{
    public function up(): void
    {
        $page = Page::where('slug', 'contact')->first();
        if (!$page) {
            return;
        }

        $section = $page->sections()->where('section_name', 'Contact')->first();
        if (!$section) {
            return;
        }

        $field = $section->fields()->where('field_name', 'Follow Us Icon')->first();
        if (!$field) {
            return;
        }

        $field->options()->delete();

        foreach (array_keys(SocialIconLibrary::icons()) as $key) {
            $field->options()->create([
                'option_label' => $key,
                'option_value' => $key,
            ]);
        }

        if ($field->fieldData && !array_key_exists($field->fieldData->value, SocialIconLibrary::icons())) {
            $field->fieldData->update(['value' => 'Instagram']);
        }
    }

    public function down(): void
    {
        
        
        
        
    }
};
