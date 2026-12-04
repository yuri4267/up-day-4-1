<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public const NEW = 'Новая';
    public const STUDYING = 'Идет обучение';
    public const COMPLETED = 'Обучение завершено';
    public const STATUSES = [self::NEW, self::STUDYING, self::COMPLETED];
    public const PAYMENTS = ['Наличными', 'Банковской картой'];
    protected $fillable = ['course_id', 'start_date', 'payment_method', 'status'];

    protected function casts()
    {
        return ['start_date' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
