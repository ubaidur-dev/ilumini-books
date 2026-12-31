<?php

namespace App\Observers;

use App\Models\User;
use App\Models\UserActivity;

class UserObserver
{
    public function updated(User $user): void
    {
        $changes = collect($user->getChanges())
            ->except(['password', 'remember_token', 'updated_at'])
            ->toArray();

        if (empty($changes)) {
            return;
        }

        UserActivity::log(
            'update',
            "User \"{$user->name}\" profile updated",
            $user,
            ['changes' => $changes]
        );
    }

    public function deleted(User $user): void
    {
        UserActivity::log('delete', "User \"{$user->name}\" ({$user->email}) deleted", $user);
    }
}
