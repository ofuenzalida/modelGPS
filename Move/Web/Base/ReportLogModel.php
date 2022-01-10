<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ReportLogModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'report_logs';

        protected $casts = [
            'user_id' => 'int',
            'type'    => 'int',
            'size'    => 'int',
            'is_send' => 'bool',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
