<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PasswordReminderModel
     *
     * @property string $email
     * @property string $token
     * @property Carbon $created_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class PasswordReminderModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'password_reminders';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $hidden = [
            'token',
        ];

        protected $fillable = [
            'email',
            'token',
        ];
    }
