<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class JobsDetailModel
     *
     * @property int         $id
     * @property float|null  $load_size
     * @property int|null    $plant
     * @property string|null $job_on_time
     * @property string|null $product_description
     * @property string|null $service
     * @property string|null $state
     * @property string|null $truck
     * @property float|null  $order_quantity
     * @property int|null    $guide
     * @property float|null  $frequency
     * @property int|null    $number_load
     * @property int|null    $region
     * @property int|null    $travel_time
     * @property float|null  $dispatch_quantity
     * @property int|null    $order
     * @property string|null $product_code
     * @property time        without time zone|null $charging_time
     * @property int|null    $jobs_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Job|null    $job
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class JobsDetailModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'jobs_detail';

        protected $casts = [
            'load_size'         => 'float',
            'plant'             => 'int',
            'order_quantity'    => 'float',
            'guide'             => 'int',
            'frequency'         => 'float',
            'number_load'       => 'int',
            'region'            => 'int',
            'travel_time'       => 'int',
            'dispatch_quantity' => 'float',
            'order'             => 'int',
            'charging_time'     => 'time without time zone',
            'jobs_id'           => 'int',
        ];

        protected $fillable = [
            'load_size',
            'plant',
            'job_on_time',
            'product_description',
            'service',
            'state',
            'truck',
            'order_quantity',
            'guide',
            'frequency',
            'number_load',
            'region',
            'travel_time',
            'dispatch_quantity',
            'order',
            'product_code',
            'charging_time',
            'jobs_id',
        ];

        public function job()
        {
            return $this->belongsTo(Job::class, 'jobs_id');
        }
    }
