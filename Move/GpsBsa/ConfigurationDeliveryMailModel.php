<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ConfigurationDeliveryMailModel
     *
     * @property int                             $id
     * @property string|null                     $mails
     * @property int|null                        $plants_id
     * @property int|null                        $alert_type_mails_id
     * @property Carbon|null                     $created_at
     * @property Carbon|null                     $updated_at
     * @property string|null                     $deleted_at
     *
     * @property Plant|null                      $plant
     * @property AlertTypeMail|null              $alert_type_mail
     * @property Collection|ReportDeliveryMail[] $report_delivery_mails
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ConfigurationDeliveryMailModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'configuration_delivery_mails';

        protected $casts = [
            'plants_id'           => 'int',
            'alert_type_mails_id' => 'int',
        ];

        protected $fillable = [
            'mails',
            'plants_id',
            'alert_type_mails_id',
        ];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function alert_type_mail()
        {
            return $this->belongsTo(AlertTypeMailModel::class, 'alert_type_mails_id');
        }

        public function report_delivery_mails()
        {
            return $this->hasMany(ReportDeliveryMailModel::class, 'configuration_delivery_mails_id');
        }
    }
