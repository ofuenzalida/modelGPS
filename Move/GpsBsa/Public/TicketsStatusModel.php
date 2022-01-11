<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketsStatusModel
     *
     * @property int         $id
     * @property int|null    $start_or_end
     * @property int|null    $load
     * @property Carbon|null $load_start
     * @property Carbon|null $load_end
     * @property int|null    $to_job
     * @property Carbon|null $to_job_start
     * @property Carbon|null $to_job_end
     * @property int|null    $wait_job
     * @property Carbon|null $wait_job_start
     * @property Carbon|null $wait_job_end
     * @property int|null    $cancel_ticket
     * @property Carbon|null $cancel_ticket_date
     * @property int|null    $unload
     * @property Carbon|null $unload_start
     * @property Carbon|null $unload_end
     * @property int|null    $washed
     * @property Carbon|null $washed_start
     * @property Carbon|null $washed_end
     * @property int|null    $to_plant
     * @property Carbon|null $to_plant_start
     * @property Carbon|null $to_plant_end
     * @property string|null $description
     * @property int         $tickets_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property Carbon|null $total_cycle_time
     * @property string|null $description_rejection
     * @property string|null $firm_rejection
     * @property int|null    $ack
     * @property Carbon|null $ack_start
     * @property Carbon|null $ack_end
     * @property int|null    $job
     * @property Carbon|null $job_start
     * @property Carbon|null $job_end
     * @property int|null    $plant
     * @property Carbon|null $plant_start
     * @property Carbon|null $plant_end
     * @property string|null $load_message
     *
     * @property Ticket      $ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class TicketsStatusModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tickets_status';

        protected $casts = [
            'start_or_end'  => 'int',
            'load'          => 'int',
            'to_job'        => 'int',
            'wait_job'      => 'int',
            'cancel_ticket' => 'int',
            'unload'        => 'int',
            'washed'        => 'int',
            'to_plant'      => 'int',
            'tickets_id'    => 'int',
            'ack'           => 'int',
            'job'           => 'int',
            'plant'         => 'int',
        ];

        protected $dates = [
            'load_start',
            'load_end',
            'to_job_start',
            'to_job_end',
            'wait_job_start',
            'wait_job_end',
            'cancel_ticket_date',
            'unload_start',
            'unload_end',
            'washed_start',
            'washed_end',
            'to_plant_start',
            'to_plant_end',
            'total_cycle_time',
            'ack_start',
            'ack_end',
            'job_start',
            'job_end',
            'plant_start',
            'plant_end',
        ];

        protected $fillable = [
            'start_or_end',
            'load',
            'load_start',
            'load_end',
            'to_job',
            'to_job_start',
            'to_job_end',
            'wait_job',
            'wait_job_start',
            'wait_job_end',
            'cancel_ticket',
            'cancel_ticket_date',
            'unload',
            'unload_start',
            'unload_end',
            'washed',
            'washed_start',
            'washed_end',
            'to_plant',
            'to_plant_start',
            'to_plant_end',
            'description',
            'tickets_id',
            'total_cycle_time',
            'description_rejection',
            'firm_rejection',
            'ack',
            'ack_start',
            'ack_end',
            'job',
            'job_start',
            'job_end',
            'plant',
            'plant_start',
            'plant_end',
            'load_message',
        ];

        public function ticket()
        {
            return $this->belongsTo(Ticket::class, 'tickets_id');
        }
    }
