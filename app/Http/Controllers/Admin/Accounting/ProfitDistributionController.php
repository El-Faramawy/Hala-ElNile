<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Accounting\StoreProfitDistributionRequest;
use App\Models\ProfitDistribution;
use App\Services\Accounting\ProfitDistributionService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfitDistributionController extends Controller
{
    public function __construct(protected ProfitDistributionService $profitDistributionService) {}

    public function index(Request $request): View
    {
        $selectedYear = $request->filled('year') ? (int) $request->query('year') : null;
        $viewData = $this->profitDistributionService->getIndexData($selectedYear);

        return view('Admin.Accounting.ProfitDistribution.index', $viewData);
    }

    public function store(StoreProfitDistributionRequest $request): JsonResponse
    {
        try {
            $distribution = $this->profitDistributionService->store($request->validated());

            return response()->json([
                'message' => __('messages.general.created_success'),
                'id' => $distribution->id,
            ]);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'errors' => [$exception->getMessage()],
            ], 422);
        }
    }

    public function destroy(ProfitDistribution $profitDistribution): JsonResponse
    {
        $this->profitDistributionService->delete($profitDistribution);

        return response()->json(['message' => __('messages.general.deleted_success')]);
    }
}
