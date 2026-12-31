<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use Illuminate\Database\Seeder;

class OurBooksPageCmsSeeder extends Seeder
{
    





    public function run(): void
    {
        if (Page::where('slug', 'our-books')->exists()) {
            $this->command?->info('our-books page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Our Books',
            'slug' => 'our-books',
            'is_cms' => 0,
        ]);

        $order = 1;

        $this->plainSection($page, 'Intro', $order++, [
            ['Meta Title', 'input', 'Our Books · Ilumini Books'],
            ['Heading', 'input', 'Our Books'],
            ['Paragraph', 'textarea', 'Personalized stories where your child becomes the hero. Find the perfect adventure for your little one, in English or Spanish.'],
        ]);

        $this->plainSection($page, 'Subscription', $order++, [
            ['Tag', 'input', 'Save $40'],
            ['Heading', 'input', 'The 4-Book Subscription'],
            ['Paragraph', 'textarea', 'Get 4 personalized stories for just <b>$26.99 each</b> instead of $36.99, or <b>$21.99</b> in softcover. Choose a full collection or mix & match books from different collections, then get them all at once or one a month.'],
            ['Start Button Text', 'input', 'Start Subscription'],
            ['Mix Button Text', 'input', 'Mix & Match 4 Books'],
        ]);

        
        
        
        
        

        $this->plainSection($page, 'Mix And Match', $order++, [
            ['Hint', 'textarea', 'Mix & Match: tap "Add" on any 4 books. With monthly delivery, they ship in the order you pick them.'],
        ]);

        $this->command?->info('our-books page CMS data seeded successfully.');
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
