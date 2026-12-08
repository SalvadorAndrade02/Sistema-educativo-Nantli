<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GuardianDirectoryService
{
    private function query(int $institutionId): Builder
    {
        // Spatie Permission permite configurar el nombre
        // de la columna utilizada para los equipos.
        $teamColumn = config(
            'permission.column_names.team_foreign_key',
            'team_id'
        );

        return DB::table('institution_memberships as im')
            ->join('users as u', 'u.id', '=', 'im.user_id')
            ->join('model_has_roles as mhr', function ($join) {
                $join->on('mhr.model_id', '=', 'u.id')
                    ->where(
                        'mhr.model_type',
                        (new User())->getMorphClass()
                    );
            })
            ->join('roles as r', 'r.id', '=', 'mhr.role_id')
            ->leftJoin('guardian_profiles as gp', function ($join) {
                $join->on('gp.user_id', '=', 'u.id')
                    ->on('gp.institution_id', '=', 'im.institution_id');
            })
            ->where('im.institution_id', $institutionId)
            ->where('im.status', 'active')
            ->where("mhr.{$teamColumn}", $institutionId)
            ->where('r.name', 'familiar')
            ->where('r.guard_name', 'web')
            ->select([
                'im.user_id',
                'im.username',
                'u.email',
            ])
            ->selectRaw(
                "COALESCE(NULLIF(gp.full_name, ''), u.name) as display_name"
            )
            ->selectSub(
                DB::table('student_guardians as sg')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('sg.guardian_user_id', 'im.user_id')
                    ->whereColumn('sg.institution_id', 'im.institution_id')
                    ->where('sg.status', '!=', 'revoked'),
                'students_count'
            )
            ->distinct();
    }

    public function search(
        int $institutionId,
        string $term = ''
    ): Collection {
        $term = trim($term);

        return $this->query($institutionId)
            ->when($term !== '', function (Builder $query) use ($term) {
                $query->where(function (Builder $filter) use ($term) {
                    $like = '%' . $term . '%';

                    $filter->where('gp.full_name', 'like', $like)
                        ->orWhere('u.name', 'like', $like)
                        ->orWhere('im.username', 'like', $like)
                        ->orWhere('u.email', 'like', $like);
                });
            })
            ->orderBy('display_name')
            ->limit(50)
            ->get();
    }

    public function find(
        int $institutionId,
        int $userId
    ): ?object {
        return $this->query($institutionId)
            ->where('im.user_id', $userId)
            ->first();
    }

    public function paginate(
        int $institutionId,
        string $term = '',
        int $perPage = 15
    ): LengthAwarePaginator {
        $term = trim($term);

        return $this->query($institutionId)
            ->when($term !== '', function (Builder $query) use ($term) {
                $query->where(function (Builder $filter) use ($term) {
                    $like = '%' . $term . '%';

                    $filter
                        ->where('gp.full_name', 'like', $like)
                        ->orWhere('u.name', 'like', $like)
                        ->orWhere('im.username', 'like', $like)
                        ->orWhere('u.email', 'like', $like);
                });
            })
            ->orderBy('display_name')
            ->orderBy('im.user_id')
            ->paginate($perPage);
    }

}
