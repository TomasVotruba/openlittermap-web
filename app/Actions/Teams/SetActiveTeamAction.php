<?php

namespace App\Actions\Teams;

use App\Models\Users\User;

class SetActiveTeamAction
{
    public function run(User $user, int $teamId): void
    {
        $user->active_team = $teamId;
        $user->save();
    }
}
