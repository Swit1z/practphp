<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turnstile extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_turnstile';

    public $timestamps = false;
    protected $fillable = [
        'name',
        'at_work'
    ];

    //Проходы через турникет
    public function events()
    {
        return $this->hasMany(Event::class, 'id_turnstile', 'id_turnstile');
    }
}
