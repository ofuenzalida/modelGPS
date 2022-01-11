<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ReportDeliveryMailModel
     *
     * @property int                            $id
     * @property int|null                       $configuration_delivery_mails_id
     * @property bool                           $send
     * @property Carbon|null                    $created_at
     * @property Carbon|null                    $updated_at
     * @property string|null                    $deleted_at
     *
     * @property ConfigurationDeliveryMail|null $configuration_delivery_mail
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ReportDeliveryMailModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report_delivery_mails';

        protected $casts = [
            'configuration_delivery_mails_id' => 'int',
            'send'                            => 'bool',
        ];

        protected $fillable = [
            'configuration_delivery_mails_id',
            'send',
        ];

        public function configuration_delivery_mail()
        {
            return $this->belongsTo(ConfigurationDeliveryMail::class, 'configuration_delivery_mails_id');
        }
    }
