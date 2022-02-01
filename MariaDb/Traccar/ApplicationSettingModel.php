<?php

    namespace App\Models\Bsa\MariaDb\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ApplicationSettingModel
     *
     * @property int  $id
     * @property bool $registrationEnabled
     *
     * @package App\Models\Bsa\MariaDb\Traccar
     */
    class ApplicationSettingModel extends Model
    {
        protected $connection   = 'mysql_bsa_traccar';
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
