<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ApplicationSettingModel
     *
     * @property int  $id
     * @property bool $registrationEnabled
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class ApplicationSettingModel extends Model
    {
        protected $connection   = 'mysql_tracking_traccar';
        protected $table        = 'application_settings';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'id'                  => 'int',
            'registrationEnabled' => 'bool',
        ];

        protected $fillable = [
            'registrationEnabled',
        ];
    }
