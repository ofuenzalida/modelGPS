<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class FcmTokenModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $token
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class FcmTokenModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'fcm_tokens';

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $hidden = [
            'token',
        ];

        protected $fillable = [
            'user_id',
            'token',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
