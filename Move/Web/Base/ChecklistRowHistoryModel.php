<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Checklist;
    use App\Models\Bsa\Move\Web\ChecklistHistory;
    use App\Models\Bsa\Move\Web\ChecklistRow;
    use App\Models\Bsa\Move\Web\ChecklistTemplateRow;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistRowHistoryModel
     *
     * @property int                       $checklist_history_id
     * @property int|null                  $checklist_id
     * @property int|null                  $checklist_row_id
     * @property int|null                  $template_row_id
     * @property string                    $activity
     * @property bool                      $completed
     * @property string|null               $photo_path
     * @property Carbon|null               $time_completed
     *
     * @property ChecklistHistory          $checklist_history
     * @property Checklist|null            $checklist
     * @property ChecklistRow|null         $checklist_row
     * @property ChecklistTemplateRow|null $checklist_template_row
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChecklistRowHistoryModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'checklist_row_history';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'checklist_history_id' => 'int',
            'checklist_id'         => 'int',
            'checklist_row_id'     => 'int',
            'template_row_id'      => 'int',
            'completed'            => 'bool',
        ];

        protected $dates = [
            'time_completed',
        ];

        public function checklist_history()
        {
            return $this->belongsTo(ChecklistHistory::class);
        }

        public function checklist()
        {
            return $this->belongsTo(Checklist::class);
        }

        public function checklist_row()
        {
            return $this->belongsTo(ChecklistRow::class);
        }

        public function checklist_template_row()
        {
            return $this->belongsTo(ChecklistTemplateRow::class, 'template_row_id');
        }
    }
