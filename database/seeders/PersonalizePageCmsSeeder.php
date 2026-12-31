<?php

namespace Database\Seeders;

use App\Helpers\IconLibrary;
use App\Models\FieldData;
use App\Models\FieldOption;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\PageSectionField;
use App\Models\PageSectionItem;
use Illuminate\Database\Seeder;

class PersonalizePageCmsSeeder extends Seeder
{
    









    public function run(): void
    {
        if (Page::where('slug', 'personalize')->exists()) {
            $this->command?->info('personalize page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Personalize (Book Details)',
            'slug' => 'personalize',
            'is_cms' => 0,
        ]);

        $order = 1;

        
        
        
        $this->listableSection($page, 'Perks - Data', $order++, [], ['Icon' => 'radio', 'Text' => 'input'], [
            ['Icon' => 'Book', 'Text' => 'Hardcover or softcover, printed in the USA'],
            ['Icon' => 'Clock', 'Text' => 'Printed in 8–10 business days'],
            ['Icon' => 'Shield', 'Text' => 'Damaged or misprinted? We replace it'],
            ['Icon' => 'Globe', 'Text' => 'Available in English or Spanish'],
        ], ['Icon' => array_keys(IconLibrary::icons())]);

        $this->plainSection($page, 'Specs', $order++, [
            ['Spec 1', 'input', 'Ages 2–8'],
            ['Spec 2', 'input', '30 full-color pages'],
            ['Spec 3', 'input', '8″ × 8″ <span>(16″ × 8″ open)</span>'],
        ]);

        $this->plainSection($page, 'Step 1 - Name', $order++, [
            ['Heading', 'input', "Your child's name"],
            ['Hint', 'input', "Exactly as you'd like it printed in the book. Up to 14 letters."],
            ['Gender Hint', 'input', 'So the story uses the right words for your child (he or she).'],
        ]);

        $this->plainSection($page, 'Step 2 - Photo', $order++, [
            ['Heading', 'input', 'Upload a photo'],
            ['Example Caption', 'textarea', '<b>One clear photo</b> becomes their storybook character.'],
            ['Drop Title', 'input', 'Choose a photo'],
            ['Drop Subtitle', 'input', 'or drag it here · JPG or PNG'],
            ['Tip 1', 'input', 'Clear, front-facing face'],
            ['Tip 2', 'input', 'Good, natural light'],
            ['Tip 3', 'input', 'Only your child in the photo'],
            ['Consent Text', 'input', "I'm this child's parent or legal guardian, or I have their permission. The photo is deleted once the character is created."],
        ]);

        $this->plainSection($page, 'Step 3 - Character', $order++, [
            ['Heading', 'input', 'Create their character'],
            ['Button Text', 'input', '&#10024; Create My Character'],
            ['Meet Heading', 'input', 'Meet your hero!'],
            ['Result Caption', 'input', 'This is the character that will appear in the book.'],
        ]);

        $this->plainSection($page, 'Step 4 - Dedication', $order++, [
            ['Heading', 'input', 'Add a dedication or gift message <span class="opt">(optional)</span>'],
            ['Placeholder', 'input', 'To our brave Sophia, with all our love. Mom & Dad'],
        ]);

        $this->plainSection($page, 'Buy', $order++, [
            ['Button Text', 'input', 'Add to Cart'],
            ['Need Hint', 'input', "Add your child's name to begin."],
        ]);

        $this->plainSection($page, 'Peek Inside', $order++, [
            ['Heading', 'input', 'Peek Inside'],
            ['Subtext', 'input', "Sample pages. Your child's name and character appear on every page."],
        ]);

        $this->plainSection($page, 'Reviews', $order++, [
            ['Heading', 'input', 'What Families Say'],
            ['Note', 'input', 'Example reviews shown for preview.'],
        ]);

        $this->command?->info('personalize page CMS data seeded successfully.');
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

    private function listableSection(Page $page, string $name, int $order, array $sectionFields, array $itemFieldTypes, array $items, array $fieldOptions = []): void
    {
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_name' => $name,
            'order' => $order,
            'section_type' => 'content',
            'is_listable' => 1,
        ]);

        foreach ($sectionFields as [$fieldName, $fieldType, $value]) {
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

            
            
            foreach (($fieldOptions[$fieldName] ?? []) as $optionIndex => $optionLabel) {
                FieldOption::create([
                    'page_section_field_id' => $itemFields[$fieldName]->id,
                    'option_label' => $optionLabel,
                    'option_value' => $optionLabel,
                    'order' => $optionIndex + 1,
                ]);
            }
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
