<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PasswordResetModel
     *
     * @property string      $email
     * @property string      $token
     * @property Carbon|null $created_at
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
     */
    class PasswordResetModel extends Model
    {
        protected $connection   = 'pgsql_bsa_move_gps_bsa';
        protected $table        = 'password_resets';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $hidden = [
            'token',
        ];

        protected $fillable = [
            'email',
            'token',
        ];
    }
