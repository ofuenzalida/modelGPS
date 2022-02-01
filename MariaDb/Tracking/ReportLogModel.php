<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ReportLogModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $email
     * @property string      $title
     * @property int         $type
     * @property string      $format
     * @property int         $size
     * @property bool        $is_send
     * @property string|null $error
     * @property string      $data
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ReportLogModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'report_logs';

        protected $casts = [
            'user_id' => 'int',
            'type'    => 'int',
            'size'    => 'int',
            'is_send' => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'email',
            'title',
            'type',
            'format',
            'size',
            'is_send',
            'error',
            'data',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
