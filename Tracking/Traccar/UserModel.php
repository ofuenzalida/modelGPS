<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserModel
     *
     * @property int         $id
     * @property string      $name
     * @property string      $email
     * @property string      $hashedPassword
     * @property string      $salt
     * @property bool        $readonly
     * @property bool        $admin
     * @property string|null $map
     * @property string|null $language
     * @property string|null $distanceUnit
     * @property string|null $speedUnit
     * @property float       $latitude
     * @property float       $longitude
     * @property int         $zoom
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class UserModel extends Model
    {
        protected $connection = 'mysql_tracking_traccar';
        protected $table      = 'user';
        public    $timestamps = FALSE;

        protected $casts = [
            'readonly'  => 'bool',
            'admin'     => 'bool',
            'latitude'  => 'float',
            'longitude' => 'float',
            'zoom'      => 'int',
        ];

        protected $fillable = [
            'name',
            'email',
            'hashedPassword',
            'salt',
            'readonly',
            'admin',
            'map',
            'language',
            'distanceUnit',
            'speedUnit',
            'latitude',
            'longitude',
            'zoom',
        ];
    }
