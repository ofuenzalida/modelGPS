<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\ChecklistRow;
    use App\Models\Bsa\Move\Web\ChecklistRowHistory;
    use App\Models\Bsa\Move\Web\ChecklistTemplate;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistTemplateRowModel
     *
     * @property int                       $id
     * @property int                       $template_id
     * @property string                    $activity
     *
     * @property ChecklistTemplate         $checklist_template
     * @property Collection|ChecklistRow[] $checklist_rows
     * @property ChecklistRowHistory       $checklist_row_history
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChecklistTemplateRowModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'checklist_template_row';
        public    $timestamps = FALSE;

        protected $casts = [
            'template_id' => 'int',
        ];

        public function checklist_template()
        {
            return $this->belongsTo(ChecklistTemplate::class, 'template_id');
        }

        public function checklist_rows()
        {
            return $this->hasMany(ChecklistRow::class, 'template_row_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistory::class, 'template_row_id');
        }
    }
