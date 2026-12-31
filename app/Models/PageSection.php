<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id', 'page_id', 'section_name', 'slug', 'order', 'section_type', 'is_listable', 'related_section_id',
        'relation_type', 'relation'
    ];

    static array $RELATIONSHIP_TYPES = [
        'child' => 'Child',
        'parent' => 'Parent',
    ];

    const ELOQUENT_RELATION_MAP = [
        'child' => [
            'hasMany' => 'has_many',
            'hasOne' => 'has_one',
            'belongsToMany' => 'many_to_many',
            'morphMany' => 'morph_many',
        ],
        'parent' => [
            'belongsTo' => 'belongs_to',
            'morphTo' => 'morph_to',
            'belongsToMany' => 'many_to_many',
        ],
    ];

    
    const ELOQUENT_METHOD_MAP = [
        
        'child' => [
            'has_many' => 'hasMany',
            'has_one' => 'hasOne',
            'many_to_many' => 'belongsToMany',
            'morph_many' => 'morphMany',
        ],
        
        'parent' => [
            'belongs_to' => 'belongsTo',
            'morph_to' => 'morphTo',
            'many_to_many' => 'belongsToMany',
        ],
    ];

    protected $casts = [
        'is_listable' => 'boolean',
        'child_page_id' => 'array',
    ];

    





    public function relatedModule()
    {
        $relationType = $this->relation_type; 
        $relation = $this->relation;         
        $relatedModel = PageSection::class;         

        
        if (
            !isset(self::ELOQUENT_METHOD_MAP[$relationType]) ||
            !isset(self::ELOQUENT_METHOD_MAP[$relationType][$relation])
        ) {
            return $this->hasMany($relatedModel, 'id', 'id')->where('pages.id', 0);
        }

        return match ($relationType) {
            'child' => $this->hasOne($relatedModel, 'id', 'related_section_id'),
            'parent' => $this->belongsTo($relatedModel, 'related_section_id', 'id'),
            default => $this->hasMany($relatedModel, 'id', 'id')->where('pages.id', 0),
        };
    }

    





    public static function getRelationMapping(string $relationType): ?array
    {
        return collect(self::ELOQUENT_METHOD_MAP)
            ->map(function ($relations, $direction) use ($relationType) {
                return isset($relations[$relationType])
                    ? ['direction' => $direction, 'method' => $relationType] : null;
            })->filter()->first();
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function fields()
    {
        return $this->hasMany(PageSectionField::class);
    }

    public function fieldList(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->hasMany(PageSectionField::class)->pluck('field_name', 'id'),
        );
    }

    public function items()
    {
        return $this->hasMany(PageSectionItem::class);
    }

    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }
}
