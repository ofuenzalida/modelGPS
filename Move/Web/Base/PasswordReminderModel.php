<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PasswordReminderModel
     *
     * @property string $email
     * @property string $token
     * @property Carbon $created_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class PasswordReminderModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'password_reminders';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;
    }
