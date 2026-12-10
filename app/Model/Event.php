<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_event';

    public $timestamps = false;
    protected $fillable = [
        'id_card',
        'id_turnstile',
        'date_time',
        'direction',
        'admission'
    ];

    //Пропуск, по которому был проход
    public function card()
    {
        return $this->belongsTo(Card::class, 'id_card', 'id_card');
    }

    //Турникет, через который был проход
    public function turnstile()
    {
        return $this->belongsTo(Turnstile::class, 'id_turnstile', 'id_turnstile');
    }
}
