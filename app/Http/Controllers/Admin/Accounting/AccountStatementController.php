<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Accounting\AccountStatementFilterRequest;
use App\Services\Accounting\AccountStatementService;
use Illuminate\Contracts\View\View;

class AccountStatementController extends Controller
{
    public function __construct(protected AccountStatementService $accountStatementService) {}

    public function index(AccountStatementFilterRequest $request): View
    {
        $statementData = $this->accountStatementService->getStatementData($request->validated());

        return view('Admin.Accounting.AccountStatement.index', $statementData);
    }
}
