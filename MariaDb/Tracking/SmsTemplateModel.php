<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SmsTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'sms_templates';

        protected $fillable = [
            'name',
            'title',
            'note',
        ];
    }
