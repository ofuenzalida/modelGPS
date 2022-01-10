<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ScheduleModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property int         $subject_id
     * @property string      $subject_type
     * @property string      $type
     * @property string|null $parameters
     * @property Carbon      $schedule_at
     * @property Carbon|null $last_run_at
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ScheduleModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'schedules';

        protected $casts = [
            'user_id'    => 'int',
            'subject_id' => 'int',
        ];

        protected $dates = [
            'schedule_at',
            'last_run_at',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
