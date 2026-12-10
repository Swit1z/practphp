<?php

namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Src\Auth\IdentityInterface;


class User extends Model implements IdentityInterface
{
    use HasFactory;
    protected $primaryKey = 'id_user';

    public $timestamps = false;
    protected $hidden = [
        'password',
        'token'
    ];
    protected $fillable = [
        'name',
        'login',
        'password',
        'surname',
        'middlename',
        'role',
        'token'
    ];

    protected static function booted()
    {
        static::created(function ($user) {
            $user->password = md5($user->password);
            $user->save();
        });
    }

    //Пропуска пользователя
    public function cards()
    {
        return $this->hasMany(Card::class, 'id_user', 'id_user');
    }

    //Выборка пользователя по первичному ключу
    public function findIdentity(int $id)
    {
        return self::where('id_user', $id)->first();
    }

    //Возврат первичного ключа
    public function getId(): int
    {
        return $this->id_user;
    }

    //Возврат аутентифицированного пользователя
    public function attemptIdentity(array $credentials)
    {
        return self::where(['login' => $credentials['login'],
            'password' => md5($credentials['password'])])->first();
    }
}