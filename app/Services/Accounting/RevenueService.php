<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Models\Revenue;
use App\Models\ScheduledItem;
use App\Repositories\ContractTrackerRepository;
use App\Repositories\RevenueRepository;
use App\Repositories\ScheduledItemRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TreasuryRepository;
use App\Traits\UploadTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RevenueService
{
    use UploadTrait;

    public function __construct(
        protected RevenueRepository $revenueRepository,
        protected TreasuryRepository $treasuryRepository,
        protected SupplierRepository $supplierRepository,
        protected ContractTrackerRepository $contractTrackerRepository,
        protected ScheduledItemRepository $scheduledItemRepository
    ) {}

    public function getActiveContracts(): Collection
    {
        return $this->contractTrackerRepository->getAllActiveOrdered();
    }

    /**
     * Load active lookup collections and optional scheduled-item prefill data for revenue views.
     *
     * @return array<string, mixed>
     */
    public function getFormDependencies(?int $scheduledItemId = null): array
    {
        return array_merge(
            [
                'treasuries' => $this->treasuryRepository->getAllActive(),
                'suppliers' => $this->supplierRepository->getAllActive(),
                'contracts' => $this->contractTrackerRepository->getAllActiveOrdered(),
            ],
            $this->getPrefillData($scheduledItemId)
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function getPrefillData(?int $scheduledItemId = null): array
    {
        $scheduledItem = $this->findScheduledItem($scheduledItemId);
        $prefillSupplierId = $scheduledItem?->supplier_id;
        $prefillContractTrackerId = $scheduledItem?->contract_tracker_id;
        $prefillSource = $prefillContractTrackerId
            ? 'contract'
            : ($prefillSupplierId ? 'supplier' : (! empty($scheduledItem) ? 'general' : 'contract'));

        return [
            'scheduledItem' => $scheduledItem,
            'prefillTreasuryId' => $scheduledItem?->treasury_id,
            'prefillCurrency' => $scheduledItem?->currency ?? 'EGP',
            'prefillAmount' => $scheduledItem?->amount ?? '',
            'prefillSupplierId' => $prefillSupplierId,
            'prefillContractTrackerId' => $prefillContractTrackerId,
            'prefillInstallmentId' => $scheduledItem?->installment_id,
            'prefillNotes' => $scheduledItem ? ($scheduledItem->notes ?: $scheduledItem->title) : '',
            'prefillSource' => $prefillSource,
        ];
    }

    public function findScheduledItem(?int $scheduledItemId): ?ScheduledItem
    {
        return $scheduledItemId ? $this->scheduledItemRepository->findById($scheduledItemId) : null;
    }

    public function getDataTable(array $filters = []): JsonResponse
    {
        $query = $this->revenueRepository->getDataTableQuery($filters);
        $totals = $this->revenueRepository->calculateFilteredTotals($filters);

        return DataTables::of($query)
            ->addColumn('checkbox', function (Revenue $revenue): string {
                $isEligible = ($revenue->received_currency === 'EGP' && empty($revenue->conversion_id));
                $eligibleClass = $isEligible ? 'convert-eligible-chk' : '';

                return '<input type="checkbox" class="sub_chk '.$eligibleClass.'" data-id="'.$revenue->id.'" data-egp="'.$revenue->amount.'" data-eur="'.($revenue->eur_equivalent ?? 0).'" data-currency="'.$revenue->received_currency.'" data-converted="'.($revenue->conversion_id ? '1' : '0').'">';
            })
            ->addColumn('voucher_no', fn (Revenue $revenue): string => '<span class="badge badge-default font-weight-bold fs-13 px-2 py-1">#'.$revenue->id.'</span>')
            ->addColumn('formatted_date', fn (Revenue $revenue): string => $revenue->transaction_date?->format('Y-m-d') ?? '—')
            ->addColumn('client_or_contract', function (Revenue $revenue): string {
                if ($revenue->contractTracker) {
                    $name = e($revenue->contractTracker->applicant_name);
                    $code = e($revenue->contractTracker->contract_code);

                    return '<div><span class="font-weight-bold text-dark">'.$name.'</span><br><span class="badge badge-light text-primary border" style="font-size:11px;">عقد: '.$code.'</span></div>';
                }

                if ($revenue->supplier) {
                    return '<span class="text-info font-weight-bold"><i class="fa fa-truck mr-1"></i>'.e($revenue->supplier->name).'</span>';
                }

                return '<span class="text-muted">إيراد عام</span>';
            })
            ->addColumn('amount_formatted', function (Revenue $revenue): string {
                $amount = number_format((float) $revenue->amount, 2);
                if ($revenue->received_currency === 'EUR') {
                    return '<span class="font-weight-bold text-primary fs-14">'.$amount.' €</span>';
                }

                return '<span class="font-weight-bold text-success fs-14">'.$amount.' ج.م</span>';
            })
            ->addColumn('eur_equivalent_formatted', function (Revenue $revenue): string {
                if ($revenue->eur_equivalent === null) {
                    return '<span class="text-muted">—</span>';
                }

                return '<span class="font-weight-bold text-dark fs-13">'.number_format((float) $revenue->eur_equivalent, 2).' €</span>';
            })
            ->addColumn('treasury_name', function (Revenue $revenue): string {
                $name = e($revenue->treasury?->name ?? '—');
                $isEur = $revenue->treasury?->currency === 'EUR';
                $badgeClass = $isEur ? 'badge-primary' : 'badge-info';

                return '<span class="badge '.$badgeClass.' px-2 py-1"><i class="fa fa-university mr-1"></i>'.$name.'</span>';
            })
            ->addColumn('image', function (Revenue $revenue): string {
                if ($revenue->image) {
                    return tableImage($revenue->image, 'وصل قبض #'.$revenue->id);
                }

                return '<span class="badge badge-light border text-muted" style="font-size:11px;">بدون إيصال</span>';
            })
            ->addColumn('conversion_status_badge', function (Revenue $revenue): string {
                if ($revenue->received_currency === 'EUR') {
                    return '<span class="badge badge-success px-2 py-1" style="font-size:11px;"><i class="fa fa-check-circle mr-1"></i> يورو مباشر</span>';
                }

                if ($revenue->conversion_id) {
                    return '<a href="'.route('conversions.index').'" class="badge badge-primary px-2 py-1" style="font-size:11px;"><i class="fa fa-exchange mr-1"></i> تم التحويل (#'.$revenue->conversion_id.')</a>';
                }

                return '<span class="badge badge-warning px-2 py-1" style="font-size:11px;"><i class="fa fa-clock-o mr-1"></i> بانتظار التحويل</span>';
            })
            ->addColumn('action', function (Revenue $revenue): string {
                $receiptUrl = route('revenues.receipt', $revenue->id);
                $printButton = '<a href="'.$receiptUrl.'" target="_blank" class="btn btn-sm mb-2 mb-xl-0" style="background-color: #f59e0b; border-color: #f59e0b; color: #ffffff;" data-toggle="tooltip" title="طباعة سند القبض"><i class="fa fa-print text-white"></i></a> ';

                return $printButton.tableAction($revenue->id, true, true);
            })
            ->escapeColumns([])
            ->with('totals', $totals)
            ->make(true);
    }

    public function store(array $data): Revenue
    {
        return DB::transaction(function () use ($data): Revenue {
            $scheduledItemId = isset($data['scheduled_item_id']) ? (int) $data['scheduled_item_id'] : null;
            unset($data['scheduled_item_id']);

            if ($data['received_currency'] === 'EUR') {
                $data['eur_equivalent'] = $data['amount'];
            }

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->uploadImage($data['image'], 'revenues');
            }

            $revenue = $this->revenueRepository->create($data);

            $treasury = $this->treasuryRepository->findById((int) $data['treasury_id']);
            if ($treasury) {
                $this->treasuryRepository->incrementBalance($treasury, (float) $data['amount']);
            }

            if ($scheduledItemId) {
                $this->scheduledItemRepository->markAsProcessed($scheduledItemId, (string) $data['transaction_date']);
            }

            return $revenue;
        });
    }

    public function update(Revenue $revenue, array $data): bool
    {
        return DB::transaction(function () use ($revenue, $data): bool {
            $this->revertRevenueEffects($revenue, false);

            if ($data['received_currency'] === 'EUR') {
                $data['eur_equivalent'] = $data['amount'];
            }

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->uploadImage($data['image'], 'revenues', $revenue->image);
            } else {
                unset($data['image']);
            }

            $updated = $this->revenueRepository->update($revenue, $data);

            $newTreasury = $this->treasuryRepository->findById((int) $data['treasury_id']);
            if ($newTreasury) {
                $this->treasuryRepository->incrementBalance($newTreasury, (float) $data['amount']);
            }

            return $updated;
        });
    }

    public function delete(Revenue $revenue): bool
    {
        return DB::transaction(function () use ($revenue): bool {
            $this->revertRevenueEffects($revenue);

            return $this->revenueRepository->delete($revenue);
        });
    }

    public function deleteMultiple(array $ids): int
    {
        return DB::transaction(function () use ($ids): int {
            $revenues = $this->revenueRepository->findManyByIds($ids);
            foreach ($revenues as $revenue) {
                $this->revertRevenueEffects($revenue);
            }

            return $this->revenueRepository->deleteMultiple($ids);
        });
    }

    private function revertRevenueEffects(Revenue $revenue, bool $deleteImage = true): void
    {
        $treasury = $this->treasuryRepository->findById((int) $revenue->treasury_id);
        if ($treasury) {
            $this->treasuryRepository->decrementBalance($treasury, (float) $revenue->amount);
        }

        if ($deleteImage && $revenue->image) {
            $this->uploadImage(null, 'revenues', $revenue->image);
        }
    }

    public function findById(int $id): ?Revenue
    {
        return $this->revenueRepository->findById($id);
    }
}
