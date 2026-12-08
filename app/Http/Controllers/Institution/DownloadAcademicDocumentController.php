<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\AcademicDocument;
use App\Models\Student;
use App\Models\StudentGuardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadAcademicDocumentController extends Controller
{
    public function __invoke(Request $request, AcademicDocument $document): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless($user && !$user->must_change_password, 403);
        $institutionId = (int) session('institution_id');
        $membershipId = (int) session('institution_membership_id');
        abort_unless($institutionId > 0 && $membershipId > 0, 403);

        abort_unless(DB::table('institution_memberships')
            ->join('institutions', 'institutions.id', '=', 'institution_memberships.institution_id')
            ->where('institution_memberships.id', $membershipId)
            ->where('institution_memberships.user_id', $user->id)
            ->where('institution_memberships.institution_id', $institutionId)
            ->where('institution_memberships.status', 'active')
            ->where('institutions.status', 'active')
            ->exists(), 403);

        abort_unless((int) $document->institution_id === $institutionId, 404);
        abort_unless($document->issued_at && !$document->revoked_at, 404);

        setPermissionsTeamId($institutionId);
        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');

        $canReview = $user->can('documents.review');
        $isStudent = Student::query()
            ->whereKey($document->student_id)
            ->where('institution_id', $institutionId)
            ->where('user_id', $user->id)
            ->exists();
        $isGuardian = StudentGuardian::query()
            ->where('institution_id', $institutionId)
            ->where('guardian_user_id', $user->id)
            ->where('student_id', $document->student_id)
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->exists();

        abort_unless($canReview || $isStudent || $isGuardian, 403);
        abort_unless($document->storage_disk === 'local', 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->file_path), 404);
        abort_unless(hash_equals($document->file_hash, hash('sha256', $disk->get($document->file_path))), 409);

        return response()->download(
            $disk->path($document->file_path),
            $document->folio . '.pdf',
            ['Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store']
        );
    }
}
