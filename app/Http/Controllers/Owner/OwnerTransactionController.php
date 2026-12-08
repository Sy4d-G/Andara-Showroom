<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\SalesTransaction;
use App\Services\TransactionQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OwnerTransactionController extends Controller
{
    public function __construct(private readonly TransactionQueryService $queryService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SalesTransaction::class);

        $filters = $this->queryService->validateFilters($request);
        $perPage = $this->queryService->resolvePerPage($filters);

        $transactions = $this->queryService->filteredQuery($filters)
            ->paginate($perPage)
            ->withQueryString();

        return view('owner.transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'perPage' => $perPage,
        ]);
    }

    public function show(SalesTransaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $transaction->load(['motor', 'recorder']);

        return view('owner.transactions.show', [
            'transaction' => $transaction,
        ]);
    }
}
