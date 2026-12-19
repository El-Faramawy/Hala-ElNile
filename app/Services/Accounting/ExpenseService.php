<?php

declare(strict_types=1);

namespace App\Services\Accounting;

use App\Models\Expense;
use App\Repositories\AdminRepository;
use App\Repositories\ContractTrackerRepository;
use App\Repositories\ExpenseCategoryRepository;
use App\Repositories\ExpenseRepository;
use App\Repositories\ExpenseTypeRepository;
use App\Repositories\ScheduledItemRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\TreasuryRepository;
use App\Traits\UploadTrait;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ExpenseService
{
    use UploadTrait;

    public function __construct(
        protected ExpenseRepository $expenseRepository,
        protected ExpenseCategoryRepository $expenseCategoryRepository,
        protected ExpenseTypeRepository $expenseTypeRepository,
        protected TreasuryRepository $treasuryRepository,
        protected SupplierRepository $supplierRepository,
        protected AdminRepository $adminRepository,
        protected ContractTrackerRepository $contractTrackerRepository,
        protected ScheduledItemRepository $scheduledItemRepository
    ) {}

    /**
     * Load active lookup collections required by expense filter and form views.
     *
     * @return array<string, mixed>
     */
    public function getFormDependencies(?int $scheduledItemId = null): array
    {
        $scheduledItem = $scheduledItemId ? $this->scheduledItemRepository->findWithExpenseType($scheduledItemId) : null;

        $prefillAdminId = $scheduledItem?->admin_id;
        $prefillSupplierId = $scheduledItem?->supplier_id;
        $prefillBeneficiary = $prefillAdminId ? 'admin' : ($prefillSupplierId ? 'supplier' : 'none');

        return [
            'expenseCategories' => $this->expenseCategoryRepository->getAllActive(),
            'expenseTypes' => $this->expenseTypeRepository->getAllActive(),
            'treasuries' => $this->treasuryRepository->getAllActive(),
            'suppliers' => $this->supplierRepository->getAllActive(),
            'admins' => $this->adminRepository->getAllOrdered(),
            'contracts' => $this->contractTrackerRepository->getAllActiveOrdered(),
            'scheduledItem' => $scheduledItem,
            'prefillCatId' => $scheduledItem?->expenseType?->expense_category_id,
            'prefillTypeId' => $scheduledItem?->expense_type_id,
            'prefillTreasuryId' => $scheduledItem?->treasury_id,
            'prefillCurrency' => $scheduledItem?->currency ?? 'EGP',
            'prefillAmount' => $scheduledItem?->amount ?? '',
            'prefillSupplierId' => $prefillSupplierId,
            'prefillAdminId' => $prefillAdminId,
            'prefillBeneficiary' => $prefillBeneficiary,
            'prefillOtherDetails' => $scheduledItem?->title ?? '',
            'prefillNotes' => $scheduledItem ? ($scheduledItem->notes ?: $scheduledItem->title) : '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function loadEditData(Expense $expense): array
    {
        $loadedExpense = $this->expenseRepository->loadWithType($expense);

        return array_merge(
            [
                'expense' => $loadedExpense,
                'currentCatId' => $loadedExpense->expenseType?->expense_category_id,
            ],
            $this->getFormDependencies()
        );
    }

    public function getDataTable(array $filters = []): JsonResponse
    {
        $query = $this->expenseRepository->getDataTableQuery($filters);
        $totals = $this->expenseRepository->calculateFilteredTotals($filters);

        return DataTables::of($query)
            ->addColumn('checkbox', fn (Expense $expense): string => tableCheckbox($expense->id))
            ->addColumn('voucher_no', fn (Expense $expense): string => '<span class="badge badge-default font-weight-bold fs-13 px-2 py-1">#'.$expense->id.'</span>')
            ->addColumn('formatted_date', fn (Expense $expense): string => $expense->transaction_date?->format('Y-m-d') ?? '—')
            ->addColumn('type_badge', function (Expense $expense): string {
                $mainCategory = $expense->expenseType?->expenseCategory?->name;
                $subName = e($expense->expenseType?->name ?? 'مصروف عام');

                if ($expense->is_auto) {
                    return '<span class="badge badge-danger px-2 py-1" style="font-size:11px;"><i class="fa fa-cogs mr-1"></i>'.$subName.' (فارق تحويل)</span>';
                }

                if ($mainCategory) {
                    return '<div class="d-flex flex-column align-items-start" style="gap:2px;">'
                        .'<span class="badge badge-primary px-2 py-1" style="font-size:10px;">'.e($mainCategory).'</span>'
                        .'<span class="badge badge-light border text-dark font-weight-bold px-2 py-1" style="font-size:12px;">'.$subName.'</span>'
                        .'</div>';
                }

                return '<span class="badge badge-light border text-dark font-weight-bold px-2 py-1" style="font-size:12px;">'.$subName.'</span>';
            })
            ->addColumn('amount_formatted', function (Expense $expense): string {
                $amount = number_format((float) $expense->amount, 2);

                return '<span class="font-weight-bold text-danger fs-14">'.$amount.' '.currencySymbol($expense->currency).'</span>';
            })
            ->addColumn('beneficiary', function (Expense $expense): string {
                $badges = [];

                if ($expense->admin) {
                    $badges[] = '<span class="badge badge-info px-2 py-1"><i class="fa fa-user mr-1"></i>موظف: '.e($expense->admin->name).'</span>';
                }

                if ($expense->supplier) {
                    $badges[] = '<span class="badge badge-secondary px-2 py-1"><i class="fa fa-truck mr-1"></i>مورد: '.e($expense->supplier->name).'</span>';
                }

                if ($expense->contractTracker) {
                    $badges[] = '<span class="badge badge-light border text-primary px-2 py-1"><i class="fa fa-file-text-o mr-1"></i>عقد: '.e($expense->contractTracker->applicant_name).'</span>';
                }

                if (! empty($badges)) {
                    return '<div class="d-flex flex-column align-items-start" style="gap: 4px;">'.implode('', $badges).'</div>';
                }

                if ($expense->other_details) {
                    return '<span class="text-dark small font-weight-bold">'.e($expense->other_details).'</span>';
                }

                return '<span class="text-muted">مصروف عام</span>';
            })
            ->addColumn('treasury_name', function (Expense $expense): string {
                $name = e($expense->treasury?->name ?? '—');
                $isEur = $expense->treasury?->currency === 'EUR';
                $badgeClass = $isEur ? 'badge-primary' : 'badge-info';

                return '<span class="badge '.$badgeClass.' px-2 py-1"><i class="fa fa-university mr-1"></i>'.$name.'</span>';
            })
            ->addColumn('image', function (Expense $expense): string {
                if ($expense->image) {
                    return tableImage($expense->image, 'إيصال صرف #'.$expense->id);
                }

                return '<span class="badge badge-light border text-muted" style="font-size:11px;">بدون إيصال</span>';
            })
            ->addColumn('action', function (Expense $expense): string {
                $voucherUrl = route('expenses.voucher', $expense->id);
                $printButton = '<a href="'.$voucherUrl.'" target="_blank" class="btn btn-sm mb-2 mb-xl-0" style="background-color: #f59e0b; border-color: #f59e0b; color: #ffffff;" data-toggle="tooltip" title="طباعة سند الصرف"><i class="fa fa-print text-white"></i></a> ';

                return $printButton.tableAction($expense->id, true, true);
            })
            ->escapeColumns([])
            ->with('totals', $totals)
            ->make(true);
    }

    public function store(array $data): Expense
    {
        return DB::transaction(function () use ($data): Expense {
            $this->validateSupplierPaymentCap($data);

            $scheduledItemId = isset($data['scheduled_item_id']) ? (int) $data['scheduled_item_id'] : null;
            unset($data['scheduled_item_id']);

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->uploadImage($data['image'], 'expenses');
            }

            $expense = $this->expenseRepository->create($data);

            $treasury = $this->treasuryRepository->findById((int) $data['treasury_id']);
            if ($treasury) {
                $this->treasuryRepository->decrementBalance($treasury, (float) $data['amount']);
            }

            if ($scheduledItemId) {
                $this->scheduledItemRepository->markAsProcessed($scheduledItemId, (string) $data['transaction_date']);
            }

            $this->syncContractSupplierSettlement($expense->contract_tracker_id ? (int) $expense->contract_tracker_id : null);

            return $expense;
        });
    }

    public function update(Expense $expense, array $data): bool
    {
        return DB::transaction(function () use ($expense, $data): bool {
            $this->validateSupplierPaymentCap($data, $expense->id);

            $oldContractTrackerId = $expense->contract_tracker_id ? (int) $expense->contract_tracker_id : null;
            $this->revertExpenseEffects($expense, false);

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->uploadImage($data['image'], 'expenses', $expense->image);
            } else {
                unset($data['image']);
            }

            $updated = $this->expenseRepository->update($expense, $data);

            $newTreasury = $this->treasuryRepository->findById((int) $data['treasury_id']);
            if ($newTreasury) {
                $this->treasuryRepository->decrementBalance($newTreasury, (float) $data['amount']);
            }

            $newContractTrackerId = ! empty($data['contract_tracker_id']) ? (int) $data['contract_tracker_id'] : null;
            $this->syncContractSupplierSettlement($oldContractTrackerId);
            if ($newContractTrackerId !== $oldContractTrackerId) {
                $this->syncContractSupplierSettlement($newContractTrackerId);
            }

            return $updated;
        });
    }

    public function delete(Expense $expense): bool
    {
        return DB::transaction(function () use ($expense): bool {
            $contractTrackerId = $expense->contract_tracker_id ? (int) $expense->contract_tracker_id : null;
            $this->revertExpenseEffects($expense);
            $deleted = $this->expenseRepository->delete($expense);
            $this->syncContractSupplierSettlement($contractTrackerId);

            return $deleted;
        });
    }

    public function deleteMultiple(array $ids): int
    {
        return DB::transaction(function () use ($ids): int {
            $expenses = $this->expenseRepository->findManyByIds($ids);
            $affectedContractIds = [];

            foreach ($expenses as $expense) {
                if ($expense->contract_tracker_id) {
                    $affectedContractIds[] = (int) $expense->contract_tracker_id;
                }
                $this->revertExpenseEffects($expense);
            }

            $deletedCount = $this->expenseRepository->deleteMultiple($ids);

            foreach (array_unique($affectedContractIds) as $contractId) {
                $this->syncContractSupplierSettlement($contractId);
            }

            return $deletedCount;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateSupplierPaymentCap(array $data, ?int $excludeExpenseId = null): void
    {
        $contractTrackerId = ! empty($data['contract_tracker_id']) ? (int) $data['contract_tracker_id'] : null;
        $supplierId = ! empty($data['supplier_id']) ? (int) $data['supplier_id'] : null;
        $currency = (string) ($data['currency'] ?? 'EGP');

        if ($contractTrackerId === null || $supplierId === null || $currency !== 'EUR') {
            return;
        }

        $contract = $this->contractTrackerRepository->findById($contractTrackerId);
        if ($contract === null || (int) $contract->supplier_id !== $supplierId) {
            return;
        }

        $supplierCostEur = (float) $contract->supplier_cost_eur;
        if ($supplierCostEur <= 0) {
            return;
        }

        $alreadyPaidEur = $this->expenseRepository->sumSupplierPaidEur($contractTrackerId, $supplierId, $excludeExpenseId);
        $remainingEur = round($supplierCostEur - $alreadyPaidEur, 2);
        $enteredAmount = (float) ($data['amount'] ?? 0);

        if ($enteredAmount > $remainingEur + 0.01) {
            $formattedRemaining = number_format(max(0, $remainingEur), 2);
            throw new DomainException("المبلغ المدخل يتجاوز المتبقي المستحق للمورد في هذا العقد ({$formattedRemaining} €).");
        }
    }

    private function syncContractSupplierSettlement(?int $contractTrackerId): void
    {
        if ($contractTrackerId === null) {
            return;
        }

        $contract = $this->contractTrackerRepository->findById($contractTrackerId);
        if ($contract === null || empty($contract->supplier_id)) {
            return;
        }

        $supplierCostEur = (float) $contract->supplier_cost_eur;
        if ($supplierCostEur <= 0) {
            return;
        }

        $totalPaidEur = $this->expenseRepository->sumSupplierPaidEur($contractTrackerId, (int) $contract->supplier_id);
        $isSettled = $totalPaidEur >= ($supplierCostEur - 0.01);

        if ((bool) $contract->is_supplier_settled !== $isSettled) {
            $this->contractTrackerRepository->update($contract, ['is_supplier_settled' => $isSettled]);
        }
    }

    private function revertExpenseEffects(Expense $expense, bool $deleteImage = true): void
    {
        $treasury = $this->treasuryRepository->findById((int) $expense->treasury_id);
        if ($treasury) {
            $this->treasuryRepository->incrementBalance($treasury, (float) $expense->amount);
        }

        if ($deleteImage && $expense->image) {
            $this->uploadImage(null, 'expenses', $expense->image);
        }
    }

    public function findById(int $id): ?Expense
    {
        return $this->expenseRepository->findById($id);
    }
}
