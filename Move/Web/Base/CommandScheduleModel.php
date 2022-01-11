<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class CommandScheduleModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'command_schedules';

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function devices()
        {
            return $this->belongsToMany(Device::class)
                        ->withPivot('id')
                        ->withTimestamps();
        }
    }
