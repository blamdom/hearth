<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Policies;

use App\Models\User;
use App\Policies\BasePolicy;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

/**
 * Enforces the admin.hearthblocks.* permissions the extension registers.
 *
 * This is not optional ceremony: block types render raw admin HTML
 * (rich_text/embed/html via {!! !!}). Without a policy, every admin-panel
 * user — including limited staff roles — could store <script> that runs for
 * all site visitors (stored XSS / privilege escalation). Mirrors the
 * Announcements extension's Gate::policy convention.
 */
class HearthPagePolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('admin.hearthblocks.view');
    }

    public function view(User $user, HearthPage $hearthPage): bool
    {
        return $user->hasPermission('admin.hearthblocks.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('admin.hearthblocks.create');
    }

    public function update(User $user, HearthPage $hearthPage): bool
    {
        return $user->hasPermission('admin.hearthblocks.update');
    }

    public function delete(User $user, HearthPage $hearthPage): bool
    {
        return $user->hasPermission('admin.hearthblocks.delete');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermission('admin.hearthblocks.delete');
    }
}
