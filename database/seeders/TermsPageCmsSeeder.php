<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use Database\Seeders\Concerns\ParsesInfoPage;
use Illuminate\Database\Seeder;

class TermsPageCmsSeeder extends Seeder
{
    use ParsesInfoPage;

    





    public function run(): void
    {
        if (Page::where('slug', 'terms')->exists()) {
            $this->command?->info('terms page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Terms & Conditions',
            'slug' => 'terms',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'Terms & Conditions · Ilumini Books'],
            ['Heading', 'input', 'Terms & Conditions'],
            ['Paragraph', 'textarea', 'Thank you for choosing Ilumini Books. Please read these terms carefully before placing your order.'],
            ['Date', 'input', 'Effective date: November 18, 2026'],
        ]);

        $this->plainSection($page, 'Content', $order++, [
            ['Body', 'textarea', $this->bodyFromBladeFile('front/terms.blade.php')],
        ]);

        $this->command?->info('terms page CMS data seeded successfully.');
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
