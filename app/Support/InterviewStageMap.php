<?php

namespace App\Support;

use App\Models\ApplicationStage;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Single place that maps interview stage keys to decide/schedule permissions.
 * Replaces the role hardcodes previously duplicated in InterviewController
 * and StoreInterviewResultRequest.
 */
final class InterviewStageMap
{
    public const USER = 'wawancara_user';

    public const MANAGER = 'wawancara_manajer_hr';

    public const DIRECTOR = 'wawancara_direktur';

    public const SCHEDULE_USER = 'penjadwalan_wawancara_user';

    public const SCHEDULE_MANAGER = 'penjadwalan_wawancara_manajer_hr';

    public const SCHEDULE_DIRECTOR = 'penjadwalan_wawancara_direktur';

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return [self::USER, self::MANAGER, self::DIRECTOR];
    }

    /**
     * @return list<string>
     */
    public static function scheduleKeys(): array
    {
        return [self::SCHEDULE_USER, self::SCHEDULE_MANAGER, self::SCHEDULE_DIRECTOR];
    }

    public static function decidePermissionForStage(string $stageKey): ?string
    {
        return match ($stageKey) {
            self::USER => Permissions::INTERVIEW_DECIDE_USER,
            self::MANAGER => Permissions::INTERVIEW_DECIDE_MANAGER,
            self::DIRECTOR => Permissions::INTERVIEW_DECIDE_DIRECTOR,
            default => null,
        };
    }

    public static function schedulePermissionForStage(string $stageKey): ?string
    {
        return match ($stageKey) {
            self::SCHEDULE_USER, self::USER => Permissions::INTERVIEW_SCHEDULE_USER,
            self::SCHEDULE_MANAGER, self::MANAGER => Permissions::INTERVIEW_SCHEDULE_MANAGER,
            self::SCHEDULE_DIRECTOR, self::DIRECTOR => Permissions::INTERVIEW_SCHEDULE_DIRECTOR,
            default => null,
        };
    }

    public static function targetInterviewStageForSchedule(string $scheduleStageKey): ?string
    {
        return match ($scheduleStageKey) {
            self::SCHEDULE_USER => self::USER,
            self::SCHEDULE_MANAGER => self::MANAGER,
            self::SCHEDULE_DIRECTOR => self::DIRECTOR,
            default => null,
        };
    }

    public static function scheduleStageForInterview(string $interviewStageKey): ?string
    {
        return match ($interviewStageKey) {
            self::USER => self::SCHEDULE_USER,
            self::MANAGER => self::SCHEDULE_MANAGER,
            self::DIRECTOR => self::SCHEDULE_DIRECTOR,
            default => null,
        };
    }

    public static function isScheduleStage(string $stageKey): bool
    {
        return in_array($stageKey, self::scheduleKeys(), true);
    }

    public static function scheduleNotificationPermissionForStage(string $stageKey): ?string
    {
        return match ($stageKey) {
            self::USER => Permissions::NOTIFICATION_INTERVIEW_SCHEDULE_USER,
            self::MANAGER => Permissions::NOTIFICATION_INTERVIEW_SCHEDULE_MANAGERHR,
            self::DIRECTOR => Permissions::NOTIFICATION_INTERVIEW_SCHEDULE_DIRECTOR,
            default => null,
        };
    }

    /**
     * Recipients of interview-schedule notifications for a stage, gated
     * solely by that stage's notification permission:
     * - wawancara user: only the assigned interviewer holding it;
     * - manajer HR / direktur: every active user holding it. The manager-HR
     *   permission is deliberately not manager-role-only (directors hold it
     *   by default, and the RBAC matrix may grant it to any role), so no
     *   decide-permission intersection is applied.
     *
     * @return Collection<int, User>
     */
    public static function scheduleNotificationRecipients(ApplicationStage $stage): Collection
    {
        $notificationPermission = self::scheduleNotificationPermissionForStage($stage->key);

        if (! $notificationPermission) {
            return new Collection;
        }

        if ($stage->key === self::USER) {
            $interviewer = $stage->interviewer_id
                ? User::query()->where('is_active', true)->find($stage->interviewer_id)
                : null;

            return $interviewer && $interviewer->hasPermission($notificationPermission)
                ? new Collection([$interviewer])
                : new Collection;
        }

        return User::withPermission($notificationPermission);
    }

    /**
     * Which interview stage the user may decide, based on granted
     * decide permissions (manager first, then director, then user).
     */
    public static function stageKeyForDecider(User $user): ?string
    {
        if ($user->hasPermission(Permissions::INTERVIEW_DECIDE_MANAGER)) {
            return self::MANAGER;
        }

        if ($user->hasPermission(Permissions::INTERVIEW_DECIDE_DIRECTOR)) {
            return self::DIRECTOR;
        }

        if ($user->hasPermission(Permissions::INTERVIEW_DECIDE_USER)) {
            return self::USER;
        }

        return null;
    }
}
