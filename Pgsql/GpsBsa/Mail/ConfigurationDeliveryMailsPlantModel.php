<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Mail;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ConfigurationDeliveryMailsPlantModel
     *
     * @property int                                   $id
     * @property string|null                           $mails
     * @property int|null                              $plants_geofences_id
     * @property int|null                              $alert_type_mails_id
     * @property Carbon|null                           $created_at
     * @property Carbon|null                           $updated_at
     * @property string|null                           $deleted_at
     *
     * @property ConfigurationDeliveryMailsPlant|null  $configuration_delivery_mails_plant
     * @property Collection|ReportDeliveryMailsPlant[] $report_delivery_mails_plants
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Mail
     */
    class ConfigurationDeliveryMailsPlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mail.configuration_delivery_mails_plants';

        protected $casts = [
            'plants_geofences_id' => 'int',
            'alert_type_mails_id' => 'int',
        ];

        protected $fillable = [
            'mails',
            'plants_geofences_id',
            'alert_type_mails_id',
        ];

        public function configuration_delivery_mails_plant()
        {
            return $this->belongsTo(ConfigurationDeliveryMailsPlantModel::class, 'alert_type_mails_id');
        }

        public function report_delivery_mails_plants()
        {
            return $this->hasMany(ReportDeliveryMailsPlantModel::class, 'configuration_delivery_mails_plants_id');
        }
    }
