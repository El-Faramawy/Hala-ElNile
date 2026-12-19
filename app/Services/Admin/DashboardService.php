<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Repositories\AdminRepository;
use App\Repositories\CityRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\ContractTrackerRepository;
use App\Repositories\FaqRepository;
use App\Repositories\JobApplicationRepository;
use App\Repositories\JobCategoryRepository;
use App\Repositories\JobRepository;
use App\Repositories\TravelerRepository;

class DashboardService
{
    public function __construct(
        protected AdminRepository $adminRepository,
        protected JobCategoryRepository $jobCategoryRepository,
        protected CityRepository $cityRepository,
        protected JobRepository $jobRepository,
        protected JobApplicationRepository $jobApplicationRepository,
        protected ContractTrackerRepository $contractTrackerRepository,
        protected TravelerRepository $travelerRepository,
        protected ContactMessageRepository $contactMessageRepository,
        protected FaqRepository $faqRepository
    ) {}

    /**
     * Compile statistics for admin dashboard.
     *
     * @return array<string, mixed>
     */
    public function getDashboardStats(): array
    {
        return [
            'total_admins' => $this->adminRepository->countAll(),
            'total_job_categories' => $this->jobCategoryRepository->countAll(),
            'total_cities' => $this->cityRepository->countAll(),
            'total_jobs' => $this->jobRepository->countAll(),
            'total_applications' => $this->jobApplicationRepository->countAll(),
            'total_contracts' => $this->contractTrackerRepository->countAll(),
            'total_travelers' => $this->travelerRepository->countAll(),
            'total_messages' => $this->contactMessageRepository->countAll(),
            'total_faqs' => $this->faqRepository->countAll(),
            'recent_applications' => $this->jobApplicationRepository->getRecent(5),
            'recent_messages' => $this->contactMessageRepository->getRecentUnread(5),
        ];
    }
}
