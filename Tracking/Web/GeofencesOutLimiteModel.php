<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class GeofencesOutLimiteModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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

        protected $fillable = [
            'num_guia',
            'truck_code',
            'plant_code',
            'out_zone',
            'latitude',
            'longitude',
            'address',
            'work_address',
            'guide_date',
            'work_commune',
        ];
    }
