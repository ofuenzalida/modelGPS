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
     * Class ServicePricingWorksheetModel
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
     * @property int|null                               $type_app
     * @property int|null                               $type_job
     * @property string|null                            $email_confirm
     *
     * @property Collection|ServicePricingWorksheetBk[] $service_pricing_worksheet_bks
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ServicePricingWorksheetModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'service_pricing_worksheet';

        protected $casts = [
            'jobid'    => 'int',
            'count'    => 'int',
            'type_app' => 'int',
            'type_job' => 'int',
        ];

        protected $fillable = [
            'jobid',
            'latitude',
            'longitude',
            'address',
            'count',
            'latitude_hex',
            'longitude_hex',
            'type_app',
            'type_job',
            'email_confirm',
        ];

        public function service_pricing_worksheet_bks()
        {
            return $this->hasMany(ServicePricingWorksheetBk::class, 'pricing_worksheet_id');
        }
    }
