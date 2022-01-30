<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class CommandScheduleModel
     *
     * @property int                 $id
     * @property int                 $user_id
     * @property string              $connection
     * @property string              $command
     * @property string|null         $parameters
     * @property Carbon              $created_at
     * @property Carbon              $updated_at
     *
     * @property User                $user
     * @property Collection|Device[] $devices
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class CommandScheduleModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'command_schedules';

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'connection',
            'command',
            'parameters',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function devices()
        {
            return $this->belongsToMany(DeviceModel::class)
                        ->withPivot('id')
                        ->withTimestamps();
        }
    }
