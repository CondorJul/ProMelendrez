<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    use HasFactory;


    protected $primaryKey = 'quoteReqId';
    protected $table = 'quote_requests';
    protected $fillable = [
        'quoteReqFullName',
        'quoteReqMobilePhone',
        'quoteReqCompanyName',
        'quoteReqEmail',
        'quoteReqServiceInterest',
        'quoteReqMonthlyInvoices',
        'quoteReqMessage',
        'quoteReqDataConsent',
        'quoteReqState',
        'quoteAssignedToTellId',
        'quoteReqComment',
        'quoteReqRegDate',
        'quoteReqStateDate',

        'created_by' ,
        'updated_by'
    ];

    protected $casts = [
        'quoteReqDataConsent' => 'boolean',
    ];
}
