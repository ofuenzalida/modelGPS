<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ServicePricingQuotationModel
     *
     * @property int                                    $id
     * @property int                                    $jobid
     * @property string                                 $latitude
     * @property string                                 $longitude
     * @property string                                 $address
     * @property Carbon|null                            $created_at
     * @property Carbon|null                            $updated_at
     * @property string|null                            $deleted_at
     * @property int|null                               $count
     * @property string|null                            $latitude_hex
     * @property string|null                            $longitude_hex
     *
     * @property Collection|ServicePricingQuotationBk[] $service_pricing_quotation_bks
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ServicePricingQuotationModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'service_pricing_quotation';

        protected $casts = [
            'jobid' => 'int',
            'count' => 'int',
        ];

        protected $fillable = [
            'jobid',
            'latitude',
            'longitude',
            'address',
            'count',
            'latitude_hex',
            'longitude_hex',
        ];

        public function service_pricing_quotation_bks()
        {
            return $this->hasMany(ServicePricingQuotationBk::class, 'pricing_quotation_id');
        }
    }
