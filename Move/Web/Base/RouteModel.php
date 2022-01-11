<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class RouteModel
     *
     * @property int             $id
     * @property int|null        $user_id
     * @property bool            $active
     * @property string          $name
     * @property string          $coordinates
     * @property linestring|null $polyline
     * @property string          $color
     * @property Carbon          $created_at
     * @property Carbon          $updated_at
     *
     * @property User|null       $user
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class RouteModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'routes';

        protected $casts = [
            'user_id'  => 'int',
            'active'   => 'bool',
            'polyline' => 'linestring',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
