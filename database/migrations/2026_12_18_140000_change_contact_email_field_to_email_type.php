<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;







return new class extends Migration
{
    public function up(): void
    {
        $page = Page::where('slug', 'contact')->first();
        if (!$page) {
            return;
        }

        $section = $page->sections()->where('section_name', 'Contact')->first();
        if (!$section) {
            return;
        }

        $section->fields()->where('field_name', 'Email')->where('field_type', 'input')
            ->update(['field_type' => 'email']);
    }

    public function down(): void
    {
        $page = Page::where('slug', 'contact')->first();
        if (!$page) {
            return;
        }

        $section = $page->sections()->where('section_name', 'Contact')->first();
        if (!$section) {
            return;
        }

        $section->fields()->where('field_name', 'Email')->where('field_type', 'email')
            ->update(['field_type' => 'input']);
    }
};
