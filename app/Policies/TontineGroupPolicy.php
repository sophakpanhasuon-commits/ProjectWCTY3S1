<?php

namespace App\Policies;

use App\Models\TontineGroup;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TontineGroupPolicy
{
    public function view(User $user,TontineGroup $group): bool
    {
        return $group->user_id === $user->id
        || $group->members()->where('user_id', $user->id)->exists();
    }
    public function create(User $user): bool
    {
        return true;
    }
    public function update(User $user, TontineGroup $group): bool
    {
        return $group->user_id === $user->id;
    }
    public function delete(User $user, TontineGroup $group): bool
    {
        return $group->user_id === $user->id;
    }
    public function manageMembers(User $user, TontineGroup $group): bool
    {
        return $group->user_id === $user->id;
    }
    public function manageContributions(User $user, TontineGroup $group): bool 
    {
        return $group->user_id === $user->id;
    }
    public function postMessage(User $user, TontineGroup $group): bool 
    {
        return $this->view($user, $group);
    }
}
