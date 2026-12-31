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

class HomePageCmsSeeder extends Seeder
{
    






    public function run(): void
    {
        if (Page::where('slug', 'home-page')->exists()) {
            $this->command?->info('home-page already exists, skipping.');
            return;
        }

        $page = Page::create([
            'name' => 'Home Page',
            'slug' => 'home-page',
            'is_cms' => 0,
        ]);

        $order = 1;

        
        $this->plainSection($page, 'Hero', $order++, [
            ['Heading 1', 'input', 'Their Name.'],
            ['Heading 2', 'input', 'Their Story.'],
            ['Heading 3', 'input', 'Their Magic.'],
            ['Subheading', 'textarea', 'Personalized storybooks that make your child the hero, inspire imagination, nurture values, and create memories that last a lifetime.'],
            ['Button Text', 'input', 'Explore Our Collections'],
            ['Image 1', 'image', asset('front/ilumini/img/hero-sophie7.webp')],
            ['Image 2', 'image', asset('front/ilumini/img/hero-adam6.webp')],
            ['Image 3', 'image', asset('front/ilumini/img/hero-talia.webp')],
            ['Meta Title', 'input', 'Ilumini Books Pastel'],
        ]);

        
        $this->listableSection($page, 'Featured Books', $order++, [
            ['Heading', 'input', 'Little Heroes. Big Wonder.'],
            ['Paragraph', 'textarea', 'Magical adventures, meaningful moments, and stories made just for them.'],
        ], ['Image' => 'image', 'Title' => 'input', 'Subtitle' => 'input', 'Link' => 'input'], [
            ['Image' => asset('front/ilumini/img/feat-michael2.webp'), 'Title' => 'Michael Meets Moses', 'Subtitle' => 'The beginning of an extraordinary journey', 'Link' => route('front.personalize') . '?b=faith-michael'],
            ['Image' => asset('front/ilumini/img/feat-sophie2.webp'), 'Title' => 'Sophie and The Not So Perfect Day', 'Subtitle' => 'Finding joy in little imperfections', 'Link' => route('front.personalize') . '?b=feel-sophie'],
            ['Image' => asset('front/ilumini/img/feat-max.webp'), 'Title' => 'Max and The Secret of The Stars', 'Subtitle' => 'A universe of endless possibilities', 'Link' => route('front.personalize') . '?b=mag-max'],
            ['Image' => asset('front/ilumini/img/feat-bee2.webp'), 'Title' => "Hello Bee... I'm Carol", 'Subtitle' => 'Little wings, big purpose', 'Link' => route('front.personalize') . '?b=nat-bee'],
        ]);

        
        $this->listableSection($page, 'Collections', $order++, [
            ['Heading', 'input', 'Explore our collections'],
        ], ['Image' => 'image', 'Title' => 'input', 'Description' => 'textarea', 'Link' => 'input'], [
            ['Image' => asset('front/ilumini/img/col2/magical3.webp'), 'Title' => 'Magical Adventures', 'Description' => 'Extraordinary journeys of wonder and imagination.', 'Link' => route('front.our-books') . '#magical'],
            ['Image' => asset('front/ilumini/img/col2/faith2.webp'), 'Title' => 'Heroes of Faith', 'Description' => 'Timeless stories of faith, courage, and wisdom.', 'Link' => route('front.our-books') . '#faith'],
            ['Image' => asset('front/ilumini/img/col2/feelings.webp'), 'Title' => 'The Feelings Club', 'Description' => 'Stories that help little hearts understand big feelings.', 'Link' => route('front.our-books') . '#feelings'],
            ['Image' => asset('front/ilumini/img/col2/nature2.webp'), 'Title' => "Nature's Wonders", 'Description' => 'Enchanting stories of growth and discovery.', 'Link' => route('front.our-books') . '#nature'],
            ['Image' => asset('front/ilumini/img/col2/family2.webp'), 'Title' => 'The Love We Share', 'Description' => 'Heartwarming stories of family and connection.', 'Link' => route('front.our-books') . '#love'],
        ]);

        
        $this->plainSection($page, 'Character Faces', $order++, [
            ['Heading 1', 'input', 'Their Look.'],
            ['Heading 2', 'input', 'Their Magic.'],
            ['Heading 3', 'input', 'Their Story.'],
            ['Paragraph', 'textarea', 'Make the hero of every page look just like your child.'],
        ]);

        
        $this->plainSection($page, 'Personalize Demo', $order++, [
            ['Heading', 'input', 'Every Little Hero Has a Story.'],
            ['Save Note', 'input', 'Save 20% when you buy two personalized books.'],
            ['Paragraph', 'textarea', 'Personalize their name, choose their adventure, and watch their imagination come alive in illustrated books that inspire confidence, kindness, and big dreams.'],
            ['Code Note', 'textarea', 'Use code <b>SUMMER20</b> for 20% off your second book.'],
        ]);

        
        $this->listableSection($page, 'Shop By', $order++, [
            ['Heading', 'input', 'Find their next favorite.'],
        ], ['Image' => 'image', 'Label' => 'input', 'Link' => 'input'], [
            ['Image' => asset('front/ilumini/img/tile-kids.webp'), 'Label' => 'Nature', 'Link' => route('front.our-books') . '#nature'],
            ['Image' => asset('front/ilumini/img/tile-emotions2.webp'), 'Label' => 'Emotions', 'Link' => route('front.our-books') . '#feelings'],
            ['Image' => asset('front/ilumini/img/tile-occasion.webp'), 'Label' => 'Adventures', 'Link' => route('front.our-books') . '#magical'],
        ]);

        
        $this->listableSection($page, 'Bestsellers', $order++, [
            ['Heading', 'input', 'Best selling books'],
        ], ['Image' => 'image', 'Title' => 'input', 'Subtitle' => 'input', 'Link' => 'input'], [
            ['Image' => asset('front/ilumini/img/best-salo2.webp'), 'Title' => 'Salo Meets Joseph', 'Subtitle' => 'A story of faith, forgiveness, and resilience', 'Link' => route('front.personalize') . '?b=faith-salo'],
            ['Image' => asset('front/ilumini/img/best-max2.webp'), 'Title' => "Max's Emotion Doors", 'Subtitle' => 'Every feeling opens a new door', 'Link' => route('front.personalize') . '?b=feel-max'],
            ['Image' => asset('front/ilumini/img/best-michelle2.webp'), 'Title' => "Michelle and the Dragon's Secret", 'Subtitle' => 'How a little spark of kindness changed a kingdom', 'Link' => route('front.personalize') . '?b=mag-michelle'],
            ['Image' => asset('front/ilumini/img/best-anna.webp'), 'Title' => "Anna's Little Seed Adventure", 'Subtitle' => 'Little seed, big dreams', 'Link' => route('front.personalize') . '?b=nat-anna'],
        ]);

        
        $this->listableSection($page, 'Reviews', $order++, [
            ['Heading', 'input', 'Loved by Families'],
        ], ['Title' => 'input', 'Quote' => 'textarea', 'Name' => 'input', 'Stars' => 'radio'], [
            ['Title' => 'A Story Just for Her', 'Quote' => 'Seeing my daughter’s face light up when she found herself in the story was priceless. Such a beautiful keepsake!', 'Name' => 'Sarah M.', 'Stars' => '5'],
            ['Title' => 'More Than Just a Book', 'Quote' => 'The illustrations are stunning, and I love the meaningful lessons woven into the story. My son asks to read it every night!', 'Name' => 'Jessica R.', 'Stars' => '5'],
            ['Title' => 'A Gift to Treasure', 'Quote' => 'Such a thoughtful and unique gift! My kids absolutely loved seeing themselves as the heroes of their own adventure.', 'Name' => 'Emely W.', 'Stars' => '5'],
        ], ['Stars' => ['1', '2', '3', '4', '5']]);

        
        $howItWorksOrder = $order++;
        $this->plainSection($page, 'How It Works', $howItWorksOrder, [
            ['Heading', 'input', 'How It Works'],
            ['Subheading', 'textarea', 'One clear photo is all it takes to make your child the hero of their own story.'],
            ['Button Text', 'input', 'Start Their Story'],
            ['Photo Caption', 'input', 'Their photo'],
            ['Character Caption', 'input', 'Their character'],
        ]);

        
        
        
        
        $this->listableSection($page, 'Example Pairs', $howItWorksOrder, [], [
            'Photo Image' => 'image', 'Photo Alt' => 'input', 'Character Image' => 'image', 'Character Alt' => 'input',
        ], [
            ['Photo Image' => asset('front/ilumini/img/how/photo.webp'), 'Photo Alt' => 'Photo of a smiling boy with curly brown hair', 'Character Image' => asset('front/ilumini/img/how/character.webp'), 'Character Alt' => 'The same boy as an illustrated storybook character'],
            ['Photo Image' => asset('front/ilumini/img/how/photo3.webp'), 'Photo Alt' => 'Photo of a smiling girl with long wavy brown hair', 'Character Image' => asset('front/ilumini/img/how/character2.webp'), 'Character Alt' => 'The same girl as an illustrated storybook character'],
        ]);

        
        
        
        $this->listableSection($page, 'How It Works', $howItWorksOrder, [], ['Icon' => 'radio', 'Title' => 'input', 'Text' => 'textarea'], [
            ['Icon' => 'Book', 'Title' => 'Choose Their Story', 'Text' => 'Pick an adventure they’ll love.'],
            ['Icon' => 'Pencil', 'Title' => 'Add Their Name', 'Text' => 'Their name appears right on the cover.'],
            ['Icon' => 'Camera', 'Title' => 'Upload a Photo', 'Text' => 'A clear, front-facing photo from your phone works.'],
            ['Icon' => 'Smile', 'Title' => 'Create Their Character', 'Text' => 'We draw your child as the illustrated hero of the book.'],
            ['Icon' => 'Package', 'Title' => 'Delivered to Your Door', 'Text' => 'Printed with care and shipped fast.'],
        ], ['Icon' => array_keys(IconLibrary::icons())]);

        
        $this->listableSection($page, 'FAQ', $order++, [
            ['Heading', 'input', 'Frequently Asked Questions'],
        ], ['Question' => 'input', 'Answer' => 'textarea'], [
            ['Question' => 'How do I make a personalized children’s book with my child’s photo?', 'Answer' => 'Choose your story, enter your child’s name, and upload a photo. We\'ll create a beautifully illustrated character inspired by your child.'],
            ['Question' => 'What kind of photo should I upload?', 'Answer' => 'One clear, well-lit photo of your child’s face, looking at the camera. A JPG or PNG from your phone works perfectly, and one photo is all we need to create their character.'],
            ['Question' => 'Can I see the book before ordering?', 'Answer' => 'Yes. Each book includes sample illustrations, and many include a Peek Inside with sample pages. You’ll also see your child’s character before adding the book to your cart.'],
            ['Question' => 'What ages are Ilumini books for?', 'Answer' => 'Ilumini Books are thoughtfully created for children ages 2 to 8. Little ones will love sharing these magical stories with their families, while older children can enjoy exploring each adventure on their own.'],
            ['Question' => 'What size is the book?', 'Answer' => 'Each Ilumini book is 8″ × 8″ (16″ × 8″ when open) with 30 full-color pages, and comes in hardcover or softcover.'],
            ['Question' => 'Is a personalized book a good gift for a birthday or from grandparents?', 'Answer' => 'Absolutely! Our personalized books make thoughtful gifts for birthdays, holidays, and special occasions. Add your gift message as the dedication, and it will be printed inside the book. Prices are never included in the package.'],
            ['Question' => 'Can I make a personalized book for siblings?', 'Answer' => 'Yes! Our The Love We Share collection stars two children, perfect for two brothers, two sisters, or a brother and sister. Just add each child’s name and photo, and we’ll create a character for both of them.'],
            ['Question' => 'Do you have personalized children’s books in Spanish?', 'Answer' => 'Yes! Every Ilumini book is available in English or Spanish. Simply choose your language when you personalize the book.'],
            ['Question' => 'How does the subscription work?', 'Answer' => 'Get 4 personalized books and save $40. Choose a full collection or mix and match any 4 books, in hardcover or softcover, and receive them all at once or one a month. Your subscription ends after the fourth book.'],
            ['Question' => 'Do I need an account to order?', 'Answer' => 'No, you can check out as a guest. Creating an account lets you track your orders, manage your subscription, and save your child’s character for future books.'],
            ['Question' => 'Can I use the same character in another book?', 'Answer' => 'Yes. When you have an account, your child’s illustrated character is saved, so you can use it in future books and in every book of your subscription without uploading a new photo.'],
            ['Question' => 'Is my child’s photo safe?', 'Answer' => 'Yes. Your child’s photo is used only to create their illustrated character, which we use to design their personalized books. We do not store the original photo: it is deleted once the character is created.'],
            ['Question' => 'How long does shipping take?', 'Answer' => 'Each Ilumini book is made especially for you and printed in the USA. Printing takes approximately 8–10 business days, and delivery within the US takes about 3–5 business days. We also ship worldwide, and international delivery times are shown at checkout.'],
            ['Question' => 'What if my book arrives damaged?', 'Answer' => 'If your book arrives damaged, has a printing defect, or doesn’t match the personalization you entered, we’ll send you a free replacement.'],
        ]);

        
        $this->listableSection($page, 'Benefits', $order++, [], ['Icon' => 'radio', 'Title' => 'input', 'Text' => 'textarea'], [
            ['Icon' => 'Pencil', 'Title' => 'Beautifully Illustrated', 'Text' => 'Every page brings imagination and discovery to life.'],
            ['Icon' => 'Globe', 'Title' => 'English or Spanish', 'Text' => 'Every story is available in English or Spanish.'],
            ['Icon' => 'Gift', 'Title' => 'Perfect for Gifting', 'Text' => 'Thoughtful gifts for every occasion and milestone.'],
            ['Icon' => 'Package', 'Title' => 'Fast Shipping, Printed in the USA', 'Text' => 'Made with care and delivered right to your door.'],
        ], ['Icon' => array_keys(IconLibrary::icons())]);

        
        $this->plainSection($page, 'Club', $order++, [
            ['Heading', 'input', 'New stories, straight to you.'],
            ['Paragraph', 'textarea', 'Be first to hear about new books and special offers.'],
        ]);

        $this->command?->info('home-page CMS data seeded successfully.');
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
