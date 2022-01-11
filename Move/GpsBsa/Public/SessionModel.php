<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SessionModel
     *
     * @property string      $id
     * @property int|null    $user_id
     * @property string|null $ip_address
     * @property string|null $user_agent
     * @property string      $payload
     * @property int         $last_activity
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class SessionModel extends Model
    {
        protected $connection   = 'pgsql_bsa_move_gps_bsa';
        protected $table        = 'sessions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id'       => 'int',
            'last_activity' => 'int',
        ];

        protected $fillable = [
            'id',
            'user_id',
            'ip_address',
            'user_agent',
            'payload',
            'last_activity',
        ];
    }
