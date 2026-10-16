<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageInteractions extends Model
{
    use HasFactory;
    
 protected $primaryKey = 'pagIntId';
    protected $table = 'page_interactions';
    protected $fillable = [
        'pagIntEventName',
        'pagIntOccurredAt',
        'pagIntSessionId',
        'pagIntPath',
        'pagIntElementOrigin',
        'pagIntService',
        'pagIntUtmSource',
        'pagIntUtmMedium',
        'pagIntUtmCampaign',
        'pagIntReferrerDomain',
        'pagIntConsent',
        'pagIntDurationSeconds',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'pagIntConsent' => 'boolean',
    ];
}


