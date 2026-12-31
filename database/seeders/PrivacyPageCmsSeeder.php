<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Database\Seeders\Concerns\ParsesInfoPage;
use Illuminate\Database\Seeder;

class PrivacyPageCmsSeeder extends Seeder
{
    use ParsesInfoPage;

    





    public function run(): void
    {
        if (Page::where('slug', 'privacy')->exists()) {
            $this->command?->info('privacy page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Privacy Policy',
            'slug' => 'privacy',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'Privacy Policy · Ilumini Books'],
            ['Heading', 'input', 'Privacy Policy'],
            ['Paragraph', 'textarea', "Your family's privacy matters to us. This policy explains what information we collect, how we use it, and how we protect it, especially your child's photo."],
            ['Date', 'input', 'Effective date: November 18, 2026'],
        ]);

        $this->listableSection($page, 'Cards - Data', $order++, ['Heading' => 'input', 'Text' => 'textarea'], [
            ['Heading' => "We Don't Keep Photos", 'Text' => "Your child's photo is used only to create their character, then permanently deleted."],
            ['Heading' => 'Only the Character', 'Text' => 'We keep the illustrated character we create, so we can use it in every book of your subscription and future orders.'],
            ['Heading' => 'Never Sold or Shared', 'Text' => "We never sell your information or use your child's photo for advertising."],
        ]);

        $this->plainSection($page, 'Content', $order++, [
            ['Body', 'textarea', $this->bodyFromBladeFile('front/privacy.blade.php')],
        ]);

        $this->command?->info('privacy page CMS data seeded successfully.');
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
