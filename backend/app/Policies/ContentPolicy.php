<?php

namespace App\Policies;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Content;
use App\Models\User;

class ContentPolicy
{
    // Public access - semua user bisa lihat published content
    public function viewAny(?User $user): bool
    {
        return true;
    }

    // Detail content - published atau owner/admin
    public function view(?User $user, Content $content): bool
    {
        // Published content bisa dilihat semua
        if ($content->isPublished()) {
            return true;
        }

        // Draft/archived hanya owner atau admin
        return $user && (
            $user->id === $content->author_id ||
            $user->isAdmin()
        );
    }

    // Create content - admin atau kontributor
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isKontributor();
    }

    // Update content - owner atau admin
    public function update(User $user, Content $content): bool
    {
        return $user->id === $content->author_id || $user->isAdmin();
    }

    // Delete content - owner atau admin
    public function delete(User $user, Content $content): bool
    {
        return $user->id === $content->author_id || $user->isAdmin();
    }

    // Restore content - hanya admin
    public function restore(User $user, Content $content): bool
    {
        return $user->isAdmin();
    }

    // Force delete - hanya admin
    public function forceDelete(User $user, Content $content): bool
    {
        return $user->isAdmin();
    }

    // Publish content - hanya admin
    public function publish(User $user): bool
    {
        return $user->isAdmin();
    }

    // Archive content - hanya admin
    public function archive(User $user): bool
    {
        return $user->isAdmin();
    }

    // Feature content - hanya admin
    public function feature(User $user): bool
    {
        return $user->isAdmin();
    }

    // View any content in dashboard
    public function viewAnyDashboard(User $user): bool
    {
        return $user->isKontributor() || $user->isAdmin();
    }
}