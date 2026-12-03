<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PeriodSubjectAssignment;
use Illuminate\Auth\Access\HandlesAuthorization;

class PeriodSubjectAssignmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PeriodSubjectAssignment');
    }

    public function view(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('View:PeriodSubjectAssignment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PeriodSubjectAssignment');
    }

    public function update(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('Update:PeriodSubjectAssignment');
    }

    public function delete(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('Delete:PeriodSubjectAssignment');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PeriodSubjectAssignment');
    }

    public function restore(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('Restore:PeriodSubjectAssignment');
    }

    public function forceDelete(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('ForceDelete:PeriodSubjectAssignment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PeriodSubjectAssignment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PeriodSubjectAssignment');
    }

    public function replicate(AuthUser $authUser, PeriodSubjectAssignment $periodSubjectAssignment): bool
    {
        return $authUser->can('Replicate:PeriodSubjectAssignment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PeriodSubjectAssignment');
    }

}