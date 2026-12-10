<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_card';

    public $timestamps = false;
    protected $fillable = [
        'id_user',
        'type',
        'status',
        'photo'
    ];

    //Владелец пропуска
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    //Проходы по пропуску
    public function events()
    {
        return $this->hasMany(Event::class, 'id_card', 'id_card');
    }
}
