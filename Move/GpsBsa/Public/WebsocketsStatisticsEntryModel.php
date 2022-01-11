<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class WebsocketsStatisticsEntryModel
     *
     * @property int         $id
     * @property string      $app_id
     * @property int         $peak_connection_count
     * @property int         $websocket_message_count
     * @property int         $api_message_count
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class WebsocketsStatisticsEntryModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'websockets_statistics_entries';

        protected $casts = [
            'peak_connection_count'   => 'int',
            'websocket_message_count' => 'int',
            'api_message_count'       => 'int',
        ];

        protected $fillable = [
            'app_id',
            'peak_connection_count',
            'websocket_message_count',
            'api_message_count',
        ];
    }
