<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ServicePricingQuotationBkModel
     *
     * @property int                     $id
     * @property int                     $jobid
     * @property string                  $latitude
     * @property string                  $longitude
     * @property string                  $address
     * @property int                     $pricing_quotation_id
     * @property Carbon|null             $created_at
     * @property Carbon|null             $updated_at
     * @property string|null             $deleted_at
     * @property string|null             $latitude_hex
     * @property string|null             $longitude_hex
     *
     * @property ServicePricingQuotation $service_pricing_quotation
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ServicePricingQuotationBkModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'service_pricing_quotation_bk';

        protected $casts = [
            'jobid'                => 'int',
            'pricing_quotation_id' => 'int',
        ];

        protected $fillable = [
            'jobid',
            'latitude',
            'longitude',
            'address',
            'pricing_quotation_id',
            'latitude_hex',
            'longitude_hex',
        ];

        public function service_pricing_quotation()
        {
            return $this->belongsTo(ServicePricingQuotation::class, 'pricing_quotation_id');
        }
    }
