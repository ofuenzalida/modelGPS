<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ServicePricingWorksheetBkModel
     *
     * @property int                     $id
     * @property int                     $jobid
     * @property string                  $latitude
     * @property string                  $longitude
     * @property string                  $address
     * @property int                     $pricing_worksheet_id
     * @property Carbon|null             $created_at
     * @property Carbon|null             $updated_at
     * @property string|null             $deleted_at
     * @property string|null             $latitude_hex
     * @property string|null             $longitude_hex
     * @property int|null                $type_app
     * @property int|null                $type_job
     * @property string|null             $email_confirm
     *
     * @property ServicePricingWorksheet $service_pricing_worksheet
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ServicePricingWorksheetBkModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'service_pricing_worksheet_bk';

        protected $casts = [
            'jobid'                => 'int',
            'pricing_worksheet_id' => 'int',
            'type_app'             => 'int',
            'type_job'             => 'int',
        ];

        protected $fillable = [
            'jobid',
            'latitude',
            'longitude',
            'address',
            'pricing_worksheet_id',
            'latitude_hex',
            'longitude_hex',
            'type_app',
            'type_job',
            'email_confirm',
        ];

        public function service_pricing_worksheet()
        {
            return $this->belongsTo(ServicePricingWorksheet::class, 'pricing_worksheet_id');
        }
    }
