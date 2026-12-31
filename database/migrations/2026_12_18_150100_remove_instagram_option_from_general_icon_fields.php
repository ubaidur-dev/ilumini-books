<?php

use App\Models\FieldOption;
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

        foreach (['Email Icon', 'Response Time Icon'] as $fieldName) {
            $field = $section->fields()->where('field_name', $fieldName)->first();
            if ($field) {
                $field->options()->where('option_value', 'Instagram')->delete();
            }
        }
    }

    public function down(): void
    {
        $page = Page::where('slug', 'contact')->first();
        if (!$page) {
            return;
        }

        $section = $page->sections()->where('section_name', 'Contact')->first();
        if (!$section) {
            return;
        }

        foreach (['Email Icon', 'Response Time Icon'] as $fieldName) {
            $field = $section->fields()->where('field_name', $fieldName)->first();
            if ($field && !$field->options()->where('option_value', 'Instagram')->exists()) {
                FieldOption::create([
                    'page_section_field_id' => $field->id,
                    'option_label' => 'Instagram',
                    'option_value' => 'Instagram',
                ]);
            }
        }
    }
};
