<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class FcmTokenModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'fcm_tokens';

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
