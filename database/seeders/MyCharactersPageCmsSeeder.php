<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Illuminate\Database\Seeder;

class MyCharactersPageCmsSeeder extends Seeder
{
    







    public function run(): void
    {
        if (Page::where('slug', 'my-characters')->exists()) {
            $this->command?->info('my-characters page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'My Characters',
            'slug' => 'my-characters',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'My Characters · Ilumini Books'],
            ['Heading', 'input', 'My Characters'],
            ['Paragraph', 'textarea', 'Create a character for each child once, then use it in every book, with no new photo needed.'],
        ]);

        $this->plainSection($page, 'Guest', $order++, [
            ['Heading', 'input', 'Sign in to create a new character'],
            ['Paragraph', 'textarea', 'Save a character for each child in your family and make new books for them anytime, without uploading a photo again.'],
            ['Sign In Button', 'input', 'Sign In'],
            ['Create Account Button', 'input', 'Create Account'],
            ['Guest Note', 'textarea', 'No account? You can still order any book as a guest from'],
        ]);

        $this->listableSection($page, 'Guest Faces - Data', $order++, ['Image' => 'image'], [
            ['Image' => asset('front/ilumini/img/char-sofia.webp')],
            ['Image' => asset('front/ilumini/img/char-mateo.webp')],
            ['Image' => asset('front/ilumini/img/char-lucas.webp')],
        ]);

        $this->command?->info('my-characters page CMS data seeded successfully.');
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
