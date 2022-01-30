<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserGprsTemplateModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $title
     * @property string|null $message
     * @property string|null $protocol
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserGprsTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'user_gprs_templates';

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'title',
            'message',
            'protocol',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
