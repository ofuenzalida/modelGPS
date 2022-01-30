<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Mail;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ReportDeliveryMailsPlantModel
     *
     * @property int                                  $id
     * @property int|null                             $configuration_delivery_mails_plants_id
     * @property string|null                          $mails
     * @property bool                                 $send
     * @property Carbon|null                          $created_at
     * @property Carbon|null                          $updated_at
     * @property string|null                          $deleted_at
     *
     * @property ConfigurationDeliveryMailsPlant|null $configuration_delivery_mails_plant
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Mail
     */
    class ReportDeliveryMailsPlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mail.report_delivery_mails_plants';

        protected $casts = [
            'configuration_delivery_mails_plants_id' => 'int',
            'send'                                   => 'bool',
        ];

        protected $fillable = [
            'configuration_delivery_mails_plants_id',
            'mails',
            'send',
        ];

        public function configuration_delivery_mails_plant()
        {
            return $this->belongsTo(ConfigurationDeliveryMailsPlantModel::class, 'configuration_delivery_mails_plants_id');
        }
    }
