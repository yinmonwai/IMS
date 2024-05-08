<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'registration_no',
        'permit_type',
        'permit_no',
        'company_name',
        'name',
        'phone',
        'email',
        'password',
        'secondary_email',
        'approve',
        'approve_date',
        'approve_by_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function generateCode()
    {
        $code = rand(1000, 9999);

        UserCode::updateOrCreate(
            ['user_id' => auth()->user()->id],
            ['code' => $code]
        );

        return $code;
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function permit_type_relation(){
        return $this->belongsTo(PermitEndorsementType::class, 'permit_type', 'id');
    }

    public function approve_by(){
        return $this->belongsTo(Admin::class, 'approve_by_id', 'id');
    }
}
