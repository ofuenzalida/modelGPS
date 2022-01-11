<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\ChecklistHistory;
    use App\Models\Bsa\Move\Web\ChecklistRow;
    use App\Models\Bsa\Move\Web\ChecklistRowHistory;
    use App\Models\Bsa\Move\Web\ChecklistTemplate;
    use App\Models\Bsa\Move\Web\DeviceService;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistModel
     *
     * @property int                           $id
     * @property int|null                      $template_id
     * @property int|null                      $service_id
     * @property string                        $name
     * @property int                           $type
     * @property string|null                   $signature
     * @property Carbon|null                   $time_completed
     * @property Carbon                        $created_at
     * @property Carbon                        $updated_at
     *
     * @property DeviceService|null            $device_service
     * @property ChecklistTemplate|null        $checklist_template
     * @property Collection|ChecklistHistory[] $checklist_histories
     * @property Collection|ChecklistRow[]     $checklist_rows
     * @property ChecklistRowHistory           $checklist_row_history
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChecklistModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'checklist';

        protected $casts = [
            'template_id' => 'int',
            'service_id'  => 'int',
            'type'        => 'int',
        ];

        protected $dates = [
            'time_completed',
        ];

        public function device_service()
        {
            return $this->belongsTo(DeviceService::class, 'service_id');
        }

        public function checklist_template()
        {
            return $this->belongsTo(ChecklistTemplate::class, 'template_id');
        }

        public function checklist_histories()
        {
            return $this->hasMany(ChecklistHistory::class);
        }

        public function checklist_rows()
        {
            return $this->hasMany(ChecklistRow::class);
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistory::class);
        }
    }
