<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ContractTracker;
use App\Models\JobApplication;
use App\Models\Traveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TravelerRepository
{
    public function __construct(
        protected Traveler $model,
        protected ContractTracker $contractTrackerModel,
        protected JobApplication $jobApplicationModel
    ) {}

    public function countAll(): int
    {
        return $this->model->newQuery()->count();
    }

    public function getDataTableQuery(): Builder
    {
        return $this->model->newQuery()->with(['italyCity', 'italyLandmark'])->latest('id');
    }

    public function findById(int $id): ?Traveler
    {
        return $this->model->find($id);
    }

    public function create(array $data): Traveler
    {
        return $this->model->create($data);
    }

    public function update(Traveler $traveler, array $data): bool
    {
        return $traveler->update($data);
    }

    public function delete(Traveler $traveler): bool
    {
        return (bool) $traveler->delete();
    }

    public function deleteMultiple(array $ids): int
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    /**
     * @return Collection<int, Traveler>
     */
    public function getAllActive(): Collection
    {
        return $this->model->where('is_active', true)->with(['italyCity', 'italyLandmark'])->orderBy('sort_order', 'asc')->get();
    }

    /**
     * Search applicants from ContractTracker and JobApplication by name, code or phone.
     *
     * @return list<array<string, mixed>>
     */
    public function searchApplicants(string $term): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        $results = [];
        $seenKeys = [];

        $this->appendTrackerMatches($term, $results, $seenKeys);
        $this->appendApplicationMatches($term, $results, $seenKeys);

        return $results;
    }

    /**
     * @param  list<array<string, mixed>>  $results
     * @param  array<string, bool>  $seenKeys
     */
    private function appendTrackerMatches(string $term, array &$results, array &$seenKeys): void
    {
        $trackers = $this->contractTrackerModel->newQuery()
            ->with('jobApplication.city')
            ->where(function (Builder $builder) use ($term): void {
                $builder->where('applicant_name', 'like', "%{$term}%")
                    ->orWhere('contract_code', 'like', "%{$term}%")
                    ->orWhere('passport_number', 'like', "%{$term}%");
            })
            ->take(8)
            ->get();

        foreach ($trackers as $tracker) {
            $name = $tracker->applicant_name;
            $phone = $tracker->jobApplication?->phone ?? '';
            $governorate = $tracker->jobApplication?->city?->name ?? '';
            $jobTitle = $tracker->job_title;
            $code = $tracker->contract_code;

            $key = $code ?: $name;
            if (! isset($seenKeys[$key])) {
                $seenKeys[$key] = true;
                $results[] = [
                    'source' => 'عقد ساري',
                    'name' => $name,
                    'phone' => $phone,
                    'governorate' => $governorate,
                    'job_title' => $jobTitle,
                    'contract_code' => $code,
                    'label' => "{$name} (عقد: {$code}) - {$jobTitle}",
                ];
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $results
     * @param  array<string, bool>  $seenKeys
     */
    private function appendApplicationMatches(string $term, array &$results, array &$seenKeys): void
    {
        $applications = $this->jobApplicationModel->newQuery()
            ->with(['city', 'contractTracker', 'job'])
            ->where(function (Builder $builder) use ($term): void {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('passport_number', 'like', "%{$term}%");
            })
            ->take(8)
            ->get();

        foreach ($applications as $jobApplication) {
            $name = $jobApplication->name;
            $phone = $jobApplication->phone;
            $governorate = $jobApplication->city?->name ?? '';
            $jobTitle = $jobApplication->job_title ?? ($jobApplication->job?->title ?? '');
            $code = $jobApplication->contractTracker?->contract_code ?? $jobApplication->code ?? '';

            $key = $code ?: ($phone ?: $name);
            if (! isset($seenKeys[$key])) {
                $seenKeys[$key] = true;
                $results[] = [
                    'source' => 'طلب توظيف',
                    'name' => $name,
                    'phone' => $phone,
                    'governorate' => $governorate,
                    'job_title' => $jobTitle,
                    'contract_code' => $code,
                    'label' => "{$name} (هاتف: {$phone}) - {$jobTitle}",
                ];
            }
        }
    }
}
