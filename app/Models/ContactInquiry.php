<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    /**
     * Project types offered in the contact form (value => label).
     */
    public const PROJECT_TYPES = [
        'ui-ux-design' => 'UI/UX Design',
        'website-design' => 'Website Design',
        'web-app-design' => 'Web Application Design',
        'mobile-app-design' => 'Mobile App Design',
        'branding' => 'Branding & Identity',
        'design-system' => 'Design System',
        'other' => 'Something else',
    ];

    /**
     * Budget ranges offered in the contact form (value => label).
     */
    public const BUDGET_RANGES = [
        'under-10k' => 'Under $10k',
        '10k-25k' => '$10k – $25k',
        '25k-50k' => '$25k – $50k',
        '50k-100k' => '$50k – $100k',
        '100k-plus' => '$100k+',
        'not-sure' => 'Not sure yet',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'company',
        'project_type',
        'budget_range',
        'message',
        'ip_address',
        'user_agent',
    ];

    /**
     * Human-readable label for the stored project type.
     */
    public function getProjectTypeLabelAttribute(): string
    {
        return self::PROJECT_TYPES[$this->project_type] ?? $this->project_type;
    }

    /**
     * Human-readable label for the stored budget range.
     */
    public function getBudgetRangeLabelAttribute(): string
    {
        return self::BUDGET_RANGES[$this->budget_range] ?? $this->budget_range;
    }
}
