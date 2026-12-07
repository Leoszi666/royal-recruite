<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Personal entries for the Kabar Komunitas drawer. Members only.
class MemberNotice extends Model
{
    public const TYPE_RENEWAL_APPROVED = 'renewal_approved';

    public const TYPE_RENEWAL_REJECTED = 'renewal_rejected';

    public const TYPE_RENEWAL_AUTO = 'renewal_auto';

    public const TYPE_REGISTRATION_APPROVED = 'registration_approved';

    public const TYPE_REGISTRATION_REJECTED = 'registration_rejected';

    public const TYPE_FORUM_POST_DELETED = 'forum_post_deleted';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
    ];
}
