<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SmsTemplateModel
     *
     * @property int    $id
     * @property string $name
     * @property string $title
     * @property string $note
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SmsTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'sms_templates';
    }
