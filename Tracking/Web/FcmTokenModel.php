<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class FcmTokenModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
            return $this->belongsTo(User::class);
        }
    }
