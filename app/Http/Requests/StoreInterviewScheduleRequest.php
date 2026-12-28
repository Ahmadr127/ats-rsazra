<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStageStatus;
use App\Support\InterviewStageMap;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInterviewScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        $rules = [
            'jadwal' => ['required', 'date', 'after_or_equal:today'],
            'lokasi' => ['required', 'string', 'max:255'],
            'interviewer_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
        ];

        if ($this->isWawancaraUserScheduleStage()) {
            $rules['interviewer_id'] = ['required', 'integer', Rule::exists('users', 'id')->where('is_active', true)];
        }

        return $rules;
    }

    private function isWawancaraUserScheduleStage(): bool
    {
        $application = $this->route('application');
        $vacancy = $this->route('lowongan');

        if (! $application || ! $vacancy || $application->vacancy_id !== $vacancy->id) {
            return false;
        }

        $application->loadMissing('stages');

        $stage = $application->stages
            ->whereIn('key', InterviewStageMap::scheduleKeys())
            ->where('status', ApplicationStageStatus::Aktif)
            ->first();

        return $stage?->key === InterviewStageMap::SCHEDULE_USER;
    }
}
