<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConviteAluno extends Model
{
    protected $fillable = [
        'token',
        'created_by_user_id',
        'filial_id',
        'expires_at',
        'active',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'active' => 'boolean',
        'used_at' => 'datetime',
    ];

    public function filial()
    {
        return $this->belongsTo(Filial::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function isValid(): bool
    {
        if (!$this->active || $this->used_at) {
            return false;
        }

        if ($this->expires_at && now()->greaterThan($this->expires_at)) {
            return false;
        }

        return true;
    }
}
