<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $skill_id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $receiver
 * @property-read \App\Models\User $sender
 * @property-read \App\Models\Skill $skill
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereReceiverId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereSkillId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SkillRequest whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SkillRequest extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'skill_id',
        'status'
    ];

    /* 🔁 Skill Relation */
    public function sender()
{
    return $this->belongsTo(User::class, 'sender_id');
}

public function receiver()
{
    return $this->belongsTo(User::class, 'receiver_id');
}

public function skill()
{
    return $this->belongsTo(Skill::class, 'skill_id');
}

}