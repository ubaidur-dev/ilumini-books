<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Database\Seeders\Concerns\ParsesInfoPage;
use Illuminate\Database\Seeder;

class ReturnsPageCmsSeeder extends Seeder
{
    use ParsesInfoPage;

    





    public function run(): void
    {
        if (Page::where('slug', 'returns')->exists()) {
            $this->command?->info('returns page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Returns Policy',
            'slug' => 'returns',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'Returns Policy · Ilumini Books'],
            ['Heading', 'input', 'Returns Policy'],
            ['Paragraph', 'textarea', "Every Ilumini book is personalized and made especially for your child. We want you to love it, and if something isn't right, we're here to help."],
        ]);

        $this->listableSection($page, 'Cards - Data', $order++, ['Heading' => 'input', 'Text' => 'textarea'], [
            ['Heading' => 'Made Just for You', 'Text' => "Personalized books can't be returned or exchanged unless there's a problem with your order."],
            ['Heading' => 'Damaged or Printing Error?', 'Text' => "We'll send a free replacement."],
            ['Heading' => 'Let Us Know in 7 Days', 'Text' => 'Contact us within 7 days of receiving your book.'],
        ]);

        $this->plainSection($page, 'Content', $order++, [
            ['Body', 'textarea', $this->bodyFromBladeFile('front/returns.blade.php')],
        ]);

        $this->command?->info('returns page CMS data seeded successfully.');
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

    private function listableSection(Page $page, string $name, int $order, array $itemFieldTypes, array $items): void
    {
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_name' => $name,
            'order' => $order,
            'section_type' => 'content',
            'is_listable' => 1,
        ]);

        $itemFields = [];
        foreach ($itemFieldTypes as $fieldName => $fieldType) {
            $itemFields[$fieldName] = PageSectionField::create([
                'page_section_id' => $section->id,
                'field_name' => $fieldName,
                'field_type' => $fieldType,
                'is_multiple' => 0,
                'is_required' => 0,
                'is_hidden' => 0,
                'is_related' => 0,
            ]);
        }

        foreach ($items as $itemIndex => $itemData) {
            $item = PageSectionItem::create([
                'page_section_id' => $section->id,
                'order' => $itemIndex + 1,
            ]);

            foreach ($itemData as $fieldName => $value) {
                FieldData::create([
                    'page_section_field_id' => $itemFields[$fieldName]->id,
                    'item_id' => $item->id,
                    'value' => $value,
                ]);
            }
        }
    }
}
