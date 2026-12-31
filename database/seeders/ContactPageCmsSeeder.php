<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use Illuminate\Database\Seeder;

class ContactPageCmsSeeder extends Seeder
{
    





    public function run(): void
    {
        if (Page::where('slug', 'contact')->exists()) {
            $this->command?->info('contact page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Contact Us',
            'slug' => 'contact',
            'is_cms' => 0,
        ]);

        $this->plainSection($page, 'Contact', 1, [
            ['Meta Title', 'input', 'Contact Us · Ilumini Books'],
            ['Heading', 'input', 'Contact Us'],
            ['Opening', 'input', "We'd love to hear from you!"],
            ['Lead', 'textarea', 'Have a question about your order, personalization, or our books? Send us a message and our team will get back to you.'],
            ['Email', 'input', 'hello@iluminibooks.com'],
            ['Response Time', 'input', 'We reply within 24–48 hours'],
        ]);

        $this->command?->info('contact page CMS data seeded successfully.');
    }

    private function plainSection(Page $page, string $name, int $order, array $fields): void
    {
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_name' => $name,
            'order' => $order,
            'section_type' => 'content',
            'is_listable' => 0,
        ]);

        foreach ($fields as [$fieldName, $fieldType, $value]) {
            $field = PageSectionField::create([
                'page_section_id' => $section->id,
                'field_name' => $fieldName,
                'field_type' => $fieldType,
                'is_multiple' => 0,
                'is_required' => 0,
                'is_hidden' => 0,
                'is_related' => 0,
            ]);

            FieldData::create([
                'page_section_field_id' => $field->id,
                'value' => $value,
            ]);
        }
    }
}
