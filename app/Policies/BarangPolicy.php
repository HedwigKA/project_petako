<?php

namespace App\Policies;

use App\Models\Barang;
use App\Models\Datadiri;
use Illuminate\Auth\Access\Response;

class BarangPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Datadiri $datadiri): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Datadiri $datadiri, Barang $barang): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Datadiri $user): bool
{
    return $user->role === 'Petani';
}


    /**
     * Determine whether the user can update the model.
     */
    public function update(Datadiri $user, Barang $barang)
{
    return $user->id === $barang->user_id;
}

public function delete(Datadiri $user, Barang $barang)
{
    return $user->id === $barang->user_id;
}


    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Datadiri $datadiri, Barang $barang): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Datadiri $datadiri, Barang $barang): bool
    {
        //
    }
}
