<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Checklist;
    use App\Models\Bsa\Move\Web\ChecklistHistory;
    use App\Models\Bsa\Move\Web\ChecklistTemplateRow;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistTemplateModel
     *
     * @property int                               $id
     * @property string                            $name
     * @property int                               $type
     *
     * @property Collection|Checklist[]            $checklists
     * @property Collection|ChecklistHistory[]     $checklist_histories
     * @property Collection|ChecklistTemplateRow[] $checklist_template_rows
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChecklistTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'checklist_template';
        public    $timestamps = FALSE;

        protected $casts = [
            'type' => 'int',
        ];

        public function checklists()
        {
            return $this->hasMany(Checklist::class, 'template_id');
        }

        public function checklist_histories()
        {
            return $this->hasMany(ChecklistHistory::class, 'template_id');
        }

        public function checklist_template_rows()
        {
            return $this->hasMany(ChecklistTemplateRow::class, 'template_id');
        }
    }
