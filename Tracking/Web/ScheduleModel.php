<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class ScheduleModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'schedules';

        protected $casts = [
            'user_id'    => 'int',
            'subject_id' => 'int',
        ];

        protected $dates = [
            'schedule_at',
            'last_run_at',
        ];

        protected $fillable = [
            'user_id',
            'subject_id',
            'subject_type',
            'type',
            'parameters',
            'schedule_at',
            'last_run_at',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
