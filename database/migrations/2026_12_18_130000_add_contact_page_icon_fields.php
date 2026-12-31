<?php

use App\Helpers\IconLibrary;
use App\Models\FieldData;
use App\Models\FieldOption;
use App\Models\Page;
use App\Models\PageSectionField;
use Illuminate\Database\Migrations\Migration;






return new class extends Migration
{
    private array $icons = [
        'Email Icon' => 'Mail',
        'Response Time Icon' => 'Clock',
        'Follow Us Icon' => 'Instagram',
    ];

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

        $options = IconLibrary::icons();

        foreach ($this->icons as $fieldName => $defaultIcon) {
            if ($section->fields()->where('field_name', $fieldName)->exists()) {
                continue;
            }

            $field = PageSectionField::create([
                'page_section_id' => $section->id,
                'field_name' => $fieldName,
                'field_type' => 'radio',
                'is_multiple' => 0,
                'is_required' => 0,
                'is_hidden' => 0,
                'is_related' => 0,
            ]);

            foreach (array_keys($options) as $key) {
                FieldOption::create([
                    'page_section_field_id' => $field->id,
                    'option_label' => $key,
                    'option_value' => $key,
                ]);
            }

            FieldData::create([
                'page_section_field_id' => $field->id,
                'value' => $defaultIcon,
            ]);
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

        $section->fields()->whereIn('field_name', array_keys($this->icons))->get()->each(function ($field) {
            $field->fieldData()->delete();
            $field->options()->delete();
            $field->delete();
        });
    }
};
