<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PasswordResetModel
     *
     * @property string      $email
     * @property string      $token
     * @property Carbon|null $created_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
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
