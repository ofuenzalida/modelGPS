<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserSmsTemplateModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $title
     * @property string|null $message
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class UserSmsTemplateModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'user_sms_templates';

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'title',
            'message',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
