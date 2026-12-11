<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $mission_id
 * @property string $type
 * @property string $status
 * @property array<array-key, mixed>|null $state
 * @property int|null $score
 * @property int $xp_earned
 * @property int $correct_count
 * @property int $total_count
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $finished_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Mission|null $mission
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereCorrectCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereFinishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereMissionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereTotalCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Attempt whereXpEarned($value)
 */
	class Attempt extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $slug
 * @property string $nama
 * @property string|null $deskripsi
 * @property string|null $ikon
 * @property string|null $kriteria
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereIkon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereKriteria($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Badge whereUpdatedAt($value)
 */
	class Badge extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $avatar
 * @property string $kelas
 * @property string $nama
 * @property string $warna_pakaian
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Character whereWarnaPakaian($value)
 */
	class Character extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $topic_id
 * @property int $nomor
 * @property string $judul
 * @property string|null $deskripsi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Attempt> $attempts
 * @property-read int|null $attempts_count
 * @property-read \App\Models\Topic $topic
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereNomor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereTopicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mission whereUpdatedAt($value)
 */
	class Mission extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $topic_id
 * @property int $tingkat
 * @property string $pertanyaan
 * @property string $penjelasan
 * @property string $petunjuk
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $options
 * @property-read int|null $options_count
 * @property-read \App\Models\Topic $topic
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question wherePenjelasan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question wherePertanyaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question wherePetunjuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question whereTopicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Question whereUpdatedAt($value)
 */
	class Question extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $question_id
 * @property string $teks
 * @property bool $benar
 * @property int $urutan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereBenar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereTeks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuestionOption whereUrutan($value)
 */
	class QuestionOption extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $question_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Question $question
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewQueue whereUserId($value)
 */
	class ReviewQueue extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $slug
 * @property string $nama
 * @property string|null $deskripsi
 * @property string|null $ikon
 * @property int $urutan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Mission> $missions
 * @property-read int|null $missions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereIkon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Topic whereUrutan($value)
 */
	class Topic extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Attempt> $attempts
 * @property-read int|null $attempts_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Badge> $badges
 * @property-read int|null $badges_count
 * @property-read \App\Models\Character|null $character
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\UserProgress|null $progress
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ReviewQueue> $reviewQueue
 * @property-read int|null $review_queue_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $badge_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Badge $badge
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge whereBadgeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserBadge whereUserId($value)
 */
	class UserBadge extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $total_xp
 * @property int $level
 * @property int $streak
 * @property \Illuminate\Support\Carbon|null $last_activity_date
 * @property int $bank_waktu_menit
 * @property array<array-key, mixed>|null $topics
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereBankWaktuMenit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereLastActivityDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereStreak($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereTopics($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereTotalXp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProgress whereUserId($value)
 */
	class UserProgress extends \Eloquent {}
}

