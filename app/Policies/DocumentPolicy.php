<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{

    // Menentukan siapa boleh tengok senarai dokument
    public function viewAny(User $user): bool
    {
        // Kalau user dah login, user boleh masuk ke page senarai dokument
        return true;
    }

    // menentukan user boleh tengok spesifik isi kandungan dokument
    public function view(User $user, Document $document): bool
    {
        // Admin boleh view semua dokument
        if ($user->hasRole('admin')) {
            return true;
        }

        // Public dokumen semua boleh jenis user dari mana2 department boleh tengok
        if ($document->access_level === 'public') {
            return true;
        }

        // Department dokumen. hanya staff dari deprtment sama saha boleh tengok
        if ($document->access_level === 'department') {
            return $user->department_id === $document->department_id;
        }

        // Private document, hanya admin dan user yang upload dokument sahaja boleh tengok
        if ($document->access_level === 'private') {
            return $user->id === $document->uploaded_by;
        }

        return false;
    }

    // function menentukan  siapa yang dibenarkan upload dokument
    public function create(User $user): bool
    {
        // Hanya user yang ada role admin dan manager sahaja boleh upload
        return $user->hasAnyRole(['admin', 'manager']);
    }

    // function menentukan siapa yang boleh edit dokumen
    public function update(User $user, Document $document): bool
    {
        // admin boleh edit mana2 dokumen
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager boleh update dokumen sendiri je
        if ($user->hasRole('manager')) {
            return $user->id === $document->uploaded_by;
        }

        return false;
    }

    // function menentukan siapa yang boleh delete dokumen
    public function delete(User $user, Document $document): bool
    {
        // Admin boleh delete semua documen
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager boleh delete documents sendiri je
        if ($user->hasRole('manager')) {
            return $user->id === $document->uploaded_by;
        }

        return false;
    }
}