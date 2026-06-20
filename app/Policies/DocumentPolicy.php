<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Only document owner, assigned editor, or admin can download.
     */
    public function download(User $user, Document $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->id === $document->user_id) {
            return true;
        }

        // Editor assigned to the order linked to this document
        if ($user->isEditor()) {
            $order = $document->order;
            if ($order && $order->editor && $order->editor->user_id === $user->id) {
                return true;
            }
        }

        return false;
    }
}
