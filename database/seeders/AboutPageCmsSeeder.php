<?php

namespace Database\Seeders;

use App\Models\FieldData;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use Illuminate\Database\Seeder;

class AboutPageCmsSeeder extends Seeder
{
    





    public function run(): void
    {
        if (Page::where('slug', 'about')->exists()) {
            $this->command?->info('about page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Our Story',
            'slug' => 'about',
            'is_cms' => 0,
        ]);

        $this->plainSection($page, 'Our Story', 1, [
            ['Meta Title', 'input', 'Our Story · Ilumini Books'],
            ['Opening', 'input', 'Every child has a story worth telling.'],
            ['Lead', 'input', 'At Ilumini Books, we believe every child deserves to see themselves as the hero of an extraordinary story.'],
            ['Paragraphs', 'textarea', '<p>Born from a love of storytelling and the joy of watching children discover the world, Ilumini began with a simple dream: to create books that would make every child feel special.</p><p>As a writer and grandmother, I have always believed that stories have the power to shape how children see themselves and the world around them. I wanted to bring that belief to life through books filled with imagination, discovery, and meaningful lessons.</p><p>Today, we create beautifully illustrated, personalized books where children become part of the adventure. Each story is thoughtfully crafted to celebrate what makes every child unique, encouraging them to dream, explore, and believe in themselves.</p><p>More than just books, we hope to create lasting memories, meaningful connections, and stories children will treasure for years to come.</p>'],
            ['Image 1', 'image', asset('front/ilumini/img/story-max.webp')],
            ['Image 2', 'image', asset('front/ilumini/img/story-steve.webp')],
            ['Image 3', 'image', asset('front/ilumini/img/story-anna.webp')],
            ['Quote', 'textarea', 'Because some stories are more than stories. <span class="nb">They become <span class="magic">part of us.</span></span>'],
            ['Button Text', 'input', 'Explore Our Books'],
        ]);

        $this->command?->info('about page CMS data seeded successfully.');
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
