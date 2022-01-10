<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class GeofencesOutLimiteModel
     *
     * @property int         $id
     * @property int         $num_guia
     * @property int         $truck_code
     * @property int         $plant_code
     * @property string|null $out_zone
     * @property float       $latitude
     * @property float       $longitude
     * @property string      $address
     * @property string      $work_address
     * @property Carbon      $guide_date
     * @property string      $work_commune
     * @property Carbon      $updated_at
     * @property Carbon      $created_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class GeofencesOutLimiteModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'geofences_out_limite';

        protected $casts = [
            'num_guia'   => 'int',
            'truck_code' => 'int',
            'plant_code' => 'int',
            'latitude'   => 'float',
            'longitude'  => 'float',
        ];

        protected $dates = [
            'guide_date',
        ];
    }
