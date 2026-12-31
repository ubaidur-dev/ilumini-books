<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Database\Seeders\Concerns\ParsesInfoPage;
use Illuminate\Database\Seeder;

class ShippingPageCmsSeeder extends Seeder
{
    use ParsesInfoPage;

    





    public function run(): void
    {
        if (Page::where('slug', 'shipping')->exists()) {
            $this->command?->info('shipping page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Shipping & Delivery',
            'slug' => 'shipping',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'Shipping & Delivery · Ilumini Books'],
            ['Heading', 'input', 'Shipping & Delivery'],
            ['Paragraph', 'textarea', "Every Ilumini book is personalized and printed especially for your child. Here's what to expect after you place your order."],
        ]);

        $this->listableSection($page, 'Cards - Data', $order++, ['Heading' => 'input', 'Stat' => 'input', 'Text' => 'textarea'], [
            ['Heading' => 'Printing', 'Stat' => '8–10', 'Text' => 'business days to print your personalized book'],
            ['Heading' => 'US Shipping', 'Stat' => '3–5', 'Text' => 'business days to arrive at your door after printing'],
            ['Heading' => 'Worldwide Shipping', 'Stat' => '', 'Text' => 'We ship internationally. Costs and delivery times are calculated at checkout.'],
        ]);

        $this->plainSection($page, 'Content', $order++, [
            ['Body', 'textarea', $this->bodyFromBladeFile('front/shipping.blade.php')],
        ]);

        $this->command?->info('shipping page CMS data seeded successfully.');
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
