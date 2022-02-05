<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileOnBoard;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * App\Models\Bsa\Pgsql\GpsBsa\MobileOnBoard\UnloadUseButtonHistoryModel
     *
     * @property int                             $id
     * @property int|null                        $tickets_id
     * @property string|null                     $start     fecha y hora inicio de la descarga a traves de la App Move
     * @property string|null                     $end       fecha y hora fin de la descarga a traves de la App Move
     * @property \Illuminate\Support\Carbon|null $created_at
     * @property \Illuminate\Support\Carbon|null $updated_at
     * @property \Illuminate\Support\Carbon|null $deleted_at
     * @property string|null                     $latitude  latitude del vehiculo al momento de hacer uso del boton
     *           descargando
     * @property string|null                     $longitude longitude del vehiculo al momento de hacer uso del boton
     *           descargando
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel newModelQuery()
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel newQuery()
     * @method static \Illuminate\Database\Query\Builder|UnloadUseButtonHistoryModel onlyTrashed()
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel query()
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereCreatedAt($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereDeletedAt($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereEnd($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereId($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereLatitude($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereLongitude($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereStart($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereTicketsId($value)
     * @method static \Illuminate\Database\Eloquent\Builder|UnloadUseButtonHistoryModel whereUpdatedAt($value)
     * @method static \Illuminate\Database\Query\Builder|UnloadUseButtonHistoryModel withTrashed()
     * @method static \Illuminate\Database\Query\Builder|UnloadUseButtonHistoryModel withoutTrashed()
     * @mixin \Eloquent
     */
    class UnloadUseButtonHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        /**
         * Database table name
         */
        protected $table = 'mobile_on-board.unload_use_button_history';

        /**
         * Mass assignable columns
         */
        protected $fillable = [];

        /**
         * casts
         */
        protected $casts = [];
    }
