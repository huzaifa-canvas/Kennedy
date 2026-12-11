<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * How many income sources, bills and savings jars the user has created,
 * split into active and inactive (paused income, inactive bills, archived jars).
 */
class CountController extends Controller
{
    use ApiResponses;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->ok([
            'income_sources' => $this->counts($user->incomeSources(), 'is_active = 1'),
            'bills' => $this->counts($user->bills(), 'is_active = 1'),
            'savings_jars' => $this->counts($user->savingsJars(), 'is_archived = 0'),
        ]);
    }

    /** @return array{total: int, active: int, inactive: int} */
    private function counts(HasMany $relation, string $activeCondition): array
    {
        $row = $relation->toBase()
            ->selectRaw("COUNT(*) AS total, COALESCE(SUM(CASE WHEN {$activeCondition} THEN 1 ELSE 0 END), 0) AS active")
            ->first();

        $total = (int) $row->total;
        $active = (int) $row->active;

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $total - $active,
        ];
    }
}
