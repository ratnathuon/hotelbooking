<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['to', 'subject', 'html_body'])]
class SentEmail extends Model
{
    //
}
